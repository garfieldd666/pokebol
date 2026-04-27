@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-success">
                Halo, {{ Auth::user()->name }}! 
                <span class="badge bg-light text-success border border-success ms-2" style="font-size: 0.5em;">
                    {{ strtoupper(Auth::user()->role) }}
                </span>
            </h2>
            <p class="text-muted">Selamat datang kembali di Dashboard PokeCard.</p>
        </div>
    </div>

    <!-- DASHBOARD ADMIN -->
    @if(Auth::user()->role === 'admin')
    <div class="row g-4 mb-5">
        <!-- Statistik -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-success text-white p-3" style="border-radius: 15px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 small">Total Kartu</p>
                        <h2 class="fw-bold mb-0">{{ $stats['total_cards'] }}</h2>
                    </div>
                    <i class="bi bi-layers fs-1"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white border-start border-success border-4 p-3" style="border-radius: 15px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 text-muted small">Total Penjualan</p>
                        <h2 class="fw-bold mb-0 text-success">{{ $stats['total_sales'] }}</h2>
                    </div>
                    <i class="bi bi-cart-check fs-1 text-success"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm bg-white border-start border-success border-4 p-3" style="border-radius: 15px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 text-muted small">Pendapatan</p>
                        <h3 class="fw-bold mb-0 text-success">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
                    </div>
                    <i class="bi bi-cash-stack fs-1 text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Akses Cepat Admin -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px;">
                <h5 class="fw-bold mb-4">Akses Cepat</h5>
                <div class="d-grid gap-3">
                    <a href="{{ route('cards.create') }}" class="btn btn-success py-3 fw-bold">
                        <i class="bi bi-plus-circle me-2"></i> Tambah Kartu Baru
                    </a>
                    <a href="{{ route('cards.index') }}" class="btn btn-outline-success py-3 fw-bold">
                        <i class="bi bi-search me-2"></i> Cek Stok Kartu
                    </a>
                </div>
            </div>
        </div>
        <!-- Penjualan Terakhir -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h5 class="fw-bold mb-4">Transaksi Terakhir</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Pembeli</th>
                                <th>Kartu</th>
                                <th>Harga</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['recent_transactions'] as $trx)
                            <tr>
                                <td>{{ $trx->user->name }}</td>
                                <td>{{ $trx->card->name }}</td>
                                <td class="fw-bold text-success">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                                <td class="small text-muted">{{ $trx->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada transaksi penjualan.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- DASHBOARD PEMBELI -->
    @else
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-white border-start border-success border-4 p-3" style="border-radius: 15px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 text-muted small">Wishlist Saya</p>
                        <h2 class="fw-bold mb-0 text-success">{{ $stats['my_wishlist_count'] }}</h2>
                    </div>
                    <i class="bi bi-heart-fill fs-1 text-danger"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm bg-white border-start border-success border-4 p-3" style="border-radius: 15px;">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="mb-0 text-muted small">Total Pembelian</p>
                        <h2 class="fw-bold mb-0 text-success">{{ $stats['my_purchases_count'] }}</h2>
                    </div>
                    <i class="bi bi-bag-check fs-1 text-success"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Akses Cepat Pembeli -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px;">
                <h5 class="fw-bold mb-4">Menu Saya</h5>
                <div class="d-grid gap-3">
                    <a href="{{ route('cards.index') }}" class="btn btn-success py-3 fw-bold">
                        <i class="bi bi-shop me-2"></i> Beli Kartu Baru
                    </a>
                    <a href="{{ route('wishlist.index') }}" class="btn btn-outline-danger py-3 fw-bold">
                        <i class="bi bi-heart me-2"></i> Lihat Wishlist
                    </a>
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline-success py-3 fw-bold">
                        <i class="bi bi-receipt me-2"></i> Riwayat Pembelian
                    </a>
                </div>
            </div>
        </div>
        <!-- Pembelian Terakhir -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 15px;">
                <h5 class="fw-bold mb-4">Riwayat Belanja Terakhir</h5>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kartu</th>
                                <th>Harga</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($stats['recent_purchases'] as $purchase)
                            <tr>
                                <td class="fw-bold">{{ $purchase->card->name }}</td>
                                <td>Rp {{ number_format($purchase->amount, 0, ',', '.') }}</td>
                                <td><span class="badge bg-success">Berhasil</span></td>
                                <td class="small text-muted">{{ $purchase->created_at->format('d M Y') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Anda belum pernah membeli kartu.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection