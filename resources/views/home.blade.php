@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container">
        <div>
            <h1>Berbagi untuk warga Bengkalis, dengan laporan yang bisa Anda baca.</h1>
            <p>Pilih program kebaikan, salurkan donasi sesuai kemampuan, lalu unggah bukti pembayaran.
               Setiap rupiah yang terverifikasi tercatat dan penggunaannya dilaporkan secara transparan per program.</p>
            <div class="hero-actions">
                <a class="btn btn-accent" href="{{ route('program.index') }}">Pilih program donasi</a>
                <a class="btn btn-outline" href="{{ route('donasi.track') }}">Cek status donasi saya</a>
            </div>
        </div>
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
