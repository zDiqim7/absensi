<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Absensi') - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="shell">
    <aside class="sidebar">
        <div class="sidebar-brand">
            <strong>Absensi Sekolah</strong>
            <span>Sistem absensi kartu QR</span>
        </div>
        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>
                <x-icon name="home"/> Ringkasan
            </a>
            <a href="{{ route('attendance.index') }}" @class(['active' => request()->routeIs('attendance.*') && ! request()->routeIs('attendance.scan')])>
                <x-icon name="clipboard"/> Absensi Harian
            </a>
            <a href="{{ route('students.index') }}" @class(['active' => request()->routeIs('students.*', 'cards.*')])>
                <x-icon name="users"/> Siswa
            </a>
            <a href="{{ route('classes.index') }}" @class(['active' => request()->routeIs('classes.*')])>
                <x-icon name="grid"/> Kelas
            </a>
            <a href="{{ route('majors.index') }}" @class(['active' => request()->routeIs('majors.*')])>
                <x-icon name="layers"/> Jurusan
            </a>
            <a href="{{ route('terminal') }}" target="_blank" rel="noopener">
                <x-icon name="scan"/> Terminal Scan
            </a>
        </nav>
        <div class="sidebar-footer">
            <span class="user">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-ghost btn-sm">
                    <x-icon name="logout"/> Keluar
                </button>
            </form>
        </div>
    </aside>
    <main class="main">
        <nav class="mobile-nav" aria-label="Navigasi utama">
            <a href="{{ route('dashboard') }}" @class(['active' => request()->routeIs('dashboard')])>
                <x-icon name="home"/> Ringkasan
            </a>
            <a href="{{ route('attendance.index') }}" @class(['active' => request()->routeIs('attendance.*') && ! request()->routeIs('attendance.scan')])>
                <x-icon name="clipboard"/> Absensi
            </a>
            <a href="{{ route('students.index') }}" @class(['active' => request()->routeIs('students.*', 'cards.*')])>
                <x-icon name="users"/> Siswa
            </a>
            <a href="{{ route('classes.index') }}" @class(['active' => request()->routeIs('classes.*')])>
                <x-icon name="grid"/> Kelas
            </a>
            <a href="{{ route('majors.index') }}" @class(['active' => request()->routeIs('majors.*')])>
                <x-icon name="layers"/> Jurusan
            </a>
            <a href="{{ route('terminal') }}" target="_blank" rel="noopener">
                <x-icon name="scan"/> Terminal
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <x-icon name="logout"/> Keluar
                </button>
            </form>
        </nav>
        <div class="content">
            @if (session('status'))
                <div class="alert alert-success" data-autohide>
                    <x-icon name="check"/> <span>{{ session('status') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error" data-autohide>
                    <x-icon name="alert"/> <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('content')
        </div>
    </main>
</div>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
