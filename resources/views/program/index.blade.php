@extends('layouts.app')
@section('title', 'Program donasi')

@section('content')
<section class="section">
    <div class="container">
        <h1 style="font-size:1.9rem">Program donasi</h1>

        <form class="search" method="GET" action="{{ route('program.index') }}">
            @if (request('kategori'))<input type="hidden" name="kategori" value="{{ request('kategori') }}">@endif
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama program" aria-label="Cari program">
            <button class="btn btn-primary" type="submit">Cari</button>
        </form>

        <div class="filters">
            <a class="chip @if (! request('kategori')) active @endif" href="{{ route('program.index', array_filter(['q' => request('q')])) }}">Semua</a>
            @foreach (config('donasi.categories') as $cat)
                <a class="chip @if (request('kategori') === $cat) active @endif"
                   href="{{ route('program.index', array_filter(['kategori' => $cat, 'q' => request('q')])) }}">{{ $cat }}</a>
            @endforeach
        </div>

        @if ($programs->isEmpty())
            <div class="panel">Tidak ada program yang cocok. Coba kata kunci atau kategori lain.</div>
        @else
            <div class="grid">
                @foreach ($programs as $program)
                    @include('partials.program-card', ['program' => $program])
                @endforeach
            </div>
            <div class="pagination">{{ $programs->links('partials.pagination') }}</div>
        @endif
    </div>
</section>
@endsection
