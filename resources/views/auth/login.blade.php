@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="login-page">
    <div class="login-box">
        <h1>Absensi Sekolah</h1>
        <p class="sub">Masuk untuk mengelola data absensi.</p>

        <form method="POST" action="{{ route('login.attempt') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="checkbox-field">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin: 0;">Ingat saya di perangkat ini</label>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
        </form>
    </div>
</div>
@endsection
