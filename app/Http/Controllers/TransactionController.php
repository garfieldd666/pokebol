<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $transactions = Transaction::with(['user', 'card'])->latest()->get();
        } else {
            $transactions = Transaction::with('card')
                ->where('user_id', $user->id)
                ->latest()
                ->get();
        }

        return view('transactions.index', compact('transactions'));
    }

    public function store(Request $request, $card_id)
    {
        $card = Card::findOrFail($card_id);

        Transaction::create([
            'user_id' => Auth::id(),
            'card_id' => $card->id,
            'amount'  => $card->price,
            'status'  => 'pending', // Awalnya pending
        ]);

        return redirect()->route('transactions.index')->with('success', 'Pesanan berhasil dikirim. Menunggu validasi admin.');
    }

    /**
     * Fungsi khusus Admin untuk memvalidasi transaksi
     */
    public function updateStatus(Request $request, $id)
    {
        // Proteksi tambahan jika middleware role admin belum terpasang sempurna
        if (Auth::user()->role !== 'admin') {
            return back()->with('error', 'Anda tidak memiliki akses.');
        }

        $transaction = Transaction::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:success,failed'
        ]);

        $transaction->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status transaksi berhasil diperbarui menjadi ' . $request->status);
    }
}