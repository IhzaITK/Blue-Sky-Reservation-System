<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id(); // Id reservasi
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete(); // Id restaurant
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('customer_name'); // Nama pelanggan
            $table->string('customer_email')->nullable(); // ✅ just put normally here
            $table->json('menu_items')->nullable(); // menu makanan dan minuman
            $table->time('time'); // waktu reservasi
            $table->date('date'); // tanggal reservasi
            $table->unsignedInteger('people_count')->default(1); // banyak orang
            $table->foreignId('payment_id')->nullable()->constrained('payments')->nullOnDelete(); // id pembayaran
            $table->string('status')->default('pending'); // optional status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
