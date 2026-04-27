@extends('layouts.app') @section('content')
<style>
    /* Membuat latar belakang hijau gradasi */
    body {
        background: linear-gradient(135deg, #ff0000 0%, #e5e5e5 100%);
        height: 100vh;
        margin: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-box {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
        text-align: center;
    }

    .login-box h2 {
        border-bottom: 2px solid #ff2a04;
        display: inline-block;
        padding-bottom: 5px;
        letter-spacing: 3px;
        margin-bottom: 30px;
    }

    .form-input {
        border: none;
        border-bottom: 1px solid #ccc;
        width: 100%;
        padding: 10px 0;
        margin-bottom: 20px;
        outline: none;
    }

    .btn-login {
        background: linear-gradient(to right, #191919, #000000);
        color: white;
        border: none;
        padding: 10px 30px;
        border-radius: 20px;
        width: 100%;
        font-weight: bold;
        cursor: pointer;
    }
</style>

<div class="login-box">
    <h2>LOGIN</h2>

    @if($errors->any())
        <p style="color: red; font-size: 0.8rem;">{{ $errors->first() }}</p>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf <input type="email" name="email" class="form-input" placeholder="Email" required>
        <input type="password" name="password" class="form-input" placeholder="Password" required>
        
        <button type="submit" class="btn-login">LOGIN</button>
        
        <p style="margin-top: 15px; font-size: 0.8rem;">
            Don't have account yet? <a href="{{ route('register') }}" style="color: #ff2a04;">Register</a>
        </p>
    </form>
</div>
@endsection