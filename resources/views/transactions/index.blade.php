@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h2 class="fw-bold text-success">
                <i class="bi bi-receipt-cutoff me-2"></i> RIWAYAT TRANSAKSI
            </h2>
            <p class="text-muted">Kelola dan pantau status pembelian kartu.</p>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-11">
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm mb-4">{{ session('success') }}</div>
            @endif

            <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-success text-white text-uppercase small">
                            <tr>
                                <th class="ps-4 py-3">ID</th>
                                @if(Auth::user()->role === 'admin')
                                    <th>Pembeli</th>
                                @endif
                                <th>Item Kartu</th>
                                <th>Harga</th>
                                <th>Tanggal</th>
                                <th class="text-center">Status</th>
                                @if(Auth::user()->role === 'admin')
                                    <th class="text-center">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $trx)
                            <tr>
                                <td class="ps-4 text-muted small">#{{ $trx->id }}</td>
                                @if(Auth::user()->role === 'admin')
                                    <td class="fw-bold">{{ $trx->user->name }}</td>
                                @endif
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded p-1 me-2">
                                            @php $img = $trx->card->image; @endphp
                                            <img src="{{ filter_var($img, FILTER_VALIDATE_URL) ? $img : asset('storage/'.$img) }}" width="40" class="rounded" alt="">
                                        </div>
                                        <span class="fw-bold">{{ $trx->card->name }}</span>
                                    </div>
                                </td>
                                <td class="text-success fw-bold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                                <td class="small">{{ $trx->created_at->format('d M Y') }}</td>
                                <td class="text-center">
                                    @if($trx->status === 'pending')
                                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu</span>
                                    @elseif($trx->status === 'success')
                                        <span class="badge bg-success px-3 py-2 rounded-pill">Berhasil</span>
                                    @else
                                        <span class="badge bg-danger px-3 py-2 rounded-pill">Ditolak</span>
                                    @endif
                                </td>
                                @if(Auth::user()->role === 'admin')
                                <td class="text-center">
                                    @if($trx->status === 'pending')
                                        <div class="d-flex justify-content-center gap-1">
                                            <form action="{{ route('transactions.updateStatus', $trx->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="success">
                                                <button type="submit" class="btn btn-sm btn-success border-0 shadow-sm" title="Setujui">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('transactions.updateStatus', $trx->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="failed">
                                                <button type="submit" class="btn btn-sm btn-danger border-0 shadow-sm" title="Tolak">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-muted small italic">Selesai</span>
                                    @endif
                                </td>
                                @endif
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada transaksi.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection