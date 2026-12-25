<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 d-print-none">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">{{ config('app.name') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                @auth
                    @if(auth()->user()->isPelanggan())
                        <li class="nav-item"><a class="nav-link" href="{{ route('portal.orders') }}">Pesanan Saya</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.create') }}">Transaksi Baru</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('orders.index') }}">Daftar Pesanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('customers.index') }}">Pelanggan</a></li>
                    @endif
                    @if(auth()->user()->isOwner())
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.reports') }}">Laporan</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.expenses.index') }}">Pengeluaran</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.services.index') }}">Layanan &amp; Harga</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('owner.employees.index') }}">Karyawan</a></li>
                    @endif
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Cek Laundry</a></li>
                @endauth
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item"><span class="navbar-text me-3">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span></li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="btn btn-sm btn-light">Keluar</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Masuk</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container pb-5">
    @if(session('success'))
        <div class="alert alert-success d-print-none">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger d-print-none">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul></div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>