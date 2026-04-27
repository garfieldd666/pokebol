<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokeStore aripin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .main-content { min-height: 80vh; padding: 2rem 0; }
        .navbar-brand img { filter: drop-shadow(0 0 2px rgba(255,255,255,0.5)); }
    </style>
</head>
<body>
    @if(!Route::is('login') && !Route::is('register'))
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background-color: #F93318;">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('cards.index') }}">
                <img src="https://upload.wikimedia.org/wikipedia/commons/9/98/International_Pok%C3%A9mon_logo.svg" height="30" class="me-2">
                POKESTORE
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cards.index') ? 'active fw-bold' : '' }}" href="{{ route('cards.index') }}">Katalog</a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('wishlist.index') ? 'active fw-bold' : '' }}" href="{{ route('wishlist.index') }}">Wishlist</a>
                    </li>
                    @if(auth()->user()->role == 'admin')
                    <li class="nav-item">
                        <a class="nav-link text-warning fw-bold" href="{{ route('cards.create') }}"> + Tambah Kartu</a>
                    </li>
                    @endif
                    @endauth
                </ul>
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    @endif

    <div class="container main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>