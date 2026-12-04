<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Admin') – Open Donasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/donasi.css') }}?v={{ filemtime(public_path('css/donasi.css')) }}">
</head>
<body>
<div class="admin">
    <aside class="admin-side">
        <a class="brand" href="{{ route('admin.dashboard') }}">Open Donasi<small>Panel admin</small></a>
        <nav aria-label="Menu admin">
            <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
            <a href="{{ route('admin.donasi.index') }}" @class(['active' => request()->routeIs('admin.donasi.*')])>Donasi</a>
            <a href="{{ route('admin.program.index') }}" @class(['active' => request()->routeIs('admin.program.*') || request()->routeIs('admin.laporan.*')])>Program</a>
            <a href="{{ route('admin.rekap') }}" @class(['active' => request()->routeIs('admin.rekap')])>Rekap</a>
            <form method="POST" action="{{ route('admin.view-site') }}" style="margin:0">
                @csrf
                <button type="submit" class="nav-link-btn">Lihat website</button>
            </form>
        </nav>

        <form class="logout-form" method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit">Keluar</button>
        </form>
    </aside>

    <div class="admin-main">
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
        @yield('content')
    </div>
</div>
</body>
</html>