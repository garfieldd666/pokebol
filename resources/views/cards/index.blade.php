@include('layouts.app')

<!-- Table Card -->
<div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
    <div class="table-responsive">
        <table class="table table-hover align-middle text-center mb-0">
            <thead class="text-white" style="background-color: #F93318;">
                <tr>
                    <th class="py-3 border-0">Foto</th>
                    <th class="py-3 border-0">Nama Kartu</th>
                    <th class="py-3 border-0">Grade PSA</th>
                    <th class="py-3 border-0">Harga Est.</th>
                    <th class="py-3 border-0">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cards as $card)
                <tr>
                    <td class="py-3">
                        <img src="{{ asset('images/'.$card->image) }}" 
                             alt="{{ $card->name }}"
                             width="85" 
                             class="shadow-sm" 
                             style="border-radius: 12px; transition: transform 0.2s;"
                             onmouseover="this.style.transform='scale(1.1)'"
                             onmouseout="this.style.transform='scale(1)'"
                             onerror="this.onerror=null;this.src='https://via.placeholder.com/90x120?text=No+Image';">
                    </td>
                    <td>
                        <div class="fw-bold text-dark">{{ $card->name }}</div>
                        <small class="text-muted">ID: #{{ str_pad($card->id, 4, '0', STR_PAD_LEFT) }}</small>
                    </td>
                    <td>
                        <span class="badge rounded-pill bg-dark px-3 py-2">
                            <i class="bi bi-shield-check text-warning me-1"></i> PSA {{ $card->psa }}
                        </span>
                    </td>
                    <td class="fw-bold" style="color: #F93318; font-size: 1.1rem;">
                        Rp {{ number_format($card->price, 0, ',', '.') }}
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            @auth
                                <!-- Form Tambah ke Wishlist -->
                                <form action="{{ route('wishlist.create') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="pokemon_card_id" value="{{ $card->id }}">
                                    <button type="submit" class="btn btn-outline-danger btn-sm shadow-sm" title="Tambah ke Wishlist" style="border-radius: 10px;">
                                        <i class="bi bi-heart-fill"></i>
                                    </button>
                                </form>

                                <!-- Aksi Khusus Admin -->
                                @if(auth()->user()->role == 'admin')
                                    <a href="{{ route('cards.edit', $card->id) }}" class="btn btn-outline-warning btn-sm" style="border-radius: 10px;" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('cards.destroy', $card->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kartu ini dari katalog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-secondary btn-sm" style="border-radius: 10px;" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-danger px-3" style="border-radius: 20px;">
                                    Login untuk Koleksi
                                </a>
                            @endauth
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="py-5 text-muted">
                        <div class="text-center">
                            <i class="bi bi-search d-block mb-3 opacity-25" style="font-size: 3rem;"></i>
                            <p class="mb-0">Belum ada data kartu yang tersedia saat ini.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
