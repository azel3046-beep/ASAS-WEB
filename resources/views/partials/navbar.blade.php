@php $me = auth()->user(); @endphp
<header class="navbar">
    <div class="container nav-inner">
        <a href="{{ route('home') }}" class="brand">
            <span class="logo">V</span><span class="brand-name">Vierraloka</span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home', 'games.show') ? 'active' : '' }}">Home</a>
            <a href="{{ route('games.create') }}" class="{{ request()->routeIs('games.create', 'games.edit') ? 'active' : '' }}">Upload</a>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile', 'profile.edit', 'users.show') ? 'active' : '' }}">Profil</a>
            <a href="{{ route('search') }}" class="{{ request()->routeIs('search') ? 'active' : '' }}">Search</a>
        </nav>

        <form action="{{ route('search') }}" method="GET" class="nav-search">
            <x-icon name="search" :size="14" />
            <input type="text" name="q" value="{{ request()->routeIs('search') ? request('q') : '' }}" placeholder="Cari game atau akun...">
        </form>

        <details class="menu">
            <summary class="icon-btn" aria-label="Menu"><x-icon name="dots" :size="16" /></summary>
            <div class="menu-pop">
                <a href="{{ route('settings') }}"><x-icon name="sun" :size="14" /> Pengaturan</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"><x-icon name="logout" :size="14" /> Keluar</button>
                </form>
            </div>
        </details>

        <a href="{{ route('profile') }}" class="avatar avatar-sm">
            @if ($me->avatar_url)<img src="{{ $me->avatar_url }}" alt="">@else {{ $me->initial }} @endif
        </a>
    </div>
</header>
