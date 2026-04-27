<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Card extends Model
{
    use HasFactory;

    /**
     * Menghubungkan model ini ke tabel 'pokemon_cards' di database.
     * Dengan ini, meskipun nama modelnya 'Card', Laravel tidak akan mencari tabel 'cards'.
     */
    protected $table = 'pokemon_cards';

    /**
     * Mass assignment protection.
     * Pastikan category_id dimasukkan agar tidak error saat create data.
     */
    protected $fillable = [
        'category_id',
        'name',
        'psa',
        'price',
        'image'
    ];

    /**
     * Relasi ke Model Category.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}