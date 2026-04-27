@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0">Katalog Kartu</h2>
    @auth
        @if(auth()->user()->role == 'admin')
        <a href="{{ route('cards.create') }}" class="btn btn-danger btn-sm px-3" style="border-radius: 20px;">+ Tambah</a>
        @endif
    @endauth
</div>

<div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center mb-0">
            <thead class="text-white" style="background-color: #F93318;">
                <tr>
                    <th class="py-3">Foto</th>
                    <th>Nama</th>
                    <th>PSA</th>
                    <th>Harga</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cards as $card)
                <tr>
                    <td>
                        <img src="{{ asset('images/'.$card->image) }}" width="80" class="shadow-sm rounded-3" 
                             onerror="this.onerror=null;this.src='https://via.placeholder.com/80x110?text=Poke';">
                    </td>
                    <td class="fw-bold">{{ $card->name }}</td>
                    <td><span class="badge bg-dark">PSA {{ $card->psa }}</span></td>
                    <td class="text-danger fw-bold">Rp {{ number_format($card->price, 0, ',', '.') }}</td>
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            @auth
                                <form action="{{ route('wishlist.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="pokemon_card_id" value="{{ $card->id }}">
                                    <button type="submit" class="btn btn-outline-danger btn-sm border-0"><i class="bi bi-heart-fill"></i></button>
                                </form>
                                @if(auth()->user()->role == 'admin')
                                    <a href="{{ route('cards.edit', $card->id) }}" class="btn btn-sm text-warning"><i class="bi bi-pencil-square"></i></a>
                                    <form action="{{ route('cards.destroy', $card->id) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm text-secondary border-0"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-danger">Login</a>
                            @endauth
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-5 text-muted">Belum ada kartu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection