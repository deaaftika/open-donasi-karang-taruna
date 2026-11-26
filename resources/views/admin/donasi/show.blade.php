@extends('layouts.admin')
@section('title', 'Detail donasi ' . $donation->code)

@section('content')
<p><a href="{{ route('admin.donasi.index') }}">&larr; Kembali ke daftar donasi</a></p>
<h1>Donasi {{ $donation->code }} <span class="badge badge-{{ $donation->status }}">{{ $donation->status_label }}</span></h1>

<div class="panel">
    <dl class="kv">
        <dt>Donatur</dt><dd>{{ $donation->donor_name }}@if ($donation->is_anonymous) <span class="tag">Tampil Anonim di publik</span>@endif</dd>
        <dt>Kontak</dt><dd>{{ $donation->contact }}</dd>
        <dt>Program</dt><dd>{{ $donation->program->title }}</dd>
        <dt>Nominal</dt><dd>Rp {{ number_format($donation->amount, 0, ',', '.') }}</dd>
        <dt>Metode</dt><dd>{{ $donation->method_label }}</dd>
        <dt>Tanggal masuk</dt><dd>{{ $donation->created_at->translatedFormat('d F Y, H:i') }}</dd>
        @if ($donation->message)<dt>Pesan</dt><dd>{{ $donation->message }}</dd>@endif
        @if ($donation->verified_at)
            <dt>Diproses</dt><dd>{{ $donation->verified_at->translatedFormat('d F Y, H:i') }} oleh {{ $donation->verifier->name ?? '-' }}</dd>
        @endif
        @if ($donation->rejection_reason)<dt>Alasan ditolak</dt><dd>{{ $donation->rejection_reason }}</dd>@endif
    </dl>
</div>

<div class="panel">
    <h2>Bukti pembayaran</h2>
    @if ($donation->proof_path)
        <a href="{{ route('admin.donasi.proof', $donation) }}" target="_blank" rel="noopener">
            <img class="proof" src="{{ route('admin.donasi.proof', $donation) }}" alt="Bukti pembayaran {{ $donation->code }}">
        </a>
    @else
        <p class="muted">Tidak ada bukti pembayaran.</p>
    @endif
</div>

@if ($donation->status === 'menunggu')
    <div class="panel">
        <h2>Verifikasi donasi</h2>
        <p class="muted">Cocokkan nominal dan tanggal pada bukti dengan mutasi rekening. Dana program hanya bertambah setelah donasi diverifikasi.</p>
        <div class="actions">
            <form method="POST" action="{{ route('admin.donasi.verify', $donation) }}" onsubmit="return confirm('Verifikasi donasi ini?')">
                @csrf
                <button class="btn btn-primary" type="submit">Verifikasi</button>
            </form>

            <form method="POST" action="{{ route('admin.donasi.reject', $donation) }}" style="flex:1;min-width:260px">
                @csrf
                <div class="field" style="margin-bottom:.5rem">
                    <label for="rejection_reason">Alasan penolakan</label>
                    <textarea id="rejection_reason" name="rejection_reason" style="min-height:70px" required>{{ old('rejection_reason') }}</textarea>
                    @error('rejection_reason')<div class="error">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-danger" type="submit">Tolak donasi</button>
            </form>
        </div>
    </div>
@endif
@endsection
