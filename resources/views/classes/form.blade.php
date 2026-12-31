@extends('layouts.app')

@section('title', $class->exists ? 'Edit Kelas' : 'Tambah Kelas')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $class->exists ? 'Edit Kelas' : 'Tambah Kelas' }}</h1>
    </div>
    <div class="page-header-actions">
        <a class="btn btn-outline" href="{{ route('classes.index') }}">Kembali</a>
    </div>
</div>

@if ($majors->isEmpty())
    <div class="table-wrap">
        <div class="empty">
            <x-icon name="layers"/>
            <strong>Belum ada jurusan</strong>
            Kelas harus terhubung ke jurusan. <a href="{{ route('majors.create') }}">Buat jurusan dulu</a>.
        </div>
    </div>
@else
    <form method="POST" action="{{ $class->exists ? route('classes.update', $class) : route('classes.store') }}" style="max-width: 480px;">
        @csrf
        @if ($class->exists)
            @method('PUT')
        @endif

        <div class="field">
            <label for="name">Nama Kelas</label>
            <input id="name" type="text" name="name" value="{{ old('name', $class->name) }}" required placeholder="cth: X TKJ 1">
            <div class="hint">Max 50 karakter, unik. Contoh: X TKJ 1.</div>
            @error('name') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="major_id">Jurusan</label>
            <select id="major_id" name="major_id" required>
                <option value="">Pilih jurusan...</option>
                @foreach ($majors as $major)
                    <option value="{{ $major->id }}" @selected(old('major_id', $class->major_id) == $major->id)>
                        {{ $major->code }} - {{ $major->name }}
                    </option>
                @endforeach
            </select>
            @error('major_id') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a class="btn btn-outline" href="{{ route('classes.index') }}">Batal</a>
        </div>
    </form>
@endif
@endsection
