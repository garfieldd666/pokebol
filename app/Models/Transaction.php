<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'card_id',
        'amount',
        'status'
    ];

    /**
     * Relasi ke User: Transaksi ini dimiliki oleh seorang User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Card: Transaksi ini melibatkan satu Kartu.
     */
    public function card()
    {
        return $this->belongsTo(Card::class);
    }
}