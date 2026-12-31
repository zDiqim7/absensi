<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quick Test QR</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-qr.css') }}">
</head>
<body>
<header class="demo-header">
    <div><h1>Quick Test QR</h1><p>Payload bebas untuk pengujian terminal.</p></div>
    <nav>
        <a href="{{ route('demo.qr-codes') }}">Kembali ke daftar QR</a>
        <a href="{{ route('terminal') }}">Terminal</a>
    </nav>
</header>
<main class="demo-main custom-page">
    <section class="custom-qr">
        <div class="qr-box custom-box">{!! $svg !!}</div>
        <p class="payload-label">Payload persis:</p>
        <code class="payload">{{ $value }}</code>
        <button type="button" class="btn btn-outline" data-focus-custom>Perbesar</button>
        <button type="button" class="btn btn-outline" data-copy-custom="{{ $value }}">Copy payload</button>
        <button type="button" class="btn btn-outline custom-print" data-print-custom onclick="window.print()">Print</button>
    </section>
</main>
<dialog id="qr-modal" class="qr-modal">
    <button type="button" class="modal-close" data-close-modal aria-label="Tutup">Tutup</button>
    <div class="modal-qr" id="modal-qr">{!! $svg !!}</div>
</dialog>
<div id="copy-status" role="status" aria-live="polite"></div>
<script src="{{ asset('js/demo-qr.js') }}"></script>
</body>
</html>
