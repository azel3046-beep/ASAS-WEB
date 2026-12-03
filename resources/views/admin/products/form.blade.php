@extends('layouts.admin')
@section('title', $game ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
    <div class="admin-head">
        <h1>{{ $game ? 'Ubah Produk' : 'Tambah Produk' }}</h1>
        <a href="{{ route('admin.products.index') }}" class="btn btn-ghost btn-sm">Kembali</a>
    </div>

    <section class="panel panel-pad">
        <form action="{{ $game ? route('admin.products.update', $game) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($game) @method('PUT') @endif
            @include('games._fields')
        </form>
    </section>
@endsection
