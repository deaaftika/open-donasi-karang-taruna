@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<h1>Dashboard</h1>

<div class="stats">
    <div class="stat"><p>Total terkumpul</p><strong>Rp {{ number_format($stats['collected'], 0, ',', '.') }}</strong></div>
    <div class="stat"><p>Donasi masuk</p><strong>{{ $stats['incoming'] }}</strong></div>
    <div class="stat"><p>Menunggu verifikasi</p><strong>{{ $stats['pending'] }}</strong></div>
    <div class="stat"><p>Program aktif</p><strong>{{ $stats['active_programs'] }}</strong></div>
</div>

<div class="section-head"><h2>Perlu diverifikasi</h2><a href="{{ route('admin.donasi.index', ['status' => 'menunggu']) }}">Lihat semua</a></div>

@if ($pending->isEmpty())
    <div class="panel">Tidak ada donasi yang menunggu verifikasi.</div>
@else
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Donatur</th><th>Program</th><th class="num">Nominal</th><th>Masuk</th><th></th></tr></thead>
            <tbody>
            @foreach ($pending as $d)
                <tr>
                    <td>{{ $d->code }}</td>
                    <td>{{ $d->donor_name }}</td>
                    <td>{{ $d->program->title }}</td>
                    <td class="num">Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                    <td>{{ $d->created_at->diffForHumans() }}</td>
                    <td><a class="btn btn-primary btn-sm" href="{{ route('admin.donasi.show', $d) }}">Periksa</a></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
