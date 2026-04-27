<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Mengatur struktur tabel sesuai request: 
     * id, created_at, updated_at, category_id, name, psa, price, image
     */
    public function up(): void
    {
        Schema::create('pokemon_cards', function (Blueprint $table) {
            $table->id(); // id
            
            // Relasi ke tabel categories (category_id)
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            
            $table->string('name'); // name
            
            /**
             * PSA (Professional Sports Authenticator) Grade
             * Menggantikan kolom 'hp' dari versi sebelumnya.
             */
            $table->integer('psa')->nullable(); 
            
            $table->bigInteger('price'); // price
            
            /**
             * Kolom Gambar (image)
             * Bisa diisi dengan URL atau path hasil upload.
             */
            $table->string('image')->nullable();
            
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pokemon_cards');
    }
};