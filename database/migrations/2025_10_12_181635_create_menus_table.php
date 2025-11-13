<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id(); // id menu
            $table->foreignId('restaurant_id')->constrained()->cascadeOnDelete();
            $table->string('name'); // nama menu
            $table->string('category'); // nama menu
            $table->text('description')->nullable(); // deskripsi
            $table->decimal('price', 12, 2); // harga
            $table->timestamps();
            $table->string('image')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
