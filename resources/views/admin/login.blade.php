<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Masuk admin – Open Donasi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/donasi.css') }}">
</head>
<body>
<div class="login-wrap">
    <form class="login-card" method="POST" action="{{ route('admin.login') }}">
        @csrf
        <h1 style="font-size:1.5rem">Masuk admin</h1>
        <p class="muted">Khusus bendahara atau pengelola Open Donasi.</p>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <input type="password" id="password" name="password" required autocomplete="current-password">
        </div>
        <div class="field">
            <label class="check"><input type="checkbox" name="remember" value="1" @checked(old('remember', true))><span>Ingat saya di perangkat ini</span></label>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Masuk</button>
        <p style="margin:1rem 0 0;text-align:center"><a href="{{ route('home') }}">Kembali ke Open Donasi</a></p>
    </form>
</div>
</body>
</html>
