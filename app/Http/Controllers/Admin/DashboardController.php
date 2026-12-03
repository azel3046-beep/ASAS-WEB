<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'games' => Game::count(),
            'categories' => Category::count(),
            'users' => User::where('role', 'user')->count(),
            'week' => Game::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        $latest = Game::with(['category', 'user'])->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'latest'));
    }
}
