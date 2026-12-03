@extends('layouts.app')
@section('title', 'Pengaturan')

@section('content')
    <section class="settings">
        <h1 class="page-title">Pengaturan</h1>
        <div class="label-caps">Tema</div>

        <form action="{{ route('settings.update') }}" method="POST" class="stack-sm">
            @csrf
            @php $theme = auth()->user()->theme; @endphp
            <label class="radio-row {{ $theme === 'light' ? 'checked' : '' }}">
                <x-icon name="sun" :size="14" /> <span>Tema Terang</span>
                <input type="radio" name="theme" value="light" @checked($theme === 'light') onchange="this.form.submit()">
                <i class="radio-dot"></i>
            </label>
            <label class="radio-row {{ $theme === 'dark' ? 'checked' : '' }}">
                <x-icon name="moon" :size="14" /> <span>Tema Gelap</span>
                <input type="radio" name="theme" value="dark" @checked($theme === 'dark') onchange="this.form.submit()">
                <i class="radio-dot"></i>
            </label>
            <noscript><button class="btn btn-sm" type="submit">Simpan</button></noscript>
        </form>
    </section>
@endsection
