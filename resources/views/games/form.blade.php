@extends('layouts.app')
@section('title', $game ? 'Ubah Game' : 'Upload Game')

@section('content')
    <section class="panel panel-pad">
        <h1 class="page-title">{{ $game ? 'Ubah Game' : 'Upload Game' }}</h1>

        <form action="{{ $game ? route('games.update', $game) : route('games.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if ($game) @method('PUT') @endif
            @include('games._fields')
        </form>
    </section>
@endsection
