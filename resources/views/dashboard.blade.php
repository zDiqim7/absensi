@extends('layouts.app')

@section('title', 'Ringkasan')

@section('content')
<div class="page-header">
    <div>
        <h1>Ringkasan Hari Ini</h1>
        <p>{{ $today->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="page-header-actions">
        <a class="btn btn-outline" href="{{ route('attendance.index') }}">
            <x-icon name="clipboard"/> Lihat Absensi
        </a>
    </div>
</div>

<div class="stat-grid">
    <div class="stat accent">
        <div class="stat-label">Siswa Aktif</div>
        <div class="stat-value">{{ $activeStudents }}</div>
    </div>
    <div class="stat green">
        <div class="stat-label">Tepat Waktu</div>
        <div class="stat-value">{{ $presentCount }}</div>
    </div>
    <div class="stat red">
        <div class="stat-label">Terlambat</div>
        <div class="stat-value">{{ $lateCount }}</div>
    </div>
    <div class="stat gray">
        <div class="stat-label">Belum Absen</div>
        <div class="stat-value">{{ $absentCount }}</div>
    </div>
</div>

<div class="section-title">
    <h2>Scan Terakhir</h2>
    <a class="btn btn-ghost btn-sm" href="{{ route('attendance.index') }}">Semua absensi</a>
</div>

@if ($recentRecords->isEmpty())
    <div class="table-wrap">
        <div class="empty">
            <x-icon name="scan"/>
            <strong>Belum ada scan hari ini</strong>
            Buka <a href="{{ route('terminal') }}" target="_blank" rel="noopener">terminal scanner</a> dan tunjukkan kartu pelajar untuk memulai.
        </div>
    </div>
@else
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($recentRecords as $record)
                    <tr>
                        <td style="font-variant-numeric: tabular-nums;">{{ $record->scanned_at->format('H:i:s') }}</td>
                        <td>{{ $record->student->student_number }}</td>
                        <td>{{ $record->student->name }}</td>
                        <td>{{ $record->student->schoolClass?->name }}</td>
                        <td>{{ $record->student->schoolClass?->major?->name }}</td>
                        <td>
                            @if ($record->status === \App\Models\AttendanceRecord::STATUS_LATE)
                                <span class="badge badge-red"><x-icon name="clock"/> Terlambat</span>
                            @else
                                <span class="badge badge-green"><x-icon name="check"/> Tepat Waktu</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
