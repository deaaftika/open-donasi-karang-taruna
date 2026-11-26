@extends('layouts.admin')
@section('title', 'Daftar donasi')

@section('content')
<h1>Daftar donasi</h1>

<div class="tabs">
    <a class="chip @if (! $status) active @endif" href="{{ route('admin.donasi.index') }}">Semua</a>
    <a class="chip @if ($status === 'menunggu') active @endif" href="{{ route('admin.donasi.index', ['status' => 'menunggu']) }}">Menunggu ({{ $counts['menunggu'] ?? 0 }})</a>
    <a class="chip @if ($status === 'terverifikasi') active @endif" href="{{ route('admin.donasi.index', ['status' => 'terverifikasi']) }}">Terverifikasi ({{ $counts['terverifikasi'] ?? 0 }})</a>
    <a class="chip @if ($status === 'ditolak') active @endif" href="{{ route('admin.donasi.index', ['status' => 'ditolak']) }}">Ditolak ({{ $counts['ditolak'] ?? 0 }})</a>
</div>

<div class="table-wrap">
    <table>
        <thead><tr><th>Kode</th><th>Donatur</th><th>Program</th><th class="num">Nominal</th><th>Metode</th><th>Status</th><th>Masuk</th><th></th></tr></thead>
        <tbody>
        @forelse ($donations as $d)
            <tr>
                <td>{{ $d->code }}</td>
                <td>{{ $d->donor_name }}@if ($d->is_anonymous) <span class="tag">Anonim</span>@endif</td>
                <td>{{ $d->program->title }}</td>
                <td class="num">Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                <td>{{ $d->method_label }}</td>
                <td><span class="badge badge-{{ $d->status }}">{{ $d->status_label }}</span></td>
                <td>{{ $d->created_at->format('d/m/Y H:i') }}</td>
                <td><a class="btn btn-outline btn-sm" href="{{ route('admin.donasi.show', $d) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="muted">Belum ada donasi pada filter ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $donations->links('partials.pagination') }}</div>
@endsection
