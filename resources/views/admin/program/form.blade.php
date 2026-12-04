@extends('layouts.admin')
@php($isEdit = $program->exists)
@section('title', $isEdit ? 'Ubah program' : 'Tambah program')

@section('content')
<div style="max-width:860px;margin-inline:auto">
<p><a href="{{ route('admin.program.index') }}">&larr; Kembali ke daftar program</a></p>
<h1>{{ $isEdit ? 'Ubah program' : 'Tambah program' }}</h1>

<form class="panel" method="POST" enctype="multipart/form-data"
      action="{{ $isEdit ? route('admin.program.update', $program) : route('admin.program.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif

    <div class="field">
        <label for="title">Nama program</label>
        <input type="text" id="title" name="title" value="{{ old('title', $program->title) }}" required>
        @error('title')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="category">Kategori</label>
        <select id="category" name="category" required>
            @foreach (config('donasi.categories') as $cat)
                <option value="{{ $cat }}" @selected(old('category', $program->category) === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('category')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="target_amount">Target dana</label>
        <div class="input-prefix"><span>Rp</span>
            <input type="text" inputmode="numeric" id="target_amount" name="target_amount" value="{{ old('target_amount', $program->target_amount) }}" required>
        </div>
        @error('target_amount')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="berjalan" @selected(old('status', $program->status) === 'berjalan')>Berjalan</option>
            <option value="selesai" @selected(old('status', $program->status) === 'selesai')>Selesai (tidak menerima donasi baru)</option>
        </select>
        @error('status')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description" required>{{ old('description', $program->description) }}</textarea>
        @error('description')<div class="error">{{ $message }}</div>@enderror
    </div>

    <div class="field">
        <label for="image">Gambar program (opsional)</label>
        @if ($program->image_path)
            <img src="{{ asset('storage/' . $program->image_path) }}" alt="" style="max-width:220px;border-radius:8px;margin-bottom:.5rem">
        @endif
        <input type="file" id="image" name="image" accept="image/*">
        <div class="hint">JPG, PNG, atau WEBP, maksimal 5 MB.</div>
        @error('image')<div class="error">{{ $message }}</div>@enderror
    </div>

    <button class="btn btn-primary" type="submit">Simpan program</button>
</form>
</div>

<script>
    (function () {
        var input = document.getElementById('image');
        var form = input ? input.closest('form') : null;
        if (!input || !form) return;

        var compressing = false;
        function compressImage(file, maxDim, quality) {
            return new Promise(function (resolve) {
                if (!file || !file.type.startsWith('image/') || file.size <= 1500 * 1024) {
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
            var file = input.files && input.files[0];
            if (!file || file.size <= 1500 * 1024 || file.size > 5120 * 1024) return;

            e.preventDefault();
            compressing = true;
            compressImage(file, 1600, 0.85).then(function (compressed) {
                var dt = new DataTransfer();
                dt.items.add(compressed);
                input.files = dt.files;
                form.submit();
            });
        });
    })();
</script>
@endsection
