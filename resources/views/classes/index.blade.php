@extends('layouts.app')

@section('title', 'Kelas')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelas</h1>
        <p>Daftar kelas beserta jurusannya.</p>
    </div>
    <div class="page-header-actions">
        <a class="btn btn-primary" href="{{ route('classes.create') }}">
            <x-icon name="plus"/> Tambah Kelas
        </a>
    </div>
</div>

@if ($classes->isEmpty())
    <div class="table-wrap">
        <div class="empty">
            <x-icon name="grid"/>
            <strong>Belum ada kelas</strong>
            @if (\App\Models\Major::count() === 0)
                Buat <a href="{{ route('majors.create') }}">jurusan terlebih dahulu</a>.
            @else
                <a href="{{ route('classes.create') }}">Tambahkan kelas pertama</a>.
            @endif
        </div>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Kelas</th>
                    <th>Jurusan</th>
                    <th class="num">Jumlah Siswa</th>
                    <th class="actions-cell">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($classes as $class)
                    <tr>
                        <td><strong>{{ $class->name }}</strong></td>
                        <td>{{ $class->major->code }} - {{ $class->major->name }}</td>
                        <td class="num">{{ $class->students_count }}</td>
                        <td class="actions-cell">
                            <a class="btn-icon" href="{{ route('classes.edit', $class) }}" title="Edit">
                                <x-icon name="pencil"/>
                            </a>
                            <form method="POST" action="{{ route('classes.destroy', $class) }}" data-confirm="Hapus kelas {{ $class->name }}? Kelas yang masih memiliki siswa tidak dapat dihapus." style="display: inline;">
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
