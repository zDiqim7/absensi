@extends('layouts.app')

@section('title', 'Absensi Harian')

@section('content')
<div class="page-header">
    <div>
        <h1>Absensi Harian</h1>
        <p>{{ $date->translatedFormat('l, d F Y') }}</p>
    </div>
    <div class="page-header-actions">
        <a class="btn btn-outline" href="{{ route('attendance.export', array_merge(['date' => $date->toDateString()], $filters)) }}">
            <x-icon name="download"/> Export CSV
        </a>
    </div>
</div>

@if ($session)
    <div class="panel" style="display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;">
        <div>
            <h2 style="margin-bottom: 2px;">Sesi Absensi Masuk</h2>
            <p style="margin: 0; color: var(--muted);">
                Jam absensi {{ $session->opens_at->format('H:i') }} - {{ $session->closes_at->format('H:i') }},
                terlambat setelah {{ $session->late_after_at->format('H:i') }}.
            </p>
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            @if ($session->isOpen())
                <span class="badge badge-green"><x-icon name="check"/> Terbuka</span>
                <form method="POST" action="{{ route('attendance.sessions.close', $session) }}" data-confirm="Tutup sesi absensi hari ini? Scan baru akan ditolak.">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Tutup Sesi</button>
                </form>
            @else
                <span class="badge badge-red"><x-icon name="x"/> Ditutup</span>
                <form method="POST" action="{{ route('attendance.sessions.reopen', $session) }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm"><x-icon name="refresh"/> Buka Kembali</button>
                </form>
            @endif
        </div>
    </div>
@else
    <div class="table-wrap" style="margin-bottom: 20px;">
        <div class="empty" style="padding: 20px;">
            <x-icon name="clock"/>
            <strong>Tidak ada sesi absensi pada tanggal ini</strong>
            Sesi dibuat otomatis saat scan pertama pada hari berjalan.
        </div>
    </div>
@endif

<div class="stat-grid">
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

<form class="toolbar" method="GET" action="{{ route('attendance.index') }}">
    <input type="date" name="date" value="{{ $date->toDateString() }}">
    <select name="class_id">
        <option value="">Semua kelas</option>
        @foreach ($classes as $class)
            <option value="{{ $class->id }}" @selected(($filters['class_id'] ?? '') == $class->id)>
                {{ $class->name }}
            </option>
        @endforeach
    </select>
    <select name="status">
        <option value="">Semua status</option>
        <option value="present" @selected(($filters['status'] ?? '') === 'present')>Tepat Waktu</option>
        <option value="late" @selected(($filters['status'] ?? '') === 'late')>Terlambat</option>
    </select>
    <button type="submit" class="btn btn-outline"><x-icon name="search"/> Terapkan</button>
</form>

@if ($records->isEmpty())
    <div class="table-wrap">
        <div class="empty">
            <x-icon name="clipboard"/>
            <strong>Belum ada absensi pada tanggal ini</strong>
            Buka <a href="{{ route('terminal') }}" target="_blank" rel="noopener">terminal scanner</a> untuk menerima scan.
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
                    <th>Perangkat</th>
                    <th>Status</th>
                    @if (auth()->user()->role === 'admin')
                        <th class="actions-cell">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    <tr>
                        <td style="font-variant-numeric: tabular-nums;">{{ $record->scanned_at->format('H:i:s') }}</td>
                        <td>{{ $record->student->student_number }}</td>
                        <td>{{ $record->student->name }}</td>
                        <td>{{ $record->student->schoolClass?->name }}</td>
                        <td>{{ $record->student->schoolClass?->major?->name }}</td>
                        <td>{{ $record->device?->name ?? '-' }}</td>
                        <td>
                            @if ($record->status === \App\Models\AttendanceRecord::STATUS_LATE)
                                <span class="badge badge-red"><x-icon name="clock"/> Terlambat</span>
                            @else
                                <span class="badge badge-green"><x-icon name="check"/> Tepat Waktu</span>
                            @endif
                        </td>
                        @if (auth()->user()->role === 'admin')
                            <td class="actions-cell">
                                @if ($record->corrections()->exists())
                                    <span class="badge badge-yellow" title="{{ $record->corrections->last()->reason }}">Dikoreksi</span>
                                @endif
                                <button type="button" class="btn btn-outline btn-sm"
                                        data-modal-open="modal-correction"
                                        data-action="{{ route('attendance.records.correct', $record) }}"
                                        data-name="{{ $record->student->name }}"
                                        data-status="{{ $record->status }}">
                                    Koreksi
                                </button>
                            </td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @include('partials.pagination', ['paginator' => $records])
@endif

@if ($absentByClass->isNotEmpty())
    <div class="section-title">
        <h2>Belum Absen ({{ $absentCount }})</h2>
    </div>
    @foreach ($absentByClass as $class)
        <div class="panel">
            <h2 style="font-size: 0.9375rem;">{{ $class->name }} ({{ $class->students->count() }} siswa)</h2>
            <p style="margin: 0; line-height: 1.9;">
                @foreach ($class->students as $student)
                    <span style="display: inline-block; margin: 0 12px 4px 0;">{{ $student->name }}</span>
                @endforeach
            </p>
        </div>
    @endforeach
@endif

@if (auth()->user()->role === 'admin')
    <div class="modal-backdrop" id="modal-correction" aria-hidden="true">
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="correction-title">
            <h2 id="correction-title">Koreksi Absensi</h2>
            <p class="modal-sub">Siswa: <strong data-fill="name"></strong></p>

            <form method="POST" action="#" data-fill="action">
                @csrf
                <div class="field">
                    <label for="correction-status">Status Baru</label>
                    <select id="correction-status" name="status" data-fill="status">
                        <option value="present">Tepat Waktu</option>
                        <option value="late">Terlambat</option>
                    </select>
                </div>
                <div class="field">
                    <label for="correction-reason">Alasan Koreksi (wajib)</label>
                    <textarea id="correction-reason" name="reason" rows="3" required placeholder="cth: siswa mengikuti lomba mewakili sekolah"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="btn btn-outline" data-modal-close>Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Koreksi</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection
