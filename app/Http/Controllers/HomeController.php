<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $active = $request->query('kategori');

        $games = Game::with(['category', 'user'])
            ->when($active, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $active)))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $featured = Game::with(['category', 'user'])->latest()->first();

        return view('home', compact('categories', 'active', 'games', 'featured'));
    }
}
