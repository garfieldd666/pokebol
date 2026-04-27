<?php

namespace App\Http\Controllers;

use App\Models\PokemonCard; // Pastikan Model di-import
use App\Models\Category;    // Pastikan Model Category di-import
use Illuminate\Http\Request;

class PokemonCardController extends Controller
{
    // Menampilkan daftar kartu
    public function index()
    {
        $cards = PokemonCard::all();
        return view('cards.index', compact('cards'));
    }

    // Menampilkan form tambah (Hanya Admin)
    public function create()
    {
        $categories = Category::all();
        return view('cards.create', compact('categories'));
    }

    // Menyimpan data ke database (Poin 6: Validasi)
    // ... baris 1-25 tetap sama ...

    public function store(Request $request)
    {
        // 1. Validasi Input (hp diganti psa, tambah image)
        $request->validate([
            'name' => 'required|min:3',
            'category_id' => 'required',
            'psa' => 'required|numeric', 
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
        ]);

        // 2. Ambil semua data input
        $data = $request->all();

        // 3. Logika Simpan File Foto ke folder public/images
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

        // 4. Simpan ke Database menggunakan array $data
        

        return redirect()->route('cards.index')->with('success', 'Kartu berhasil ditambahkan!');
    }

}