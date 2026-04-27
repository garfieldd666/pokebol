@extends('layouts.app')

@section('content')
<style>
    .login-wrapper { min-height: 70vh; display: flex; align-items: center; justify-content: center; }
    .login-box { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
    .login-box h2 { font-weight: 800; border-bottom: 3px solid #F93318; display: inline-block; padding-bottom: 5px; margin-bottom: 30px; }
    .form-input { border: none; border-bottom: 2px solid #eee; width: 100%; padding: 12px 5px; margin-bottom: 20px; outline: none; }
    .form-input:focus { border-bottom-color: #F93318; }
    .btn-login { background: linear-gradient(to right, #333, #000); color: white; border: none; padding: 12px; border-radius: 25px; width: 100%; font-weight: bold; }
</style>

<div class="login-wrapper">
    <div class="login-box">
        <h2>LOGIN</h2>
        @if($errors->any())
            <div class="alert alert-danger py-2 border-0 small mb-4">{{ $errors->first() }}</div>
        @endif
        @if(session('success'))
            <div class="alert alert-success py-2 border-0 small mb-4">{{ session('success') }}</div>
        @endif
        <form action="{{ route('login') }}" method="POST">
            @csrf 
            <input type="email" name="email" class="form-input" placeholder="Email" required value="{{ old('email') }}">
            <input type="password" name="password" class="form-input" placeholder="Password" required>
            <button type="submit" class="btn-login shadow-sm">MASUK</button>
            <p class="mt-4 mb-0 text-muted small">Belum punya akun? <a href="{{ route('register') }}" class="text-danger fw-bold">Daftar</a></p>
        </form>
    </div>
</div>
@endsection