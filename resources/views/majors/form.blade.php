@extends('layouts.app')

@section('title', $major->exists ? 'Edit Jurusan' : 'Tambah Jurusan')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $major->exists ? 'Edit Jurusan' : 'Tambah Jurusan' }}</h1>
    </div>
    <div class="page-header-actions">
        <a class="btn btn-outline" href="{{ route('majors.index') }}">Kembali</a>
    </div>
</div>

<form method="POST" action="{{ $major->exists ? route('majors.update', $major) : route('majors.store') }}" style="max-width: 480px;">
    @csrf
    @if ($major->exists)
        @method('PUT')
    @endif

    <div class="field">
        <label for="code">Kode</label>
        <input id="code" type="text" name="code" value="{{ old('code', $major->code) }}" required placeholder="cth: TKJ">
        <div class="hint">Max 20 karakter, unik. Contoh: TKJ, RPL, AKL.</div>
        @error('code') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="name">Nama Jurusan</label>
        <input id="name" type="text" name="name" value="{{ old('name', $major->name) }}" required placeholder="cth: Teknik Komputer dan Jaringan">
        <div class="hint">Max 100 karakter.</div>
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div style="display: flex; gap: 8px;">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a class="btn btn-outline" href="{{ route('majors.index') }}">Batal</a>
    </div>
</form>
@endsection
