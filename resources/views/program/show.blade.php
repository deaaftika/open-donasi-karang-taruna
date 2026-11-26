@extends('layouts.app')
@section('title', $program->title)

@section('content')
<div class="container detail">
    <div>
        @if ($program->image_path)
            <div class="cover"><img src="{{ asset('storage/' . $program->image_path) }}" alt=""></div>
        @endif

        <p>
            <span class="tag">{{ $program->category }}</span>
            <span class="badge badge-{{ $program->status }}">{{ $program->is_running ? 'Berjalan' : 'Selesai' }}</span>
        </p>
        <h1>{{ $program->title }}</h1>

        <div class="panel">
            <h2>Tentang program</h2>
            {!! nl2br(e($program->description)) !!}
        </div>

        <div class="panel">
            <h2>Laporan penyaluran dana</h2>
            <p class="muted">
                Terkumpul <strong>Rp {{ number_format($program->collected, 0, ',', '.') }}</strong>,
                disalurkan <strong>Rp {{ number_format($spent, 0, ',', '.') }}</strong>,
                sisa <strong>Rp {{ number_format($program->collected - $spent, 0, ',', '.') }}</strong>.
            </p>

            @if ($program->activeFundReports->isEmpty())
                <p class="muted" style="margin:0">Belum ada penyaluran dana untuk program ini.</p>
            @else
                @foreach ($program->activeFundReports as $r)
                    <div class="report-item">
                        @if ($r->photo_path)
                            <img src="{{ asset('storage/' . $r->photo_path) }}" alt="Dokumentasi: {{ $r->title }}">
                        @else
                            <div class="noimg"></div>
                        @endif
                        <div>
                            <strong>{{ $r->title }}</strong><br>
                            <span class="muted">
                                {{ $r->spent_at->translatedFormat('d F Y') }}
                                &middot; Penerima: {{ $r->recipient ?? '-' }}
                                &middot; {{ $r->method_label }}
                            </span>
                            @if ($r->description)<br>{{ $r->description }}@endif
                        </div>
                        <strong>Rp {{ number_format($r->amount, 0, ',', '.') }}</strong>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <aside class="side-sticky">
        <div class="panel">
            <p class="big-number">Rp {{ number_format($program->collected, 0, ',', '.') }}</p>
            <p class="muted">terkumpul dari target Rp {{ number_format($program->target_amount, 0, ',', '.') }}</p>
            <div class="progress" role="progressbar" aria-valuenow="{{ $program->progress }}" aria-valuemin="0" aria-valuemax="100"><span style="width: {{ $program->progress }}%"></span></div>
            <div class="money-row" style="margin:.5rem 0 1rem"><span>{{ $program->progress }}% tercapai</span><span>{{ $donorCount }} donasi</span></div>

            @if ($program->is_running)
                <a class="btn btn-accent btn-block" href="{{ route('donasi.create', $program) }}">Donasi sekarang</a>
            @else
                <div class="alert alert-warn" style="margin:0">Program ini sudah selesai dan tidak menerima donasi baru.</div>
            @endif
        </div>

        <div class="panel">
            <h3>Donatur terbaru</h3>
            @if ($donors->isEmpty())
                <p class="muted" style="margin:0">Belum ada donasi terverifikasi.</p>
            @else
                <ul class="list-plain">
                    @foreach ($donors as $d)
                        <li>
                            <span>{{ $d->public_name }}@if ($d->message)<br><small class="muted">“{{ $d->message }}”</small>@endif</span>
                            <strong>Rp {{ number_format($d->amount, 0, ',', '.') }}</strong>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </aside>
</div>
@endsection