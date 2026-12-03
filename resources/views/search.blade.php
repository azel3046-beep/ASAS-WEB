@extends('layouts.app')
@section('title', 'Search')

@section('content')
    <form action="{{ route('search') }}" method="GET" class="search-page">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="input input-lg"><x-icon name="search" :size="15" /><input type="text" name="q" value="{{ $q }}" placeholder="Cari game atau akun..." autofocus></div>
    </form>

    <div class="seg">
        <a href="{{ route('search', ['q' => $q, 'tab' => 'game']) }}" class="{{ $tab === 'game' ? 'active' : '' }}">Game</a>
        <a href="{{ route('search', ['q' => $q, 'tab' => 'akun']) }}" class="{{ $tab === 'akun' ? 'active' : '' }}">Akun</a>
    </div>

    @if ($tab === 'game')
        <h2 class="section-title">Hasil</h2>
        @if ($games->isEmpty())
            <p class="empty">Game tidak ditemukan.</p>
        @else
            <div class="grid-cards">
                @foreach ($games as $game)
                    @include('partials.game-card', ['game' => $game, 'manage' => false])
                @endforeach
            </div>
        @endif
    @else
        <h2 class="section-title">Akun</h2>
        @if ($users->isEmpty())
            <p class="empty">Akun tidak ditemukan.</p>
        @else
            <div class="user-list">
                @foreach ($users as $u)
                    <a href="{{ $u->id === auth()->id() ? route('profile') : route('users.show', $u) }}" class="user-row">
                        <span class="avatar avatar-sm">@if($u->avatar_url)<img src="{{ $u->avatar_url }}" alt="">@else {{ $u->initial }} @endif</span>
                        <span>
                            <strong>{{ $u->name }}</strong>
                            <small class="muted">&#64;{{ $u->username }}</small>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    @endif
@endsection
