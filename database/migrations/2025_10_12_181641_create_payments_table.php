<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('midtrans_order_id')->nullable()->index();
            $table->decimal('amount', 15, 2);
            $table->string('payment_type')->nullable();
            $table->string('status')->default('pending'); // pending, paid, failed, cancelled
            $table->json('raw_response')->nullable();
            $table->string('payment_url')->nullable();
            $table->timestamps();
        });
    }
};
