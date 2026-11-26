<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f2e5a">
    <title>@yield('title', 'Open Donasi') – {{ config('donasi.portal_name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/donasi.css') }}">
</head>
<body>
    <div class="portal-bar">
        <div class="container">
            <a href="{{ config('donasi.portal_url') }}">&larr; Kembali ke portal {{ config('donasi.portal_name') }}</a>
            <span>Donasi tanpa perlu daftar atau login</span>
        </div>
    </div>

    <header class="site-header">
        <div class="container">
            <a class="brand" href="{{ route('home') }}">Open Donasi<small>{{ config('donasi.portal_name') }}</small></a>
            <nav class="nav" aria-label="Menu utama">
                <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Beranda</a>
                <a href="{{ route('program.index') }}" @class(['active' => request()->routeIs('program.*')])>Program</a>
                <a href="{{ route('donasi.track') }}" @class(['active' => request()->routeIs('donasi.track')])>Cek donasi</a>
            </nav>
        </div>
    </header>

    <main>
        @if (session('success'))
            <div class="container"><div class="alert alert-success">{{ session('success') }}</div></div>
        @endif
        @if (session('error'))
            <div class="container"><div class="alert alert-error">{{ session('error') }}</div></div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container">
            <p style="margin:0">Open Donasi adalah bagian dari <a href="{{ config('donasi.portal_url') }}">portal {{ config('donasi.portal_name') }}</a>.
            Dana yang terkumpul dilaporkan penggunaannya di halaman setiap program.</p>
        </div>
    </footer>
</body>
</html>
