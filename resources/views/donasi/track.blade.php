@extends('layouts.app')
@section('title', 'Cek donasi')

@section('content')
<div class="narrow section">
    <div class="panel">
        <h1 style="font-size:1.6rem">Cek status donasi</h1>
        <form class="search" method="GET" action="{{ route('donasi.track') }}">
            <input type="text" name="code" value="{{ $code }}" placeholder="Contoh: DON-261114-AB12C" aria-label="Kode donasi" required>
            <button class="btn btn-primary" type="submit">Cek</button>
        </form>

        @if ($code !== '' && ! $donation)
            <div class="alert alert-error">Kode donasi tidak ditemukan. Periksa kembali penulisannya.</div>
        @endif

        @if ($donation)
            <dl class="kv" style="margin-top:1rem">
                <dt>Kode</dt><dd>{{ $donation->code }}</dd>
                <dt>Status</dt><dd><span class="badge badge-{{ $donation->status }}">{{ $donation->status_label }}</span></dd>
                <dt>Program</dt><dd><a href="{{ route('program.show', $donation->program) }}">{{ $donation->program->title }}</a></dd>
                <dt>Nominal</dt><dd>Rp {{ number_format($donation->amount, 0, ',', '.') }}</dd>
                <dt>Metode</dt><dd>{{ $donation->method_label }}</dd>
                <dt>Dikirim</dt><dd>{{ $donation->created_at->translatedFormat('d F Y, H:i') }}</dd>
                @if ($donation->status === 'ditolak')
                    <dt>Alasan ditolak</dt><dd>{{ $donation->rejection_reason }}</dd>
                @endif
            </dl>
            @if ($donation->status === 'ditolak')
                <p class="hint" style="margin-top:1rem">Jika Anda sudah mentransfer, hubungi pengurus Karang Taruna melalui portal dengan menyebutkan kode donasi ini.</p>
            @endif
        @endif
    </div>
</div>
@endsection
