<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Card; // Pastikan Model Card sudah ada

class CardController extends Controller
{
    // Menampilkan halaman Katalog
    public function index()
    {
        $cards = Card::all();
        return view('cards.index', compact('cards'));
    }

    // Menampilkan halaman form Tambah Kartu
    public function create()
    {
        return view('cards.create');
    }

    // Menyimpan data dari form ke Database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'psa' => 'required|integer',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload Gambar
        $imageName = time().'.'.$request->image->extension();  
        $request->image->move(public_path('images'), $imageName);

        // Simpan ke Database
        Card::create([
            'name' => $request->name,
            'psa' => $request->psa,
            'price' => $request->price,
            'image' => $imageName,
        ]);

        return redirect()->route('cards.index')->with('success', 'Kartu berhasil ditambah!');
    }
}