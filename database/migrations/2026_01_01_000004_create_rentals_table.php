<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('days');
            $table->unsignedBigInteger('total_price');

            $table->string('status', 30)->default('menunggu_konfirmasi')->index();
            $table->string('payment_status', 30)->default('belum_bayar');
            $table->string('payment_proof')->nullable();   // path di disk privat
            $table->text('note')->nullable();
            $table->text('admin_note')->nullable();

            // pengembalian (KF-15) & denda (KF-16)
            $table->date('returned_at')->nullable();
            $table->string('return_condition', 30)->nullable();
            $table->text('return_note')->nullable();
            $table->unsignedInteger('late_days')->default(0);
            $table->unsignedBigInteger('fine_amount')->default(0);

            $table->timestamps();

            $table->index(['start_date', 'end_date']);
        });

        Schema::create('rental_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipment')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->unsignedInteger('price_per_day');       // snapshot tarif saat pesan
            $table->unsignedBigInteger('subtotal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_items');
        Schema::dropIfExists('rentals');
    }
};
