@extends('layouts.app')

@section('title', 'Siswa')

@section('content')
<div class="page-header">
    <div>
        <h1>Siswa</h1>
        <p>Kelola data siswa dan kartu QR pelajar.</p>
    </div>
    <div class="page-header-actions">
        <a class="btn btn-primary" href="{{ route('students.create') }}">
            <x-icon name="plus"/> Tambah Siswa
        </a>
    </div>
</div>

<form class="toolbar" method="GET" action="{{ route('students.index') }}">
    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama atau NIS..." style="width: 260px;">
    <select name="class_id">
        <option value="">Semua kelas</option>
        @foreach ($classes as $class)
            <option value="{{ $class->id }}" @selected(($filters['class_id'] ?? '') == $class->id)>
                {{ $class->name }}
            </option>
        @endforeach
    </select>
    <button type="submit" class="btn btn-outline"><x-icon name="search"/> Cari</button>
    @if ($filters)
        <a class="btn btn-ghost" href="{{ route('students.index') }}">Reset</a>
    @endif
</form>

@if ($students->isEmpty())
    <div class="table-wrap">
        <div class="empty">
            <x-icon name="users"/>
            <strong>Belum ada siswa yang cocok</strong>
            @if ($filters)
                Ubah kata kunci pencarian, atau <a href="{{ route('students.create') }}">tambah siswa baru</a>.
            @else
                Mulai dengan <a href="{{ route('students.create') }}">menambah siswa pertama</a>.
            @endif
        </div>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th></th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Kartu</th>
                    <th>Status</th>
                    <th class="actions-cell">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $student)
                    <tr>
                        <td>
                            @if ($student->photo_path)
                                <img class="photo" src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($student->photo_path) }}" alt="Foto {{ $student->name }}">
                            @else
                                <span class="photo" style="display: inline-flex; align-items: center; justify-content: center;"><x-icon name="user"/></span>
                            @endif
                        </td>
                        <td>{{ $student->student_number }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->schoolClass?->name }}</td>
                        <td>{{ $student->schoolClass?->major?->name }}</td>
                        <td>
                            @if ($student->activeCard)
                                <span class="badge badge-green"><x-icon name="check"/> Aktif</span>
                            @else
                                <span class="badge badge-gray"><x-icon name="x"/> Belum ada</span>
                            @endif
                        </td>
                        <td>
                            @if ($student->active)
                                <span class="badge badge-gray">Aktif</span>
                            @else
                                <span class="badge badge-red">Nonaktif</span>
                            @endif
                        </td>
                        <td class="actions-cell">
                            <a class="btn-icon" href="{{ route('students.edit', $student) }}" title="Edit">
                                <x-icon name="pencil"/>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @include('partials.pagination', ['paginator' => $students])
@endif
@endsection
