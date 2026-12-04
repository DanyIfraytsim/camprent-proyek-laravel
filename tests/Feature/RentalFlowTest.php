<?php

namespace Tests\Feature;

use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Rental;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Menguji alur utama pada laporan: akses per peran, pemesanan, stok,
 * unggah bukti, verifikasi, pengembalian, dan denda.
 * Jalankan:  php artisan test
 */
class RentalFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Test tidak membutuhkan hasil build Vite (npm run build).
        $this->withoutVite();
    }

    private function admin(): User
    {
        return User::factory()->create(['role' => Role::Admin]);
    }

    private function customer(): User
    {
        return User::factory()->create(['role' => Role::Customer]);
    }

    private function tent(int $stock = 3): Equipment
    {
        $cat = Category::create(['name' => 'Tenda', 'slug' => 'tenda']);

        return Equipment::create([
            'category_id' => $cat->id, 'name' => 'Tenda Dome 2', 'slug' => 'tenda-dome-2',
            'price_per_day' => 35000, 'stock' => $stock, 'is_active' => true,
        ]);
    }

    private function orderPayload(Equipment $eq, int $qty, int $fromDays = 2, int $toDays = 4): array
    {
        return [
            'start_date' => now()->addDays($fromDays)->toDateString(),
            'end_date' => now()->addDays($toDays)->toDateString(),
            'items' => [['equipment_id' => $eq->id, 'quantity' => $qty]],
        ];
    }

    public function test_catalog_is_public(): void
    {
        $this->tent();

        $this->get('/katalog')->assertOk()->assertSee('Tenda Dome 2');
        $this->get('/katalog/tenda-dome-2')->assertOk();
    }

    public function test_guest_must_login_to_order(): void
    {
        $this->get('/sewa')->assertRedirect(route('login'));
    }

    public function test_roles_are_separated(): void
    {
        $this->actingAs($this->admin())->get('/sewa')->assertForbidden();
        $this->actingAs($this->customer())->get('/admin')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin')->assertOk();
    }

    public function test_registration_always_creates_a_customer(): void
    {
        $this->post('/daftar', [
            'name' => 'Rani', 'email' => 'rani@example.test', 'phone' => '081234567890',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'role' => 'admin',   // dicoba disusupkan, harus diabaikan
        ])->assertRedirect(route('rentals.index'));

        $this->assertSame(Role::Customer, User::where('email', 'rani@example.test')->first()->role);
    }

    public function test_order_total_is_calculated_on_the_server(): void
    {
        $eq = $this->tent();
        $user = $this->customer();

        $this->actingAs($user)->post('/sewa', $this->orderPayload($eq, 2))->assertSessionHasNoErrors();

        $rental = Rental::firstOrFail();
        $this->assertSame(3, $rental->days);
        $this->assertSame(35000 * 2 * 3, $rental->total_price);
        $this->assertSame(RentalStatus::MenungguKonfirmasi, $rental->status);
        $this->assertSame(PaymentStatus::BelumBayar, $rental->payment_status);
    }

    public function test_cannot_book_more_than_available_stock(): void
    {
        $eq = $this->tent(stock: 2);

        $this->actingAs($this->customer())->post('/sewa', $this->orderPayload($eq, 2))->assertSessionHasNoErrors();
        $this->actingAs($this->customer())->post('/sewa', $this->orderPayload($eq, 1))->assertSessionHasErrors('items.0.quantity');

        $this->assertSame(1, Rental::count());
    }

    public function test_different_dates_do_not_conflict(): void
    {
        $eq = $this->tent(stock: 1);

        $this->actingAs($this->customer())->post('/sewa', $this->orderPayload($eq, 1, 2, 4))->assertSessionHasNoErrors();
        $this->actingAs($this->customer())->post('/sewa', $this->orderPayload($eq, 1, 10, 12))->assertSessionHasNoErrors();

        $this->assertSame(2, Rental::count());
    }

    public function test_availability_endpoint_reports_remaining_stock(): void
    {
        $eq = $this->tent(stock: 3);
        $this->actingAs($this->customer())->post('/sewa', $this->orderPayload($eq, 2));

        $this->getJson('/api/ketersediaan?'.http_build_query([
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'equipment_id' => $eq->id,
        ]))->assertOk()->assertJsonPath('items.0.available', 1);
    }

    public function test_payment_proof_is_private_and_goes_to_verification(): void
    {
        Storage::fake('local');
        $eq = $this->tent();
        $owner = $this->customer();

        $this->actingAs($owner)->post('/sewa', $this->orderPayload($eq, 1));
        $rental = Rental::firstOrFail();

        $this->actingAs($owner)
            ->post(route('rentals.upload', $rental), ['proof' => UploadedFile::fake()->image('bukti.jpg')])
            ->assertSessionHasNoErrors();

        $rental->refresh();
        $this->assertSame(PaymentStatus::MenungguVerifikasi, $rental->payment_status);
        Storage::disk('local')->assertExists($rental->payment_proof);

        // pelanggan lain tidak boleh melihat bukti atau pesanan ini
        $this->actingAs($this->customer())->get(route('rentals.proof', $rental))->assertForbidden();
        $this->actingAs($this->customer())->get(route('rentals.show', $rental))->assertForbidden();
        // admin boleh
        $this->actingAs($this->admin())->get(route('rentals.proof', $rental))->assertOk();
    }

    public function test_proof_rejects_wrong_file_type(): void
    {
        Storage::fake('local');
        $eq = $this->tent();
        $owner = $this->customer();
        $this->actingAs($owner)->post('/sewa', $this->orderPayload($eq, 1));
        $rental = Rental::firstOrFail();

        $this->actingAs($owner)
            ->post(route('rentals.upload', $rental), ['proof' => UploadedFile::fake()->create('skrip.php', 10)])
            ->assertSessionHasErrors('proof');
    }

    public function test_cannot_mark_as_borrowed_before_payment_is_verified(): void
    {
        $eq = $this->tent();
        $this->actingAs($this->customer())->post('/sewa', $this->orderPayload($eq, 1));
        $rental = Rental::firstOrFail();
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.rentals.status', $rental), ['status' => 'disetujui']);
        $this->actingAs($admin)->patch(route('admin.rentals.status', $rental), ['status' => 'dipinjam'])
            ->assertSessionHas('error');

        $this->assertSame(RentalStatus::Disetujui, $rental->refresh()->status);
    }

    public function test_late_return_calculates_fine_automatically(): void
    {
        Setting::put('daily_fine', 25000);
        $eq = $this->tent();
        $user = $this->customer();

        $rental = Rental::create([
            'code' => Rental::generateCode(), 'user_id' => $user->id,
            'start_date' => now()->subDays(10)->toDateString(),
            'end_date' => now()->subDays(5)->toDateString(),
            'days' => 6, 'total_price' => 35000 * 6,
            'status' => RentalStatus::Dipinjam, 'payment_status' => PaymentStatus::Terverifikasi,
        ]);
        $rental->items()->create(['equipment_id' => $eq->id, 'quantity' => 1, 'price_per_day' => 35000, 'subtotal' => 35000 * 6]);

        $this->actingAs($this->admin())->post(route('admin.rentals.return', $rental), [
            'returned_at' => now()->toDateString(),
            'return_condition' => 'baik',
        ])->assertSessionHasNoErrors();

        $rental->refresh();
        $this->assertSame(RentalStatus::Selesai, $rental->status);
        $this->assertSame(5, $rental->late_days);
        $this->assertSame(125000, $rental->fine_amount);
    }
}
