<div style="font-family:Arial,sans-serif;color:#1b2433;max-width:520px">
    <h2 style="color:#0f2e5a">Open Donasi – {{ config('donasi.portal_name') }}</h2>
    <p>Halo {{ $donation->donor_name }},</p>
    @if ($donation->status === 'terverifikasi')
        <p>Donasi Anda sebesar <strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong> untuk program
        <strong>{{ $donation->program->title }}</strong> sudah <strong>terverifikasi</strong>. Terima kasih atas kebaikan Anda.</p>
    @else
        <p>Mohon maaf, donasi Anda sebesar <strong>Rp {{ number_format($donation->amount, 0, ',', '.') }}</strong> untuk program
        <strong>{{ $donation->program->title }}</strong> <strong>ditolak</strong>.</p>
        <p>Alasan: {{ $donation->rejection_reason }}</p>
    @endif
    <p>Kode donasi: <strong>{{ $donation->code }}</strong><br>
    Cek status kapan saja: <a href="{{ route('donasi.track', ['code' => $donation->code]) }}">{{ route('donasi.track', ['code' => $donation->code]) }}</a></p>
</div>
