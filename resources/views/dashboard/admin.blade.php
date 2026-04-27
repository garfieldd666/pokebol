@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-success">Dashboard Admin</h2>
            <p class="text-muted">Kelola stok kartu dan validasi transaksi masuk.</p>
        </div>
    </div>

    <!-- Statistik Utama -->
    <div class="row g-4 mb-5 text-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px;">
                <p class="mb-1 text-muted small text-uppercase">Total Stok Kartu</p>
                <h1 class="fw-bold text-success">{{ $stats['total_cards'] }}</h1>
                <a href="{{ route('cards.create') }}" class="btn btn-success btn-sm mt-2 rounded-pill">+ Tambah Kartu</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 h-100" style="border-radius: 15px;">
                <p class="mb-1 text-muted small text-uppercase">Total Pendapatan (Sukses)</p>
                <h1 class="fw-bold text-success">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h1>
                <a href="{{ route('transactions.index') }}" class="btn btn-outline-success btn-sm mt-2 rounded-pill">Cek Semua Transaksi</a>
            </div>
        </div>
    </div>

    <!-- Validasi Transaksi Pending -->
    <div class="card border-0 shadow-sm mb-5" style="border-radius: 20px;">
        <div class="card-header bg-warning text-dark fw-bold border-0 p-3">
            <i class="bi bi-exclamation-circle me-2"></i> PERLU VALIDASI (PENDING)
        </div>
        <div class="table-responsive p-3">
            <table class="table align-middle">
                <thead>
                    <tr class="small text-muted text-uppercase">
                        <th>Pembeli</th>
                        <th>Kartu</th>
                        <th>Harga</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stats['pending_transactions'] as $trx)
                    <tr>
                        <td class="fw-bold">{{ $trx->user->name }}</td>
                        <td>{{ $trx->card->name }}</td>
                        <td class="text-success">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                        <td>
                            <div class="d-flex justify-content-center gap-2">
                                <form action="{{ route('transactions.updateStatus', $trx->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="success">
                                    <button type="submit" class="btn btn-success btn-sm rounded-pill px-3">Terima</button>
                                </form>
                                <form action="{{ route('transactions.updateStatus', $trx->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="status" value="failed">
                                    <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3">Tolak</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted small italic">Tidak ada transaksi yang menunggu validasi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection