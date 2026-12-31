<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log Demo Absensi</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-qr.css') }}">
</head>
<body>
<header class="demo-header">
    <div><h1>Log Absensi Hari Ini</h1><p>{{ $today }} WIB (Asia/Jakarta)</p></div>
    <nav>
        <a href="{{ route('terminal') }}">Terminal</a>
        <a href="{{ route('demo.qr-codes') }}">Demo QR</a>
    </nav>
</header>
<main class="demo-main">
    @if ($records->isEmpty())
        <div class="log-empty">
            <strong>Belum ada attendance_records untuk hari ini.</strong>
            <p>Buka <a href="{{ route('terminal') }}">terminal</a> atau <a href="{{ route('demo.qr-codes') }}">demo QR</a> untuk melakukan scan.</p>
        </div>
    @else
        <div class="log-table-wrap">
            <table class="log-table">
                <thead><tr><th>Waktu scan</th><th>Nama siswa</th><th>Card identifier</th><th>Status</th><th>Device</th></tr></thead>
                <tbody>
                @foreach ($records as $record)
                    <tr>
                        <td>{{ $record->scanned_at->timezone('Asia/Jakarta')->format('H:i:s') }}</td>
                        <td>{{ $record->student?->name ?? '-' }}</td>
                        <td><code>{{ $record->card?->card_identifier ?? 'card_id: '.$record->card_id }}</code></td>
                        <td>
                            @if ($record->status === \App\Models\AttendanceRecord::STATUS_LATE)
                                <span class="badge badge-red">Terlambat</span>
                            @else
                                <span class="badge badge-green">Tepat Waktu</span>
                            @endif
                        </td>
                        <td>{{ $record->device?->name ?? '-' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        @include('partials.pagination', ['paginator' => $records])
    @endif
</main>
</body>
</html>
