@extends('layouts.app')
@section('title', $user->name)

@section('content')
    <div class="profile-grid">
        <aside class="panel profile-card">
            <div class="avatar avatar-xl">@if($user->avatar_url)<img src="{{ $user->avatar_url }}" alt="">@else {{ $user->initial }} @endif</div>
            <h2>{{ $user->name }}</h2>
            <div class="muted">&#64;{{ $user->username }}</div>
            <p class="bio">{{ $user->bio ?: 'Belum ada deskripsi.' }}</p>

            <ul class="info-list">
                @if ($user->kelas)<li><x-icon name="book" :size="13" /> Kelas : {{ $user->kelas }}</li>@endif
                @if ($user->umur)<li><x-icon name="calendar" :size="13" /> Umur : {{ $user->umur }} th</li>@endif
                @if ($user->nis)<li><x-icon name="card" :size="13" /> NIS : {{ $user->nis }}</li>@endif
                <li><x-icon name="mail" :size="13" /> Email : {{ $user->email }}</li>
                @if ($user->no_hp)<li><x-icon name="phone" :size="13" /> Tel : {{ $user->no_hp }}</li>@endif
            </ul>

            @if ($isMe)
                <a href="{{ route('profile.edit') }}" class="btn btn-block"><x-icon name="pencil" :size="13" /> Edit Profil</a>
            @endif
        </aside>

        <section>
            <h2 class="section-title">{{ $isMe ? 'Upload Saya' : 'Upload '.$user->name }}</h2>
            @if ($games->isEmpty())
                <p class="empty">Belum ada game yang diupload.</p>
            @else
                <div class="grid-cards grid-3">
                    @foreach ($games as $game)
                        @include('partials.game-card', ['game' => $game, 'manage' => $isMe])
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
