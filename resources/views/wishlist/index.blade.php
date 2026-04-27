@include('layouts.app')

<div class="container">
    <!-- Bagian Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-0">Wishlist Saya</h2>
            <p class="text-muted">Daftar kartu Pokémon impian yang ingin kamu koleksi segera!</p>
        </div>
        <a href="{{ route('cards.index') }}" class="btn btn-outline-danger shadow-sm px-4" style="border-radius: 20px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
        </a>
    </div>

    <!-- Alert Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 15px;">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm mb-4" role="alert" style="border-radius: 15px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Tabel Wishlist -->
    <div class="card shadow-sm border-0" style="border-radius: 20px; overflow: hidden;">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center mb-0">
                <thead class="text-white" style="background-color: #F93318;">
                    <tr>
                        <th class="py-3 border-0">Foto</th>
                        <th class="py-3 border-0">Nama Kartu</th>
                        <th class="py-3 border-0">Prioritas</th>
                        <th class="py-3 border-0">Harga Est.</th>
                        <th class="py-3 border-0">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wishlists as $wishlist)
                    <tr>
                        <td class="py-3">
                            <img src="{{ asset('images/'.$wishlist->pokemonCard->image) }}" 
                                 alt="{{ $wishlist->pokemonCard->name }}"
                                 width="85" 
                                 class="shadow-sm" 
                                 style="border-radius: 12px; transition: transform 0.2s;"
                                 onmouseover="this.style.transform='scale(1.1)'"
                                 onmouseout="this.style.transform='scale(1)'"
                                 onerror="this.onerror=null;this.src='https://via.placeholder.com/90x120?text=No+Image';">
                        </td>
                        <td>
                            <div class="fw-bold text-dark">{{ $wishlist->pokemonCard->name }}</div>
                            @if($wishlist->notes)
                                <small class="text-muted d-block mt-1"><em>"{{ $wishlist->notes }}"</em></small>
                            @endif
                        </td>
                        <td>
                            @php
                                $badgeColor = [
                                    'High' => 'bg-danger',
                                    'Medium' => 'bg-warning text-dark',
                                    'Low' => 'bg-info text-dark'
                                ][$wishlist->priority] ?? 'bg-secondary';
                            @endphp
                            <span class="badge {{ $badgeColor }} px-3 py-2" style="border-radius: 10px;">
                                <i class="bi bi-star-fill me-1"></i> {{ $wishlist->priority }}
                            </span>
                        </td>
                        <td class="fw-bold" style="color: #F93318;">
                            Rp {{ number_format($wishlist->pokemonCard->price, 0, ',', '.') }}
                        </td>
                        <td>
                            <!-- Route diubah menjadi wishlist.destroy (tunggal) sesuai gambar -->
                            <form action="{{ route('wishlist.destroy', $wishlist->id) }}" method="POST" onsubmit="return confirm('Hapus kartu ini dari wishlist?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-secondary px-3" style="border-radius: 10px;">
                                    <i class="bi bi-trash3-fill me-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-5 text-muted">
                            <div class="text-center">
                                <i class="bi bi-heartbreak d-block mb-3 opacity-25" style="font-size: 3rem;"></i>
                                <p class="mb-0">Wishlist kamu masih kosong.</p>
                                <a href="{{ route('cards.index') }}" class="btn btn-danger btn-sm mt-3 px-4" style="border-radius: 20px; background-color: #F93318;">
                                    Cari Kartu Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>