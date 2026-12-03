@extends('layouts.auth')
@section('title', 'Daftar')
@section('hero-title', 'Gabung Vierraloka')
@section('hero-text', 'Buat akun untuk upload game dan membangun profilmu.')
@section('card-class', 'auth-card-wide')

@section('content')
    <h2 class="auth-title">Buat Akun</h2>

    <form action="{{ route('register') }}" method="POST" class="stack">
        @csrf
        <div class="grid-2">
            <div class="field">
                <label for="username">Username</label>
                <div class="input"><x-icon name="at" :size="14" /><input id="username" name="username" value="{{ old('username') }}" placeholder="username" required></div>
                @error('username')<small class="err">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="name">Nama</label>
                <div class="input"><x-icon name="user" :size="14" /><input id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required></div>
                @error('name')<small class="err">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="kelas">Kelas</label>
                <div class="input"><x-icon name="book" :size="14" /><input id="kelas" name="kelas" value="{{ old('kelas') }}" placeholder="XI RPL 1"></div>
                @error('kelas')<small class="err">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="umur">Umur</label>
                <div class="input"><x-icon name="calendar" :size="14" /><input id="umur" type="number" name="umur" value="{{ old('umur') }}" placeholder="17"></div>
                @error('umur')<small class="err">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="nis">NIS</label>
                <div class="input"><x-icon name="card" :size="14" /><input id="nis" name="nis" value="{{ old('nis') }}" placeholder="NIS"></div>
                @error('nis')<small class="err">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="nik">NIK</label>
                <div class="input"><x-icon name="card" :size="14" /><input id="nik" name="nik" value="{{ old('nik') }}" placeholder="NIK"></div>
                @error('nik')<small class="err">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="email">Email</label>
                <div class="input"><x-icon name="mail" :size="14" /><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@gmail.com" required></div>
                @error('email')<small class="err">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="no_hp">No HP</label>
                <div class="input"><x-icon name="phone" :size="14" /><input id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"></div>
                @error('no_hp')<small class="err">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <div class="input">
                    <x-icon name="lock" :size="14" />
                    <input id="password" type="password" name="password" placeholder="Buat password" required>
                    <button type="button" class="eye" data-toggle-pass="#password" aria-label="Tampilkan password"><x-icon name="eye" :size="14" /></button>
                </div>
                @error('password')<small class="err">{{ $message }}</small>@enderror
            </div>
            <div class="field">
                <label for="password_confirmation">Konfirmasi Password</label>
                <div class="input">
                    <x-icon name="lock" :size="14" />
                    <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" required>
                    <button type="button" class="eye" data-toggle-pass="#password_confirmation" aria-label="Tampilkan password"><x-icon name="eye" :size="14" /></button>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-block">Daftar</button>
    </form>

    <p class="auth-foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
