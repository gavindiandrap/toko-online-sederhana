<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Online Sederhana')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand-primary: #4f46e5;
            --brand-soft: #eef2ff;
            --surface-bg: #f8fafc;
        }
        body {
            background-color: var(--surface-bg);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-clean {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
        }
        .brand-badge {
            background: var(--brand-soft);
            color: var(--brand-primary);
            padding: 6px 10px;
            border-radius: 10px;
            font-weight: 700;
        }
        .card-soft {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 24px -10px rgba(79, 70, 229, 0.18);
        }
        .btn-brand {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #fff;
            border-radius: 10px;
        }
        .btn-brand:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            color: #fff;
        }
        .form-control, .form-select {
            border-radius: 10px;
            border-color: #cbd5e1;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.12);
        }
        footer {
            margin-top: auto;
            border-top: 1px solid #e2e8f0;
            background: #ffffff;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-clean sticky-top">
    <div class="container py-1">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('catalog.index') }}">
            <span class="brand-badge">TOKO</span>
            <span class="fw-semibold">Sederhana</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('catalog.index') }}">Katalog</a>
                </li>

                @auth
                    @if(auth()->user()->role === 'pelanggan')
                        @php
                            $cartCount = \App\Models\CartItem::where('user_id', auth()->id())->sum('quantity');
                        @endphp
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cart.index') }}">
                                Keranjang <span class="badge rounded-pill text-bg-primary">{{ $cartCount }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('orders.index') }}">Pesanan Saya</a>
                        </li>
                    @elseif(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.categories.index') }}">Kategori</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.products.index') }}">Produk</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders.index') }}">Pesanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.orders.report') }}">Laporan</a></li>
                    @endif
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2">
                @auth
                    <span class="text-muted small d-none d-lg-inline">{{ auth()->user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary btn-sm rounded-3">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm rounded-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-brand btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container my-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-3 border-0 shadow-sm">
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<footer class="py-3 mt-5">
    <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center small text-muted">
        <span>Toko Online Sederhana — Projek Akhir Pemrograman Web 2</span>
        <span>Laravel & MySQL</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>