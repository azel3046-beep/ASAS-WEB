@php $isAdmin = auth()->user()->isAdmin(); @endphp
@extends($isAdmin ? 'layouts.admin' : 'layouts.app')
@section('title', 'Edit Profil')

@section('content')
    @if ($isAdmin)<div class="admin-head"><h1>Profil</h1></div>@endif

    <form action="{{ $isAdmin ? route('admin.profile.update') : route('profile.update') }}" method="POST" enctype="multipart/form-data" class="edit-grid">
        @csrf @method('PUT')

        <div class="panel avatar-box">
            <label class="avatar avatar-xl avatar-edit" for="avatarInput">
                <span id="avatarPreview">@if($user->avatar_url)<img src="{{ $user->avatar_url }}" alt="">@else {{ $user->initial }} @endif</span>
                <span class="cam"><x-icon name="camera" :size="12" /></span>
            </label>
            <input type="file" name="avatar" id="avatarInput" accept="image/*" hidden>
            <small class="muted">Ganti Foto</small>
            @error('avatar')<small class="err">{{ $message }}</small>@enderror
        </div>

        <div>
            @unless ($isAdmin)<h1 class="page-title">Edit Profil</h1>@endunless
            <div class="grid-2">
                <div class="field">
                    <label for="username">Username</label>
                    <div class="input"><x-icon name="at" :size="14" /><input id="username" name="username" value="{{ old('username', $user->username) }}" required></div>
                    @error('username')<small class="err">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="name">Nama</label>
                    <div class="input"><x-icon name="user" :size="14" /><input id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
                    @error('name')<small class="err">{{ $message }}</small>@enderror
                </div>

                @unless ($isAdmin)
                    <div class="field">
                        <label for="kelas">Kelas</label>
                        <div class="input"><x-icon name="book" :size="14" /><input id="kelas" name="kelas" value="{{ old('kelas', $user->kelas) }}"></div>
                        @error('kelas')<small class="err">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="umur">Umur</label>
                        <div class="input"><x-icon name="calendar" :size="14" /><input id="umur" type="number" name="umur" value="{{ old('umur', $user->umur) }}"></div>
                        @error('umur')<small class="err">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="nis">NIS</label>
                        <div class="input"><x-icon name="card" :size="14" /><input id="nis" name="nis" value="{{ old('nis', $user->nis) }}"></div>
                        @error('nis')<small class="err">{{ $message }}</small>@enderror
                    </div>
                    <div class="field">
                        <label for="nik">NIK</label>
                        <div class="input"><x-icon name="card" :size="14" /><input id="nik" name="nik" value="{{ old('nik', $user->nik) }}"></div>
                        @error('nik')<small class="err">{{ $message }}</small>@enderror
                    </div>
                @endunless

                <div class="field">
                    <label for="email">Email</label>
                    <div class="input"><x-icon name="mail" :size="14" /><input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required></div>
                    @error('email')<small class="err">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="no_hp">No HP</label>
                    <div class="input"><x-icon name="phone" :size="14" /><input id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"></div>
                    @error('no_hp')<small class="err">{{ $message }}</small>@enderror
                </div>
            </div>

            <div class="field mt">
                <label for="bio">Deskripsi</label>
                <div class="input input-area"><x-icon name="pencil" :size="14" /><textarea id="bio" name="bio" rows="3" placeholder="Tulis deskripsi singkat tentang kamu...">{{ old('bio', $user->bio) }}</textarea></div>
                @error('bio')<small class="err">{{ $message }}</small>@enderror
            </div>

            <button type="submit" class="btn mt">Simpan</button>
        </div>
    </form>
@endsection
