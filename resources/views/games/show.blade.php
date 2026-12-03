@extends('layouts.app')
@section('title', $game->title)

@section('content')
    @php $mine = $game->user_id === auth()->id(); @endphp
    <div class="detail">
        <div class="detail-main">
            <div class="detail-cover {{ $game->cover_url ? '' : $game->gradient }}"
                 @if($game->cover_url) style="background-image:url('{{ $game->cover_url }}')" @endif>
                <h1>{{ $game->title }}</h1>
            </div>

            @php $shots = $game->screenshot_urls; @endphp
            <div class="thumbs">
                @for ($i = 0; $i < 3; $i++)
                    @if (isset($shots[$i]))
                        <div class="thumb-s" style="background-image:url('{{ $shots[$i] }}')"></div>
                    @else
                        <div class="thumb-s g{{ ($game->id + $i + 1) % 6 }}"></div>
                    @endif
                @endfor
            </div>

            <p class="detail-desc">{{ $game->description ?: 'Belum ada deskripsi.' }}</p>
        </div>

        <aside class="detail-side panel">
            <span class="tag">{{ $game->category?->name }}</span>
            <h2>{{ $game->title }}</h2>
            <a href="{{ route('users.show', $game->user) }}" class="muted">&#64;{{ $game->user->username }}</a>

            <dl class="kv">
                <div><dt>Kategori</dt><dd>{{ $game->category?->name }}</dd></div>
                <div><dt>Pengembang</dt><dd>&#64;{{ $game->user->username }}</dd></div>
                <div><dt>Platform</dt><dd>itch.io</dd></div>
            </dl>

            <a href="{{ $game->itch_url }}" target="_blank" rel="noopener" class="btn btn-block"><x-icon name="external" :size="13" /> Buka di itch.io</a>

            @if ($mine)
                <div class="row gap mt">
                    <a href="{{ route('games.edit', $game) }}" class="btn btn-ghost btn-sm grow"><x-icon name="pencil" :size="12" /> Ubah</a>
                    <form action="{{ route('games.destroy', $game) }}" method="POST" class="grow" data-confirm="Hapus game {{ $game->title }}?">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-ghost btn-sm btn-block"><x-icon name="trash" :size="12" /> Hapus</button>
                    </form>
                </div>
            @endif
        </aside>
    </div>
@endsection
