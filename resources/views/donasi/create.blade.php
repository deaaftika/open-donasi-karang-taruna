@extends('layouts.app')
@section('title', 'Donasi untuk ' . $program->title)

@section('content')
<div class="container detail">
    <form class="panel" method="POST" action="{{ route('donasi.store', $program) }}" enctype="multipart/form-data" novalidate>
        @csrf
        <h1 style="font-size:1.6rem">Form donasi</h1>

        @if ($errors->any())
            <div class="alert alert-error">Ada isian yang perlu diperbaiki. Periksa kolom yang bertanda merah.</div>
        @endif

        <div class="field">
            <label for="donor_name">Nama lengkap</label>
            <input type="text" id="donor_name" name="donor_name" value="{{ old('donor_name') }}" required autocomplete="name">
            @error('donor_name')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="contact">Email atau nomor WhatsApp</label>
            <input type="text" id="contact" name="contact" value="{{ old('contact') }}" required autocomplete="email">
            <div class="hint">Kami hanya memakainya untuk memberi tahu hasil verifikasi. Email akan menerima pemberitahuan otomatis.</div>
            @error('contact')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="amount">Nominal donasi</label>
            <div class="input-prefix"><span>Rp</span>
                <input type="text" inputmode="numeric" id="amount" name="amount" value="{{ old('amount') }}" required placeholder="0">
            </div>
            <div class="hint">Isi bebas, minimal Rp {{ number_format(config('donasi.min_amount'), 0, ',', '.') }}.</div>
            @error('amount')<div class="error">{{ $message }}</div>@enderror
        </div>

        <fieldset class="field" style="border:0;padding:0;margin:0 0 1.1rem">
            <legend style="font-weight:700;font-size:.93rem;margin-bottom:.3rem">Metode pembayaran</legend>
            <div class="methods">
                @foreach (config('donasi.methods') as $key => $m)
                    <label class="method">
                        <input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method', 'transfer') === $key)>
                        {{ $m['label'] }}
                    </label>
                @endforeach
            </div>
            @error('payment_method')<div class="error">{{ $message }}</div>@enderror

            @foreach (config('donasi.methods') as $key => $m)
                <div class="pay-detail" data-method="{{ $key }}">
                    @if (isset($m['detail']))
                        <p style="margin-bottom:.5rem">Transfer ke salah satu rekening berikut, lalu unggah buktinya di bawah.</p>
                        @foreach ($m['detail'] as $acc)
                            <div class="acc">
                                {{ $acc['bank'] }} a.n. {{ $acc['holder'] }}<br>
                                <span class="num">{{ $acc['number'] }}</span>
                            </div>
                        @endforeach
                    @endif
                    @if (isset($m['image']))
                        <div class="qris-wrap">
                            <p style="margin-bottom:.75rem">Pindai kode QRIS ini, lalu unggah bukti pembayarannya di bawah.</p>
                            @if (file_exists(public_path($m['image'])))
                                <div class="qris-box">
                                    <div class="qris-logo" aria-hidden="true">QRIS</div>
                                    <img class="qris-img" src="{{ asset($m['image']) }}" alt="Kode QRIS Karang Taruna Kecamatan Bengkalis">
                                </div>
                            @else
                                <div class="alert alert-warn" style="margin:0">Gambar QRIS belum dipasang. Letakkan di public/{{ $m['image'] }}.</div>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </fieldset>

        <div class="field">
            <label for="proof">Bukti pembayaran</label>
            <input type="file" id="proof" name="proof" accept="image/png,image/jpeg" required>
            <div class="hint">Foto atau tangkapan layar, format JPG atau PNG, maksimal 5 MB. Hanya admin yang dapat melihatnya.</div>
            @error('proof')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="message">Doa atau pesan (opsional)</label>
            <input type="text" id="message" name="message" maxlength="200" value="{{ old('message') }}">
            @error('message')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label class="check">
                <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous'))>
                <span>Sembunyikan nama saya (tampil sebagai “Anonim”)</span>
            </label>
        </div>

        <button class="btn btn-accent btn-block" type="submit">Kirim donasi</button>
    </form>

    <aside class="side-sticky">
        <div class="panel">
            <span class="tag">{{ $program->category }}</span>
            <h3 style="margin-top:.5rem">{{ $program->title }}</h3>
            <div class="progress"><span style="width: {{ $program->progress }}%"></span></div>
            <div class="money-row" style="margin-top:.5rem">
                <span>Terkumpul <strong>Rp {{ number_format($program->collected, 0, ',', '.') }}</strong></span>
                <span>{{ $program->progress }}%</span>
            </div>
            <p style="margin:1rem 0 0"><a href="{{ route('program.show', $program) }}">Baca detail program</a></p>
        </div>
    </aside>
</div>

<script>
    (function () {
        var radios = document.querySelectorAll('input[name="payment_method"]');
        var panels = document.querySelectorAll('.pay-detail');
        function sync() {
            var chosen = document.querySelector('input[name="payment_method"]:checked');
            panels.forEach(function (p) { p.classList.toggle('show', chosen && p.dataset.method === chosen.value); });
        }
        radios.forEach(function (r) { r.addEventListener('change', sync); });
        sync();

        // Rapikan nominal: 50000 -> 50.000
        var amount = document.getElementById('amount');
        amount.addEventListener('input', function () {
            var digits = amount.value.replace(/\D/g, '');
            amount.value = digits ? Number(digits).toLocaleString('id-ID') : '';
        });
        if (amount.value) { amount.dispatchEvent(new Event('input')); }

        // Kompres bukti pembayaran besar otomatis di browser agar tidak gagal upload.
        var proofInput = document.getElementById('proof');
        var form = amount.closest('form');
        var compressing = false;
        if (proofInput && form) {
            form.addEventListener('submit', function (e) {
                if (compressing) return;
                var file = proofInput.files && proofInput.files[0];
                if (!file || !file.type.startsWith('image/') || file.size <= 1200 * 1024) return;

                e.preventDefault();
                compressing = true;
                var img = new Image();
                var url = URL.createObjectURL(file);
                img.onload = function () {
                    URL.revokeObjectURL(url);
                    var w = img.width, h = img.height, maxDim = 1600;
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
                        if (blob && blob.size < file.size) {
                            var name = file.name.replace(/\.[^.]+$/, '') + '.jpg';
                            var dt = new DataTransfer();
                            dt.items.add(new File([blob], name, { type: 'image/jpeg', lastModified: Date.now() }));
                            proofInput.files = dt.files;
                        }
                        form.submit();
                    }, 'image/jpeg', 0.82);
                };
                img.onerror = function () { URL.revokeObjectURL(url); form.submit(); };
                img.src = url;
            });
        }
    })();
</script>
@endsection
