<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Main order table
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // id_pesanan
            $table->foreignId('reservation_id')->constrained()->cascadeOnDelete(); // link to reservation
            $table->decimal('total_price', 12, 2)->default(0);
            $table->timestamps();
        });

        // Order detail table
        Schema::create('order_details', function (Blueprint $table) {
            $table->id(); // id_detail
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->foreignId('menu_id')->constrained('menus')->cascadeOnDelete(); // id_menu
            $table->integer('quantity')->default(1); // kuantiti menu
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_details');
        Schema::dropIfExists('orders');
    }
};
