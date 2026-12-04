@extends('layouts.app')
@section('title', 'Akun saya')

@section('content')
<div class="narrow" style="padding:2rem 0">
    <div class="panel">
        <div class="section-head" style="margin-bottom:1rem">
            <div>
                <h1 style="font-size:1.6rem;margin-bottom:.2rem">Akun saya</h1>
                <p class="muted" style="margin:0">Informasi akun dan riwayat donasi Anda.</p>
            </div>
            <form method="POST" action="{{ route('user.logout') }}">
                @csrf
                <button class="btn btn-outline btn-sm" type="submit">Keluar</button>
            </form>
        </div>

        <dl class="kv">
            <dt>Nama lengkap</dt>
            <dd>{{ $user->name }}</dd>
            @if ($user->email)
                <dt>Email</dt>
                <dd>{{ $user->email }}</dd>
            @endif
            @if ($user->phone)
                <dt>Nomor HP</dt>
                <dd>{{ $user->phone }}</dd>
            @endif
        </dl>
    </div>

    <div class="panel">
        <h2>Riwayat donasi saya</h2>
        @if ($donations->isEmpty())
            <p class="muted" style="margin:0">Belum ada donasi yang tercatat dengan email atau nomor HP akun ini.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Kode</th><th>Program</th><th class="num">Nominal</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($donations as $d)
                            <tr>
                                <td><a href="{{ route('donasi.track', ['code' => $d->code]) }}">{{ $d->code }}</a></td>
                                <td>{{ $d->program->title ?? '-' }}</td>
                                <td class="num">Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                                <td><span class="badge badge-{{ $d->status }}">{{ ucfirst($d->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
