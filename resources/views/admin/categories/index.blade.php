@extends('layouts.admin')
@section('title', 'Kelola Kategori')

@section('content')
    <div class="admin-head">
        <h1>Kelola Kategori</h1>
        <button type="button" class="btn btn-sm" data-cat-open data-action="{{ route('admin.categories.store') }}" data-method="POST" data-name="">
            <x-icon name="plus" :size="12" /> Tambah Kategori
        </button>
    </div>

    @if ($errors->any())
        <div class="flash flash-err">{{ $errors->first() }}</div>
    @endif

    <div class="table table-3 panel">
        <div class="tr th"><span class="c-main">Kategori</span><span>Jumlah Game</span><span class="c-act">Aksi</span></div>
        @forelse ($categories as $c)
            <div class="tr">
                <span class="c-main">{{ $c->name }}</span>
                <span class="muted">{{ $c->games_count }} game</span>
                <span class="c-act">
                    <button type="button" class="mini-btn" title="Ubah" data-cat-open data-action="{{ route('admin.categories.update', $c) }}" data-method="PUT" data-name="{{ $c->name }}"><x-icon name="pencil" :size="11" /></button>
                    <form action="{{ route('admin.categories.destroy', $c) }}" method="POST" data-confirm="Hapus kategori {{ $c->name }}?">@csrf @method('DELETE')<button class="mini-btn" title="Hapus"><x-icon name="trash" :size="11" /></button></form>
                </span>
            </div>
        @empty
            <div class="tr"><span class="muted">Belum ada kategori.</span></div>
        @endforelse
    </div>

    <dialog id="catDialog" class="dialog">
        <form method="POST" id="catForm" class="stack">
            @csrf
            <input type="hidden" name="_method" id="catMethod" value="POST">
            <h3 id="catTitle">Kategori</h3>
            <div class="field">
                <label for="catName">Nama Kategori</label>
                <div class="input"><x-icon name="tag" :size="14" /><input id="catName" name="name" required maxlength="50"></div>
            </div>
            <div class="row gap">
                <button type="submit" class="btn btn-sm grow">Simpan</button>
                <button type="button" class="btn btn-ghost btn-sm grow" data-cat-close>Batal</button>
            </div>
        </form>
    </dialog>
@endsection
