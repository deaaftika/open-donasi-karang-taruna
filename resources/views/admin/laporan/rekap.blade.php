@extends('layouts.admin')
@section('title', 'Rekap')

@section('content')
<h1>Rekap</h1>

<h2>Donasi per status</h2>
<div class="table-wrap" style="margin-bottom:1.5rem">
    <table>
        <thead><tr><th>Status</th><th class="num">Jumlah donasi</th><th class="num">Total nominal</th></tr></thead>
        <tbody>
        @foreach (['menunggu' => 'Menunggu verifikasi', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak'] as $key => $label)
            <tr>
                <td><span class="badge badge-{{ $key }}">{{ $label }}</span></td>
                <td class="num">{{ $byStatus[$key]->total ?? 0 }}</td>
                <td class="num">Rp {{ number_format($byStatus[$key]->nominal ?? 0, 0, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

<h2>Dana terkumpul per kategori</h2>
<p class="muted">Hanya dari donasi terverifikasi.</p>
<div class="table-wrap">
    <table>
        <thead><tr><th>Kategori</th><th class="num">Jumlah donasi</th><th class="num">Dana terkumpul</th></tr></thead>
        <tbody>
        @forelse ($byCategory as $row)
            <tr>
                <td>{{ $row->category }}</td>
                <td class="num">{{ $row->donations_count }}</td>
                <td class="num">Rp {{ number_format($row->collected, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="3" class="muted">Belum ada program.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
