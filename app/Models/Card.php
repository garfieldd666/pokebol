<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    // Menentukan nama tabel yang ada di phpMyAdmin
    protected $table = 'pokemon_cards';

    // Memberi izin kolom mana saja yang boleh diisi data
    protected $fillable = ['name', 'psa', 'price', 'image'];
}