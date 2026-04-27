@extends('layouts.app')

@section('content')
<div class="container" style="max-width: 400px; margin-top: 50px;">
    <div class="card shadow border-0" style="border-radius: 15px;">
        <div class="card-header text-white text-center fw-bold py-3" style="background-color: #F93318; border-radius: 15px 15px 0 0;">
            DAFTAR AKUN POKESTORE
        </div>
        <div class="card-body p-4">
            <form action="/register" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="fw-bold">Email</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-4">
                    <label class="fw-bold">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn text-white w-100 fw-bold py-2" style="background-color: #F93318; border-radius: 10px;">
                    DAFTAR SEKARANG
                </button>
            </form>
            <div class="text-center mt-3">
                <small>Sudah punya akun? <a href="/login" class="text-danger fw-bold">Login di sini</a></small>
            </div>
        </div>
    </div>
</div>
@endsection