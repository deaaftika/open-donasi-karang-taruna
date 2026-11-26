<article class="card">
    <a href="{{ route('program.show', $program) }}" aria-hidden="true" tabindex="-1">
        @if ($program->image_path)
            <img class="thumb" src="{{ asset('storage/' . $program->image_path) }}" alt="">
        @else
            <div class="thumb">{{ mb_substr($program->category, 0, 1) }}</div>
        @endif
    </a>
    <div class="card-body">
        <div>
            <span class="tag">{{ $program->category }}</span>
            @if (! $program->is_running)
                <span class="badge badge-selesai">Selesai</span>
            @endif
        </div>
        <h3><a href="{{ route('program.show', $program) }}">{{ $program->title }}</a></h3>
        <div class="progress" role="progressbar" aria-valuenow="{{ $program->progress }}" aria-valuemin="0" aria-valuemax="100">
            <span style="width: {{ $program->progress }}%"></span>
        </div>
        <div class="money-row">
            <span>Terkumpul <strong>Rp {{ number_format($program->collected, 0, ',', '.') }}</strong></span>
            <span>{{ $program->progress }}%</span>
        </div>
        <div class="money-row"><span>Target Rp {{ number_format($program->target_amount, 0, ',', '.') }}</span></div>
        @if ($program->is_running)
            <a class="btn btn-accent btn-block" href="{{ route('donasi.create', $program) }}" style="margin-top:auto">Donasi sekarang</a>
        @else
            <a class="btn btn-outline btn-block" href="{{ route('program.show', $program) }}" style="margin-top:auto">Lihat laporan</a>
        @endif
    </div>
</article>
