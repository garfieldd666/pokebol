@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-success">Halo, {{ Auth::user()->name }}!</h2>
            <p class="text-muted">Cek status pesanan dan koleksi favoritmu.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px;">
                <p class="mb-1 text-muted small text-uppercase">Wishlist Saya</p>
                <h2 class="fw-bold text-danger">{{ $stats['my_wishlist_count'] }}</h2>
                <a href="{{ route('wishlist.index') }}" class="btn btn-outline-danger btn-sm mt-2 rounded-pill">Lihat Wishlist</a>
            </div>
        </div>
        <div class="col-md-6 text-center">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px;">
                <p class="mb-1 text-muted small text-uppercase">Total Pembelian</p>
                <h2 class="fw-bold text-success">{{ $stats['my_purchases_count'] }}</h2>
                <a href="{{ route('cards.index') }}" class="btn btn-success btn-sm mt-2 rounded-pill">Belanja Lagi</a>
            </div>
        </div>
    </div>

    <!-- Riwayat Belanja Terakhir -->
    <div class="card border-0 shadow-sm" style="border-radius: 20px;">
        <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
            <h5 class="fw-bold">Belanja Terakhir</h5>
        </div>
        <div class="table-responsive p-4">
            <table class="table align-middle">
                <thead class="bg-light">
                    <tr class="small text-muted text-uppercase">
                        <th>Item</th>
                        <th>Harga</th>
                        <th>Status Pembayaran</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stats['recent_purchases'] as $purchase)
                    <tr>
                        <td class="fw-bold">{{ $purchase->card->name }}</td>
                        <td class="text-success">Rp {{ number_format($purchase->amount, 0, ',', '.') }}</td>
                        <td>
                            @if($purchase->status === 'pending')
                                <span class="badge bg-warning text-dark">Menunggu Validasi</span>
                            @elseif($purchase->status === 'success')
                                <span class="badge bg-success">Diterima</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $purchase->created_at->format('d M Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Belum ada riwayat pembelian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection