@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
    <div class="admin-head">
        <h1>Dashboard</h1>
        <form action="{{ route('admin.products.index') }}" method="GET" class="nav-search">
            <x-icon name="search" :size="13" />
            <input type="text" name="q" placeholder="Cari produk dalam...">
        </form>
    </div>

    <div class="stats">
        <div class="stat panel"><strong>{{ $stats['games'] }}</strong><span>Total Game</span></div>
        <div class="stat panel"><strong>{{ $stats['categories'] }}</strong><span>Kategori</span></div>
        <div class="stat panel"><strong>{{ $stats['users'] }}</strong><span>Pengguna</span></div>
        <div class="stat panel"><strong>{{ $stats['week'] }}</strong><span>Upload Minggu Ini</span></div>
    </div>

    <h2 class="section-title">Game Terbaru</h2>
    <div class="table panel">
        <div class="tr th"><span class="c-main">Judul</span><span>Kategori</span><span>Pembuat</span><span class="c-act">Aksi</span></div>
        @forelse ($latest as $g)
            <div class="tr">
                <span class="c-main">{{ $g->title }}</span>
                <span><span class="tag">{{ $g->category?->name }}</span></span>
                <span class="muted">&#64;{{ $g->user->username }}</span>
                <span class="c-act">
                    <a href="{{ route('admin.products.edit', $g) }}" class="mini-btn" title="Ubah"><x-icon name="pencil" :size="11" /></a>
                    <form action="{{ route('admin.products.destroy', $g) }}" method="POST" data-confirm="Hapus {{ $g->title }}?">@csrf @method('DELETE')<button class="mini-btn" title="Hapus"><x-icon name="trash" :size="11" /></button></form>
                </span>
            </div>
        @empty
            <div class="tr"><span class="muted">Belum ada game.</span></div>
        @endforelse
    </div>
@endsection
