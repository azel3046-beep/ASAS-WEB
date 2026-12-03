@extends('layouts.admin')
@section('title', 'Kelola Produk')

@section('content')
    <div class="admin-head">
        <h1>Kelola Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="btn btn-sm"><x-icon name="plus" :size="12" /> Tambah Produk</a>
    </div>

    <form action="{{ route('admin.products.index') }}" method="GET" class="input mb">
        <x-icon name="search" :size="13" />
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari produk...">
    </form>

    <div class="table panel">
        <div class="tr th"><span class="c-main">Judul</span><span>Kategori</span><span>Pembuat</span><span class="c-act">Aksi</span></div>
        @forelse ($games as $g)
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
            <div class="tr"><span class="muted">Produk tidak ditemukan.</span></div>
        @endforelse
    </div>

    {{ $games->links() }}
@endsection
