<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'user_id',
        'pokemon_card_id',
        'priority',
        'notes',
    ];

    /**
     * Relasi ke User (Satu wishlist dimiliki oleh satu user)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke PokemonCard (Satu item wishlist merujuk ke satu kartu)
     */
    public function pokemonCard(): BelongsTo
    {
        return $this->belongsTo(PokemonCard::class, 'pokemon_card_id');
    }
}