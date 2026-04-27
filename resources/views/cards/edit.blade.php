@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-success text-white p-3">
                    <h5 class="mb-0 fw-bold">Edit Kartu: {{ $card->name }}</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('cards.update', $card->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Kartu</label>
                            <input type="text" name="name" class="form-control border-success" value="{{ $card->name }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="category_id" class="form-select border-success" required>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $card->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">PSA Grade</label>
                                <input type="number" name="psa" class="form-control border-success" value="{{ $card->psa }}" min="1" max="10">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga (Rp)</label>
                            <input type="number" name="price" class="form-control border-success" value="{{ $card->price }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Update Gambar (URL atau File)</label>
                            <input type="text" name="image_url" class="form-control border-success mb-2" placeholder="Masukkan URL gambar jika ada" value="{{ filter_var($card->image, FILTER_VALIDATE_URL) ? $card->image : '' }}">
                            <input type="file" name="image_file" class="form-control border-success">
                            <small class="text-muted mt-1 d-block">Kosongkan jika tidak ingin mengubah gambar.</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('cards.index') }}" class="btn btn-light px-4">Batal</a>
                            <button type="submit" class="btn btn-success px-5 shadow-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection