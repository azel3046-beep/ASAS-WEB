@extends('layouts.admin')
@section('title', 'Laporan')

@section('content')
    <div class="admin-head">
        <h1>Laporan</h1>
        <details class="menu">
            <summary class="btn btn-ghost btn-sm">Export <x-icon name="chevron" :size="12" /></summary>
            <div class="menu-pop">
                <a href="{{ route('admin.reports.export', 'game') }}"><x-icon name="download" :size="13" /> Data Game (CSV)</a>
                <a href="{{ route('admin.reports.export', 'kategori') }}"><x-icon name="download" :size="13" /> Data Kategori (CSV)</a>
            </div>
        </details>
    </div>

    <div class="stats">
        <div class="stat panel"><strong>{{ $stats['games'] }}</strong><span>Total Game</span></div>
        <div class="stat panel"><strong>{{ $stats['categories'] }}</strong><span>Kategori</span></div>
        <div class="stat panel"><strong>{{ $stats['users'] }}</strong><span>Pengguna</span></div>
        <div class="stat panel"><strong>{{ $stats['week'] }}</strong><span>Upload Minggu Ini</span></div>
    </div>

    <h2 class="section-title">Game per Kategori</h2>
    <div class="chart panel">
        @forelse ($perCategory as $c)
            <div class="bar-col">
                <div class="bar" style="height: {{ max(8, round($c->games_count / $max * 100)) }}%"><span>{{ $c->games_count }}</span></div>
                <small>{{ $c->name }}</small>
            </div>
        @empty
            <p class="muted pad">Belum ada data.</p>
        @endforelse
    </div>
@endsection
