<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Demo QR Kartu</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/demo-qr.css') }}">
</head>
<body>
<header class="demo-header">
    <div>
        <h1>Demo QR Kartu</h1>
        <p>QR kartu aktif dan nonaktif untuk pengujian terminal.</p>
    </div>
    <nav>
        <a href="{{ route('terminal') }}">Kembali ke terminal</a>
        <a href="{{ route('demo.logs') }}">Log hari ini</a>
    </nav>
</header>

<main class="demo-main">
    <section class="demo-controls">
        <label for="qr-search">Cari nama atau card_identifier</label>
        <input id="qr-search" type="search" autocomplete="off" placeholder="Nama atau ABS-...">
        <button type="button" class="btn btn-outline" onclick="window.print()">Print</button>
    </section>

    <section class="quick-test">
        <h2>Quick Test QR</h2>
        <p>Payload bebas untuk menguji kartu tidak terdaftar atau invalid.</p>
        <form action="{{ route('demo.qr-codes.custom') }}" method="get" novalidate>
            <label for="quick-value">Payload QR</label>
            <input id="quick-value" name="value" type="text" maxlength="100" required placeholder="TEST-INVALID-01" aria-describedby="quick-error">
            <button type="submit" class="btn btn-primary">Buat QR</button>
        </form>
        <p id="quick-error" class="quick-error" role="alert" hidden></p>
    </section>

    <section class="qr-grid" id="qr-grid">
        @forelse ($items as $item)
            @php($card = $item['card'])
            <article class="qr-item" data-search="{{ strtolower($card->student?->name . ' ' . $card->card_identifier) }}">
                <div class="qr-box">
                    {!! $item['svg'] !!}
                </div>
                <div class="qr-details">
                    <h2>{{ $card->student?->name ?? 'Siswa tidak ditemukan' }}</h2>
                    <p>{{ $card->student?->student_number ?? '-' }}{{ $card->student?->schoolClass ? ' - '.$card->student->schoolClass->name : '' }}</p>
                    <code>{{ $card->card_identifier }}</code>
                    <div class="badges">
                        <span class="{{ $card->active ? 'badge-active' : 'badge-inactive' }}">{{ $card->active ? 'Kartu aktif' : 'Kartu nonaktif' }}</span>
                        @if ($card->student)
                            <span class="{{ $card->student->active ? 'badge-active' : 'badge-inactive' }}">{{ $card->student->active ? 'Siswa aktif' : 'Siswa nonaktif' }}</span>
                        @endif
                    </div>
                    <div class="qr-actions">
                        <button type="button" class="btn btn-outline" data-focus="{{ $card->id }}">Perbesar</button>
                        <button type="button" class="btn btn-outline" data-copy="{{ $card->card_identifier }}">Copy identifier</button>
                    </div>
                </div>
                <template id="qr-svg-{{ $card->id }}">{!! $item['svg'] !!}</template>
            </article>
        @empty
            <p>Tidak ada kartu.</p>
        @endforelse
    </section>
    <p id="qr-no-results" class="qr-no-results" role="status" hidden>Tidak ada QR yang cocok dengan pencarian.</p>
</main>

<dialog id="qr-modal" class="qr-modal">
    <button type="button" class="modal-close" data-close-modal aria-label="Tutup">Tutup</button>
    <div class="modal-qr" id="modal-qr"></div>
</dialog>
<div id="copy-status" role="status" aria-live="polite"></div>
<script src="{{ asset('js/demo-qr.js') }}"></script>
</body>
</html>
