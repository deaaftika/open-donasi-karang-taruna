@extends('layouts.admin')
@section('title', 'Kelola program')

@section('content')
<div class="section-head">
    <h1 style="margin:0">Program</h1>
    <a class="btn btn-primary" href="{{ route('admin.program.create') }}">Tambah program</a>
</div>

<div class="table-wrap">
    <table>
        <thead><tr><th>Program</th><th>Kategori</th><th>Status</th><th class="num">Terkumpul</th><th class="num">Target</th><th></th></tr></thead>
        <tbody>
        @forelse ($programs as $p)
            <tr>
                <td><a href="{{ route('program.show', $p) }}" target="_blank" rel="noopener">{{ $p->title }}</a></td>
                <td>{{ $p->category }}</td>
                <td><span class="badge badge-{{ $p->status }}">{{ $p->is_running ? 'Berjalan' : 'Selesai' }}</span></td>
                <td class="num">Rp {{ number_format($p->collected, 0, ',', '.') }} ({{ $p->progress }}%)</td>
                <td class="num">Rp {{ number_format($p->target_amount, 0, ',', '.') }}</td>
                <td>
                    <div class="actions">
                        <a class="btn btn-outline btn-sm" href="{{ route('admin.program.edit', $p) }}">Ubah</a>
                        <a class="btn btn-outline btn-sm" href="{{ route('admin.laporan.index', $p) }}">Laporan dana ({{ $p->fund_reports_count }})</a>
                        @if (! $p->is_running)
                            <form method="POST" action="{{ route('admin.program.destroy', $p) }}" onsubmit="return confirm({{ \Illuminate\Support\Js::from('Hapus program "' . $p->title . '"? Semua data donasi dan laporan dana terkait juga akan terhapus.') }})">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit">Hapus</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="muted">Belum ada program. Klik “Tambah program”.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="pagination">{{ $programs->links('partials.pagination') }}</div>
@endsection
