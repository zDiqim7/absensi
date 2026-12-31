@extends('layouts.app')

@section('title', 'Jurusan')

@section('content')
<div class="page-header">
    <div>
        <h1>Jurusan</h1>
        <p>Daftar jurusan yang tersedia di sekolah.</p>
    </div>
    <div class="page-header-actions">
        <a class="btn btn-primary" href="{{ route('majors.create') }}">
            <x-icon name="plus"/> Tambah Jurusan
        </a>
    </div>
</div>

@if ($majors->isEmpty())
    <div class="table-wrap">
        <div class="empty">
            <x-icon name="layers"/>
            <strong>Belum ada jurusan</strong>
            <a href="{{ route('majors.create') }}">Tambahkan jurusan pertama</a> sebelum membuat kelas.
        </div>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Jurusan</th>
                    <th class="num">Jumlah Kelas</th>
                    <th class="actions-cell">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($majors as $major)
                    <tr>
                        <td><strong>{{ $major->code }}</strong></td>
                        <td>{{ $major->name }}</td>
                        <td class="num">{{ $major->classes_count }}</td>
                        <td class="actions-cell">
                            <a class="btn-icon" href="{{ route('majors.edit', $major) }}" title="Edit">
                                <x-icon name="pencil"/>
                            </a>
                            <form method="POST" action="{{ route('majors.destroy', $major) }}" data-confirm="Hapus jurusan {{ $major->code }}? Jurusan yang masih memiliki kelas tidak dapat dihapus." style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon danger" title="Hapus">
                                    <x-icon name="trash"/>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
