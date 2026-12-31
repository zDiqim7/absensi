<!DOCTYPE html>
<html lang="id" data-device-id="{{ $device?->id }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Terminal Absensi</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="terminal">
    <div class="terminal-top">
        <div class="school">Terminal Absensi{{ $device ? ' - ' . $device->name : '' }}</div>
        @if (app()->environment('local'))
            <nav class="terminal-demo-links" aria-label="Demo">
                <a href="{{ route('demo.qr-codes') }}">Demo QR</a>
                <a href="{{ route('demo.logs') }}">Log hari ini</a>
            </nav>
        @endif
        <div class="clock" id="clock">--:--:--</div>
    </div>

    <div class="terminal-body">
        <div class="terminal-ready" id="state-ready">
            <x-icon name="scan"/>
            <div class="instruction">PINDAI KARTU</div>
            <div class="sub-instruction">Gunakan scanner USB atau kamera perangkat</div>
            <div class="camera-controls">
                <button type="button" class="btn btn-primary" id="camera-start">Aktifkan kamera</button>
                <button type="button" class="btn btn-outline hidden" id="camera-stop">Matikan kamera</button>
                <div class="camera-status" id="camera-status" data-state="idle" role="status" aria-live="polite">
                    <span class="camera-status-dot" aria-hidden="true"></span>
                    <span id="camera-status-text">Siap</span>
                </div>
                <p id="camera-message" role="status" aria-live="polite"></p>
            </div>
            <div id="camera-reader" class="camera-reader hidden"></div>
        </div>

        <div class="terminal-reading hidden" id="state-reading">
            <x-icon name="scan"/>
            <div style="margin-top: 12px;">Membaca kartu...</div>
        </div>

        <div class="terminal-result hidden" id="state-result">
            <img id="result-photo-img" class="terminal-photo hidden" alt="Foto siswa">
            <div id="result-photo" class="terminal-photo ph hidden">
                <x-icon name="user"/>
            </div>
            <div class="terminal-info">
                <h1 class="name" id="result-name"></h1>
                <p class="meta" id="result-class"></p>
                <p class="meta detail" id="result-major"></p>
                <p class="time" id="result-time"></p>
                <div class="terminal-status" id="result-status">
                    <span id="result-status-title"></span>
                </div>
                <p class="status-message" id="result-status-message"></p>
            </div>
        </div>
    </div>
</div>

<style>
    .status-message { font-size: 1.25rem; color: #3d434b; margin: 10px 0 0; }
    .terminal-reading svg { width: 120px; height: 120px; color: #5c6570; }
</style>

<script src="{{ asset('js/vendor/html5-qrcode.min.js') }}" onerror="this.onerror=null;this.src='https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';"></script>
<script src="{{ asset('js/terminal.js') }}"></script>
</body>
</html>
