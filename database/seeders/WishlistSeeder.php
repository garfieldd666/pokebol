<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PokemonCard;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;

class WishlistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();
        $cards = PokemonCard::limit(3)->get();

        if ($user && $cards->count() > 0) {
            foreach ($cards as $card) {
                Wishlist::create([
                    'user_id' => $user->id,
                    'pokemon_card_id' => $card->id,
                    'priority' => collect(['Low', 'Medium', 'High'])->random(),
                    'notes' => 'Contoh catatan koleksi kartu ini.',
                ]);
            }
        }
    }
}