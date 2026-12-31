@extends('layouts.app')

@section('title', $student->exists ? 'Edit Siswa' : 'Tambah Siswa')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $student->exists ? 'Edit Siswa' : 'Tambah Siswa' }}</h1>
        <p>{{ $student->exists ? $student->name : 'Isi data siswa baru.' }}</p>
    </div>
    <div class="page-header-actions">
        <a class="btn btn-outline" href="{{ route('students.index') }}">Kembali</a>
    </div>
</div>

<form method="POST" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}" enctype="multipart/form-data" style="max-width: 560px;">
    @csrf
    @if ($student->exists)
        @method('PUT')
    @endif

    <div class="field">
        <label for="student_number">NIS</label>
        <input id="student_number" type="text" name="student_number" value="{{ old('student_number', $student->student_number) }}" required>
        @error('student_number') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="name">Nama Lengkap</label>
        <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}" required>
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="class_id">Kelas</label>
        <select id="class_id" name="class_id" required>
            <option value="">Pilih kelas...</option>
            @foreach ($classes as $class)
                <option value="{{ $class->id }}" @selected(old('class_id', $student->class_id) == $class->id)>
                    {{ $class->name }} - {{ $class->major->name }}
                </option>
            @endforeach
        </select>
        @error('class_id') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="photo">Foto Siswa</label>
        <input id="photo" type="file" name="photo" accept="image/*">
        <img id="photo-preview" class="photo-preview hidden" alt="Preview foto siswa">
        @if ($student->photo_path)
            <div class="hint">
                Foto saat ini:
                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo_path) }}" alt="Foto {{ $student->name }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 6px; vertical-align: middle;">
                Unggah foto baru untuk mengganti.
            </div>
        @else
            <div class="hint">Opsional, digunakan untuk verifikasi di terminal scanner. Maks 2MB.</div>
        @endif
        @error('photo') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="checkbox-field">
        <input type="hidden" name="active" value="0">
        <input type="checkbox" id="active" name="active" value="1" @checked(old('active', $student->exists ? $student->active : true))>
        <label for="active" style="margin: 0;">Siswa aktif</label>
    </div>

    <div style="margin-top: 20px; display: flex; gap: 8px;">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a class="btn btn-outline" href="{{ route('students.index') }}">Batal</a>
    </div>
</form>

@if ($student->exists)
    <div class="section-title"><h2>Kartu QR</h2></div>
    <div class="panel">
        @if ($card = $student->activeCard)
            <p style="margin: 0 0 4px;">
                Kartu aktif: <code>{{ $card->card_identifier }}</code>
                (terdaftar {{ $card->registered_at?->format('d M Y') }})
            </p>
            <div style="display: flex; gap: 8px; margin-top: 12px;">
                <a class="btn btn-outline btn-sm" href="{{ route('cards.print', $student) }}" target="_blank" rel="noopener">
                    <x-icon name="printer"/> Cetak Kartu
                </a>
                <form method="POST" action="{{ route('cards.store', $student) }}" data-confirm="Terbitkan kartu baru? Kartu lama akan dinonaktifkan.">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">
                        <x-icon name="refresh"/> Ganti Kartu (Hilang/Rusak)
                    </button>
                </form>
                <form method="POST" action="{{ route('cards.disable', $card) }}" data-confirm="Nonaktifkan kartu ini? Siswa tidak bisa scan sampai kartu baru diterbitkan.">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">
                        <x-icon name="ban"/> Nonaktifkan
                    </button>
                </form>
            </div>
        @else
            <p style="margin: 0 0 12px;">Siswa ini belum punya kartu aktif. Terbitkan kartu agar bisa melakukan scan.</p>
            <form method="POST" action="{{ route('cards.store', $student) }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">
                    <x-icon name="card"/> Terbitkan Kartu
                </button>
            </form>
        @endif
    </div>

    @if ($student->cards->where('active', false)->isNotEmpty())
        <div class="section-title"><h2>Riwayat Kartu</h2></div>
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Identifier</th>
                        <th>Terdaftar</th>
                        <th>Dinonaktifkan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($student->cards->where('active', false) as $oldCard)
                        <tr>
                            <td><code>{{ $oldCard->card_identifier }}</code></td>
                            <td>{{ $oldCard->registered_at?->format('d M Y H:i') }}</td>
                            <td>{{ $oldCard->disabled_at?->format('d M Y H:i') }}</td>
                            <td><span class="badge badge-gray">Nonaktif</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="section-title"><h2>Hapus Siswa</h2></div>
    <p style="color: var(--muted);">Siswa dengan riwayat absensi tidak dapat dihapus; nonaktifkan saja.</p>
    <form method="POST" action="{{ route('students.destroy', $student) }}" data-confirm="Hapus siswa {{ $student->name }} beserta kartunya? Siswa dengan riwayat absensi tidak dapat dihapus.">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <x-icon name="trash"/> Hapus Siswa
        </button>
    </form>
@endif
@endsection
