<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f2e5a">
    <title>Daftar – Open Donasi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/donasi.css') }}?v={{ filemtime(public_path('css/donasi.css')) }}">
    <style>
        .split-auth { min-height: 100vh; display: grid; grid-template-columns: 1fr 1fr; background: linear-gradient(135deg, #f7f9fd 0%, #eaf0fa 100%); }
        .split-visual {
            position: relative; overflow: hidden; padding: 2.5rem;
            background: radial-gradient(circle at 20% 25%, #1d4b8f 0%, #0f2e5a 48%, #091d3b 100%);
            display: flex; flex-direction: column; justify-content: space-between; color: #fff;
        }
        .split-visual::after {
            content: ""; position: absolute; inset: 0; pointer-events: none;
            background: linear-gradient(90deg, transparent 58%, rgba(247, 249, 253, 0.92) 96%, #f7f9fd 100%);
        }
        .split-badge {
            position: relative; z-index: 2; width: 56px; height: 56px; border-radius: 999px;
            background: #fff; color: var(--navy-dark); font-weight: 800; font-size: 1.15rem;
            display: grid; place-items: center; box-shadow: 0 8px 24px rgba(0,0,0,.22);
            text-decoration: none;
        }
        .split-caption { position: relative; z-index: 2; max-width: 34ch; margin-bottom: 1.5rem; }
        .split-caption h2 { color: #fff; font-size: 1.75rem; margin-bottom: .5rem; }
        .split-caption p { color: #d0def2; margin: 0; font-size: .98rem; }
        .split-form-wrap { display: grid; place-items: center; padding: 2rem 1.5rem; }
        .split-form { width: min(440px, 100%); }
        .split-form h1 { font-size: 2rem; margin-bottom: .35rem; color: var(--navy-dark); }
        .split-form .sub { color: var(--muted); margin-bottom: 1.4rem; font-size: .96rem; }
        .icon-input { position: relative; }
        .icon-input svg { position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; color: #8c98ab; pointer-events: none; }
        .icon-input input {
            padding-left: 2.75rem; height: 48px; border-radius: 12px; background: #fff;
            border: 1px solid #d7e0ee; box-shadow: 0 2px 6px rgba(15,46,90,.03);
        }
        .btn-pill {
            width: 100%; height: 48px; border-radius: 999px; border: 0; cursor: pointer;
            background: linear-gradient(90deg, var(--navy) 0%, #1b4b91 100%);
            color: #fff; font: inherit; font-weight: 700; font-size: 1rem;
            box-shadow: 0 8px 20px rgba(15,46,90,.22); margin-top: .4rem;
        }
        .btn-pill:hover { filter: brightness(1.06); }
        .split-links { text-align: center; margin-top: 1.25rem; font-size: .93rem; color: var(--muted); }
        .split-links a { color: var(--navy); font-weight: 700; text-decoration: none; }
        .split-links a:hover { text-decoration: underline; }
        .split-back { display: inline-block; margin-top: .65rem; font-weight: 600; }
        @media (max-width: 860px) {
            .split-auth { grid-template-columns: 1fr; }
            .split-visual { min-height: 180px; padding: 1.5rem; }
            .split-visual::after { background: linear-gradient(180deg, transparent 55%, #f7f9fd 100%); }
        }
    </style>
</head>
<body>
<div class="split-auth">
    <div class="split-visual">
        <a class="split-badge" href="{{ route('home') }}" title="Beranda Open Donasi">OD</a>
        <div class="split-caption">
            <h2>Bergabung di Open Donasi</h2>
            <p>Karang Taruna Kecamatan Bengkalis — bersama menyalurkan bantuan yang tepat sasaran.</p>
        </div>
    </div>

    <div class="split-form-wrap">
        <div class="split-form">
            <h1>Daftar ke Open Donasi</h1>
            <p class="sub">Buat akun baru dengan email atau nomor HP Anda.</p>

            @if ($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('user.register.submit') }}">
                @csrf
                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <div class="icon-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autofocus>
                    </div>
                </div>

                <div class="field">
                    <label for="identifier">Email atau nomor HP</label>
                    <div class="icon-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="text" id="identifier" name="identifier" value="{{ old('identifier') }}" placeholder="Masukkan email atau nomor HP" required>
                    </div>
                </div>

                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="icon-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                    </div>
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi kata sandi</label>
                    <div class="icon-input">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required>
                    </div>
                </div>

                <button class="btn-pill" type="submit">Daftar</button>
            </form>

            <div class="split-links">
                <div>Sudah punya akun? <a href="{{ route('user.login') }}">Masuk</a></div>
                <a class="split-back" href="{{ route('home') }}">&larr; Kembali ke beranda</a>
            </div>
        </div>
    </div>
</div>
</body>
</html>
