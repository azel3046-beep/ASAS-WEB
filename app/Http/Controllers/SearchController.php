<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $tab = $request->query('tab') === 'akun' ? 'akun' : 'game';

        $games = collect();
        $users = collect();

        if ($tab === 'game') {
            $games = Game::with(['category', 'user'])
                ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
                ->latest()
                ->limit(24)
                ->get();
        } else {
            $users = User::where('role', 'user')
                ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%");
                }))
                ->orderBy('name')
                ->limit(24)
                ->get();
        }

        return view('search', compact('q', 'tab', 'games', 'users'));
    }
}
