@extends('layouts.app')
@section('title', 'Home')

@section('content')
    @if ($featured)
        <section class="hero {{ $featured->cover_url ? 'hero-img' : $featured->gradient }}"
                 @if($featured->cover_url) style="background-image:url('{{ $featured->cover_url }}')" @endif>
            <div class="hero-body">
                <span class="tag">{{ $featured->category?->name }}</span>
                <h1>{{ $featured->title }}</h1>
                <p>{{ \Illuminate\Support\Str::limit($featured->description, 140) }}</p>
                <div class="row gap">
                    <a href="{{ $featured->itch_url }}" target="_blank" rel="noopener" class="btn btn-sm"><x-icon name="external" :size="12" /> Buka di itch.io</a>
                    <a href="{{ route('games.show', $featured) }}" class="btn btn-sm btn-light">Lihat Detail</a>
                </div>
            </div>
        </section>
    @endif

    <div class="chips">
        <a href="{{ route('home') }}" class="chip {{ !$active ? 'active' : '' }}">Semua</a>
        @foreach ($categories as $c)
            <a href="{{ route('home', ['kategori' => $c->slug]) }}" class="chip {{ $active === $c->slug ? 'active' : '' }}">{{ $c->name }}</a>
        @endforeach
    </div>

    <h2 class="section-title">Terbaru</h2>

    @if ($games->isEmpty())
        <p class="empty">Belum ada game di kategori ini.</p>
    @else
        <div class="grid-cards">
            @foreach ($games as $game)
                @include('partials.game-card', ['game' => $game, 'manage' => $game->user_id === auth()->id()])
            @endforeach
        </div>
        {{ $games->links() }}
    @endif
@endsection
