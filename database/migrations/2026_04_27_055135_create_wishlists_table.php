<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('wishlists', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel users
            // Menggunakan onDelete('cascade') agar jika user dihapus, data wishlist juga terhapus
            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Relasi ke tabel pokemon_cards
            $table->foreignId('pokemon_card_id')
                  ->constrained('pokemon_cards')
                  ->onDelete('cascade');

            // Kolom opsional untuk menentukan tingkat prioritas keinginan
            $table->enum('priority', ['Low', 'Medium', 'High'])->default('Medium');

            // Kolom catatan tambahan jika kolektor ingin menulis sesuatu (misal: "Ingin yang edisi 1")
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};