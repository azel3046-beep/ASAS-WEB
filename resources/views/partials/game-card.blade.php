{{-- props: $game, $manage (bool: tampilkan tombol ubah/hapus) --}}
<div class="card">
    <a href="{{ route('games.show', $game) }}" class="thumb {{ $game->cover_url ? '' : $game->gradient }}"
       @if($game->cover_url) style="background-image:url('{{ $game->cover_url }}')" @endif>
    </a>
    @if (!empty($manage))
        <div class="card-actions">
            <a href="{{ route('games.edit', $game) }}" class="mini-btn" title="Ubah"><x-icon name="pencil" :size="11" /></a>
            <form action="{{ route('games.destroy', $game) }}" method="POST" data-confirm="Hapus game {{ $game->title }}?">
                @csrf @method('DELETE')
                <button type="submit" class="mini-btn" title="Hapus"><x-icon name="trash" :size="11" /></button>
            </form>
        </div>
    @endif
    <a href="{{ route('games.show', $game) }}" class="card-title">{{ $game->title }}</a>
    <div class="card-meta">{{ $game->category?->name }} · <a href="{{ route('users.show', $game->user) }}">&#64;{{ $game->user->username }}</a></div>
</div>
