@extends('layouts.admin')
@php($isEdit = $program->exists)
@section('title', $isEdit ? 'Ubah program' : 'Tambah program')

@section('content')
<p><a href="{{ route('admin.program.index') }}">&larr; Kembali ke daftar program</a></p>
<h1>{{ $isEdit ? 'Ubah program' : 'Tambah program' }}</h1>

<form class="panel" method="POST" enctype="multipart/form-data" style="max-width:720px"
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
        <div class="hint">JPG, PNG, atau WEBP, maksimal 3 MB.</div>
        @error('image')<div class="error">{{ $message }}</div>@enderror
    </div>

    <button class="btn btn-primary" type="submit">Simpan program</button>
</form>
@endsection
