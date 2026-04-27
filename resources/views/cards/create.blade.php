@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 600px;">
    <div class="card shadow border-0" style="border-radius: 15px;">
        <div class="card-header text-white text-center fw-bold py-3" style="background-color: #F93318; border-radius: 15px 15px 0 0;">
            <i class="bi bi-plus-lg me-2"></i> Tambah Kartu Pokemon Baru
        </div>
        
        <div class="card-body p-4">
            {{-- Menampilkan Error Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cards.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-3 text-start">
                    <label class="form-label fw-bold">Nama Kartu</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Pikachu">
                </div>

                <div class="mb-3 text-start">
                    <label class="form-label fw-bold">Kategori</label>
                    <select name="category_id" class="form-select">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3 text-start">
                        <label class="form-label fw-bold">PSA Rating (0-10)</label> 
                        <input type="number" name="psa" class="form-control" min="0" max="10" placeholder="0-10" value="{{ old('psa') }}">
                    </div>

                    <div class="col-md-6 mb-3 text-start">
                        <label class="form-label fw-bold">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="price" class="form-control" placeholder="Contoh: 500000" value="{{ old('price') }}">
                        </div>
                    </div>
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label fw-bold">Foto Kartu</label>
                    <input type="file" name="image" class="form-control">
                    <small class="text-muted text-italic">*Format: JPG, JPEG, atau PNG (Maks 2MB)</small>
                </div>

                <div class="mt-4">
                    <button type="submit" class="btn text-white w-100 btn-lg fw-bold shadow-sm" style="background-color: #F93318; border-radius: 10px;">
                        Simpan Kartu
                    </button>
                    
                    <a href="{{ route('cards.index') }}" class="btn btn-outline-secondary w-100 mt-2 fw-bold" style="border-radius: 10px; border-width: 2px;">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection