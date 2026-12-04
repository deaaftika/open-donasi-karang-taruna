@extends('layouts.admin')
@section('title', 'Penyaluran dana – ' . $program->title)

@section('content')
<p><a href="{{ route('admin.program.index') }}">&larr; Kembali ke daftar program</a></p>
<h1>Penyaluran dana</h1>
<p class="muted">{{ $program->title }}</p>

<div class="stats">
    <div class="stat"><p>Dana terkumpul (terverifikasi)</p><strong>Rp {{ number_format($collected, 0, ',', '.') }}</strong></div>
    <div class="stat"><p>Sudah disalurkan</p><strong>Rp {{ number_format($spent, 0, ',', '.') }}</strong></div>
    <div class="stat"><p>Saldo tersedia</p><strong>Rp {{ number_format($balance, 0, ',', '.') }}</strong></div>
</div>

<form class="panel" method="POST" enctype="multipart/form-data" style="max-width:860px;margin-inline:auto" action="{{ route('admin.laporan.store', $program) }}">
    @csrf
    <h2>Catat penyaluran</h2>
    <p class="muted">Jumlah tidak boleh melebihi saldo tersedia. Catatan yang sudah disimpan tidak bisa dihapus, hanya dibatalkan dengan alasan.</p>

    <div class="field">
        <label for="title">Keperluan</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: Pembelian 50 paket sembako" required>
        @error('title')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="recipient">Penerima</label>
        <input type="text" id="recipient" name="recipient" value="{{ old('recipient') }}" placeholder="Nama lembaga atau inisial, contoh: Panti Asuhan X / Bpk. A.R." required>
        <div class="hint">Nama penerima tampil di halaman publik. Pakai nama lembaga atau inisial untuk menjaga privasi penerima.</div>
        @error('recipient')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="method">Metode penyaluran</label>
        <select id="method" name="method" required>
            <option value="transfer" @selected(old('method', 'transfer') === 'transfer')>Transfer (diutamakan)</option>
            <option value="tunai" @selected(old('method') === 'tunai')>Tunai</option>
        </select>
        @if (config('donasi.cash_limit', 0) > 0)
            <div class="hint">Penyaluran tunai maksimal Rp {{ number_format(config('donasi.cash_limit'), 0, ',', '.') }}.</div>
        @endif
        @error('method')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="amount">Jumlah</label>
        <div class="input-prefix"><span>Rp</span><input type="text" inputmode="numeric" id="amount" name="amount" value="{{ old('amount') }}" required></div>
        <div class="hint">Saldo tersedia: Rp {{ number_format($balance, 0, ',', '.') }}</div>
        @error('amount')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="spent_at">Tanggal penyaluran</label>
        <input type="date" id="spent_at" name="spent_at" value="{{ old('spent_at', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required>
        @error('spent_at')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="description">Keterangan (opsional)</label>
        <input type="text" id="description" name="description" value="{{ old('description') }}">
        @error('description')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="proof">Bukti (wajib)</label>
        <input type="file" id="proof" name="proof" accept="image/png,image/jpeg" required>
        <div class="hint">Transfer: bukti transfer. Tunai: tanda terima yang ditandatangani penerima atau foto penyerahan. JPG atau PNG, maksimal 5 MB. Hanya admin yang dapat melihatnya.</div>
        @error('proof')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="photo">Foto dokumentasi untuk publik (opsional)</label>
        <input type="file" id="photo" name="photo" accept="image/*">
        <div class="hint">Foto kegiatan atau barang. Foto ini tampil di halaman publik, jadi jangan unggah bukti transfer yang memuat nomor rekening.</div>
        @error('photo')<div class="error">{{ $message }}</div>@enderror
    </div>

    <button class="btn btn-primary" type="submit">Simpan penyaluran</button>
</form>

<div class="panel">
    <h2>Riwayat penyaluran</h2>
    @if ($program->fundReports->isEmpty())
        <p class="muted" style="margin:0">Belum ada penyaluran. Yang berstatus tercatat tampil di halaman publik program.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                <tr><th>Tanggal</th><th>Keperluan</th><th>Penerima</th><th>Metode</th><th class="num">Jumlah</th><th>Dicatat oleh</th><th>Bukti</th><th>Status</th></tr>
                </thead>
                <tbody>
                @foreach ($program->fundReports as $r)
                    <tr>
                        <td>{{ $r->spent_at->format('d/m/Y') }}</td>
                        <td>{{ $r->title }}@if ($r->description)<br><small class="muted">{{ $r->description }}</small>@endif</td>
                        <td>{{ $r->recipient ?? '-' }}</td>
                        <td>{{ $r->method_label }}</td>
                        <td class="num">@if ($r->is_cancelled)<s>@endif Rp {{ number_format($r->amount, 0, ',', '.') }}@if ($r->is_cancelled)</s>@endif</td>
                        <td>{{ $r->recorder->name ?? '-' }}</td>
                        <td>
                            @if ($r->proof_path)
                                <a href="{{ route('admin.laporan.proof', [$program, $r]) }}" target="_blank" rel="noopener">Lihat</a>
                            @else
                                <span class="muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($r->is_cancelled)
                                <span class="badge badge-ditolak">Dibatalkan</span>
                                <br><small class="muted">{{ $r->cancel_reason }}</small>
                            @else
                                <span class="badge badge-terverifikasi">Tercatat</span>
                                <details style="margin-top:.4rem">
                                    <summary style="cursor:pointer;color:var(--bad);font-weight:600">Batalkan</summary>
                                    <form method="POST" action="{{ route('admin.laporan.cancel', [$program, $r]) }}" onsubmit="return confirm('Batalkan penyaluran ini? Saldo akan dikembalikan.')" style="margin-top:.4rem">
                                        @csrf
                                        <input type="text" name="cancel_reason" placeholder="Alasan pembatalan" required maxlength="255">
                                        <button class="btn btn-danger btn-sm" type="submit" style="margin-top:.4rem">Batalkan penyaluran</button>
                                    </form>
                                </details>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<script>
    (function () {
        var amount = document.getElementById('amount');
        amount.addEventListener('input', function () {
            var digits = amount.value.replace(/\D/g, '');
            amount.value = digits ? Number(digits).toLocaleString('id-ID') : '';
        });
        if (amount.value) { amount.dispatchEvent(new Event('input')); }

        // Kompres gambar besar otomatis di browser agar tidak melebihi batas upload server (8 MB).
        var form = amount.closest('form');
        var compressing = false;
        function compressImage(file, maxDim, quality) {
            return new Promise(function (resolve) {
                if (!file || !file.type.startsWith('image/') || file.size <= 1200 * 1024) {
                    return resolve(file);
                }
                var img = new Image();
                var url = URL.createObjectURL(file);
                img.onload = function () {
                    URL.revokeObjectURL(url);
                    var w = img.width, h = img.height;
                    if (w > maxDim || h > maxDim) {
                        var ratio = Math.min(maxDim / w, maxDim / h);
                        w = Math.round(w * ratio);
                        h = Math.round(h * ratio);
                    }
                    var canvas = document.createElement('canvas');
                    canvas.width = w;
                    canvas.height = h;
                    canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                    canvas.toBlob(function (blob) {
                        if (!blob || blob.size >= file.size) return resolve(file);
                        var name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                        resolve(new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() }));
                    }, 'image/jpeg', quality);
                };
                img.onerror = function () { URL.revokeObjectURL(url); resolve(file); };
                img.src = url;
            });
        }

        form.addEventListener('submit', function (e) {
            if (compressing) return;
            var inputs = ['proof', 'photo'].map(function (id) { return document.getElementById(id); });
            var needsCompress = inputs.some(function (inp) {
                return inp && inp.files && inp.files[0] && inp.files[0].size > 1200 * 1024;
            });
            if (!needsCompress) return;

            e.preventDefault();
            compressing = true;
            Promise.all(inputs.map(function (inp) {
                if (!inp || !inp.files || !inp.files[0]) return Promise.resolve();
                return compressImage(inp.files[0], 1600, 0.82).then(function (compressed) {
                    var dt = new DataTransfer();
                    dt.items.add(compressed);
                    inp.files = dt.files;
                });
            })).then(function () {
                form.submit();
            });
        });
    })();
</script>
@endsection