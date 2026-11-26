@extends('layouts.app')
@section('title', 'Donasi diterima')

@section('content')
<div class="narrow section">
    <div class="panel">
        <h1 style="font-size:1.6rem">Terima kasih, {{ $donation->donor_name }}.</h1>
        <p>Donasi Anda sebesar <strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong> untuk
           <strong>{{ $donation->program->title }}</strong> sudah kami terima dan sedang menunggu verifikasi admin.</p>

        <p style="margin-bottom:0">Simpan kode donasi ini untuk mengecek statusnya:</p>
        <div class="code-box">{{ $donation->code }}</div>

        <div class="alert alert-warn" style="margin-top:0">
            Karena Anda berdonasi tanpa akun, kode ini satu-satunya cara melacak donasi. Tangkap layar halaman ini.
        </div>

        @if ($donation->contact_is_email)
            <p>Hasil verifikasi juga akan dikirim ke <strong>{{ $donation->contact }}</strong>.</p>
        @else
            <p>Hasil verifikasi dapat dicek di halaman Cek donasi memakai kode di atas.</p>
        @endif

        <div class="actions">
            <a class="btn btn-primary" href="{{ route('donasi.track', ['code' => $donation->code]) }}">Cek status donasi</a>
            <a class="btn btn-outline" href="{{ route('program.index') }}">Lihat program lain</a>
        </div>
    </div>
</div>
@endsection
