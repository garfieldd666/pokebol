@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('cards.index') }}" class="text-success">Katalog</a></li>
                    <li class="breadcrumb-item active">{{ $card->name }}</li>
                </ol>
            </nav>

            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="row g-0">
                    <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4">
                        @if(filter_var($card->image, FILTER_VALIDATE_URL))
                            <img src="{{ $card->image }}" class="img-fluid rounded shadow-sm" alt="{{ $card->name }}">
                        @else
                            <img src="{{ asset('storage/' . $card->image) }}" class="img-fluid rounded shadow-sm" alt="{{ $card->name }}">
                        @endif
                    </div>
                    <div class="col-md-7">
                        <div class="card-body p-5">
                            <span class="badge bg-success mb-2">{{ $card->category->name }}</span>
                            <h1 class="display-5 fw-bold text-dark">{{ $card->name }}</h1>
                            <div class="mb-4">
                                <span class="badge outline-success border border-success text-success px-3 py-2">PSA Grade: {{ $card->psa ?? 'N/A' }}</span>
                            </div>
                            
                            <!-- Menggunakan number_format untuk menghindari error PHP0417 -->
                            <h3 class="text-success fw-bold mb-4">Rp {{ number_format($card->price, 0, ',', '.') }}</h3>
                            
                            <hr class="my-4">
                            
                            <div class="d-grid gap-2">
                                <form action="{{ route('transactions.store', $card->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-lg w-100 shadow-sm">
                                        <i class="bi bi-cart-plus me-2"></i>Beli Sekarang
                                    </button>
                                </form>
                                <form action="{{ route('wishlist.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="card_id" value="{{ $card->id }}">
                                    <button type="submit" class="btn btn-outline-success btn-lg w-100">
                                        <i class="bi bi-heart me-2"></i>Tambah ke Wishlist
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection