@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div>
            <h1>Berbagi untuk warga Bengkalis, dengan laporan yang bisa Anda baca.</h1>
            <p>Pilih program, isi nominal sesuai kemampuan, lalu unggah bukti pembayaran. Tidak perlu membuat akun.
               Setiap rupiah yang terverifikasi tercatat dan penggunaannya dilaporkan per program.</p>
            <div class="hero-actions">
                <a class="btn btn-accent" href="{{ route('program.index') }}">Pilih program donasi</a>
                <a class="btn btn-outline" href="{{ route('donasi.track') }}">Cek status donasi saya</a>
            </div>
        </div>

        <aside class="ledger" aria-label="Ringkasan donasi">
            <h2>Dana terkumpul</h2>
            <p class="total">Rp {{ number_format($stats['collected'], 0, ',', '.') }}</p>
            <p class="sub">dari {{ $stats['donors'] }} donasi terverifikasi di {{ $stats['programs'] }} program</p>
            @if ($recent->isNotEmpty())
                <ul>
                    @foreach ($recent as $d)
                        <li>
                            <span>{{ $d->public_name }}<small>{{ $d->program->title }}</small></span>
                            <span>Rp {{ number_format($d->amount, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="muted" style="padding-bottom:.75rem">Belum ada donasi terverifikasi. Jadilah yang pertama.</p>
            @endif
        </aside>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Program yang sedang berjalan</h2>
            <a href="{{ route('program.index') }}">Lihat semua program</a>
        </div>

        <div class="filters" aria-label="Kategori">
            @foreach (config('donasi.categories') as $cat)
                <a class="chip" href="{{ route('program.index', ['kategori' => $cat]) }}">{{ $cat }}</a>
            @endforeach
        </div>

        @if ($programs->isEmpty())
            <div class="panel">Belum ada program yang berjalan.</div>
        @else
            <div class="grid">
                @foreach ($programs as $program)
                    @include('partials.program-card', ['program' => $program])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
