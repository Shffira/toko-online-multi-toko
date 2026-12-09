<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pasar Digital Nusantara')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">Pasar Digital Nusantara</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>

                @if (! auth()->check() || auth()->user()->isBuyer())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('cart.index') }}">
                            Keranjang
                            <span class="badge bg-light text-dark">{{ count(session('cart', [])) }}</span>
                        </a>
                    </li>
                @endif

                @auth
                    @if (auth()->user()->isBuyer())
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Pesanan Saya</a></li>
                    @elseif (auth()->user()->isSeller())
                        <li class="nav-item"><a class="nav-link" href="{{ route('seller.dashboard') }}">Dashboard Toko</a></li>
                        @if (auth()->user()->store?->isApproved())
                            <li class="nav-item"><a class="nav-link" href="{{ route('seller.products.index') }}">Produk</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('seller.orders.index') }}">Pesanan Masuk</a></li>
                        @endif
                    @elseif (auth()->user()->isAdmin())
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders.index') }}">Transaksi</a></li>
                    @endif
                    <li class="nav-item text-white-50 small">{{ auth()->user()->name }} ({{ auth()->user()->role }})</li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-light">Logout</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    <li class="nav-item"><a class="btn btn-sm btn-warning" href="{{ route('stores.create') }}">Daftar Toko</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @foreach (['alert' => 'warning', 'success' => 'success', 'error' => 'danger', 'status' => 'info'] as $key => $class)
        @if (session($key))
            <div class="alert alert-{{ $class }} alert-dismissible fade show" role="alert">
                {{ session($key) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
