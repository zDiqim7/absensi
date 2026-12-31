@extends('layouts.guest')

@section('title', 'Cetak Kartu')

@section('content')
<div class="login-page" style="align-items: flex-start; padding-top: 40px;">
    <div>
        <div class="no-print" style="display: flex; gap: 8px;">
            <button type="button" class="btn btn-primary" onclick="window.print()">
                <x-icon name="printer"/> Cetak
            </button>
            <a class="btn btn-outline" href="{{ route('students.edit', $student) }}">Kembali</a>
        </div>

        <div class="card-print">
            <div class="card-sheet">
                <div class="school">Absensi Sekolah</div>
                <div class="card-title">Kartu Pelajar QR</div>
                <div class="qr">
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(220)->generate($card->card_identifier) !!}
                </div>
                <div class="student-name">{{ $student->name }}</div>
                <div class="student-meta">{{ $student->student_number }} - {{ $student->schoolClass?->name }}</div>
                <div class="student-meta card-identifier">{{ $card->card_identifier }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
