<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use App\Enums\RentalStatus;
use App\Services\RentalCalculator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Rental extends Model
{
    protected $fillable = [
        'code', 'user_id', 'start_date', 'end_date', 'days', 'total_price',
        'status', 'payment_status', 'payment_proof', 'note', 'admin_note',
        'returned_at', 'return_condition', 'return_note', 'late_days', 'fine_amount',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'returned_at' => 'date',
            'status' => RentalStatus::class,
            'payment_status' => PaymentStatus::class,
            'days' => 'integer',
            'total_price' => 'integer',
            'late_days' => 'integer',
            'fine_amount' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RentalItem::class);
    }

    public static function generateCode(): string
    {
        do {
            $code = 'CR-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    /** Sedang dipinjam dan sudah lewat tanggal selesai. */
    public function isOverdue(): bool
    {
        return $this->status === RentalStatus::Dipinjam && today()->gt($this->end_date);
    }

    /** Perkiraan hari terlambat sampai hari ini (untuk peringatan admin). */
    public function currentLateDays(): int
    {
        return $this->isOverdue() ? RentalCalculator::lateDays($this->end_date, today()) : 0;
    }

    public function grandTotal(): int
    {
        return $this->total_price + $this->fine_amount;
    }

    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', RentalStatus::Dipinjam->value)->whereDate('end_date', '<', today());
    }
}
