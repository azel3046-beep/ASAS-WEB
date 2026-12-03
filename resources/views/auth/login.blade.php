@extends('layouts.auth')
@section('title', 'Masuk')
@section('hero-title', 'Vierraloka')
@section('hero-text', 'Temukan, bagikan, dan mainkan game indie favoritmu lewat itch.io.')

@section('content')
    <h2 class="auth-title">Masuk</h2>
    <p class="auth-sub">Gunakan email dan password akunmu.</p>

    <form action="{{ route('login') }}" method="POST" class="stack">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <div class="input"><x-icon name="mail" :size="14" /><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@gmail.com" required autofocus></div>
            @error('email')<small class="err">{{ $message }}</small>@enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <div class="input">
                <x-icon name="lock" :size="14" />
                <input id="password" type="password" name="password" placeholder="Masukkan password" required>
                <button type="button" class="eye" data-toggle-pass="#password" aria-label="Tampilkan password"><x-icon name="eye" :size="14" /></button>
            </div>
            @error('password')<small class="err">{{ $message }}</small>@enderror
        </div>

        <button type="submit" class="btn btn-block">Masuk</button>
    </form>

    <p class="auth-foot">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
