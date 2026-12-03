<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Services\GameSaver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $games = Game::with(['category', 'user'])
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('games', 'q'));
    }

    public function create()
    {
        return view('admin.products.form', [
            'game' => null,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        GameSaver::save($request, null, $request->user()->id);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Game $product)
    {
        return view('admin.products.form', [
            'game' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Game $product): RedirectResponse
    {
        GameSaver::save($request, $product, $product->user_id);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Game $product): RedirectResponse
    {
        GameSaver::delete($product);

        return back()->with('success', 'Produk berhasil dihapus.');
    }
}
