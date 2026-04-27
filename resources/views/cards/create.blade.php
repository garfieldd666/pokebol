@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 500px;">
    <div class="card shadow border-0" style="border-radius: 15px;">
        <div class="card-header text-white text-center fw-bold py-3" style="background-color: #F93318; border-radius: 15px 15px 0 0;">
            TAMBAH KARTU
        </div>
        <div class="card-body p-4">
            <form action="{{ route('cards.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold small">Nama Kartu</label>
                    <input type="text" name="name" class="form-control shadow-sm" required>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="fw-bold small">PSA Rating</label>
                        <input type="number" name="psa" class="form-control shadow-sm" min="1" max="10" required>
                    </div>
                    <div class="col-6 mb-3">
                        <label class="fw-bold small">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control shadow-sm" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="fw-bold small">Foto Kartu</label>
                    <input type="file" name="image" class="form-control shadow-sm" required>
                </div>
                <button type="submit" class="btn text-white w-100 fw-bold shadow-sm" style="background-color: #F93318; border-radius: 10px;">SIMPAN</button>
                <a href="{{ route('cards.index') }}" class="btn btn-light w-100 mt-2 small">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection