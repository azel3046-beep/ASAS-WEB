<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use App\Services\GameSaver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function show(Game $game)
    {
        $game->load(['category', 'user']);

        return view('games.show', compact('game'));
    }

    public function create()
    {
        return view('games.form', [
            'game' => null,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $game = GameSaver::save($request, null, $request->user()->id);

        return redirect()->route('games.show', $game)->with('success', 'Game berhasil diupload.');
    }

    public function edit(Game $game)
    {
        $this->authorizeOwner($game);

        return view('games.form', [
            'game' => $game,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Game $game): RedirectResponse
    {
        $this->authorizeOwner($game);
        GameSaver::save($request, $game, $game->user_id);

        return redirect()->route('games.show', $game)->with('success', 'Game berhasil diperbarui.');
    }

    public function destroy(Game $game): RedirectResponse
    {
        $this->authorizeOwner($game);
        GameSaver::delete($game);

        return redirect()->route('profile')->with('success', 'Game berhasil dihapus.');
    }

    private function authorizeOwner(Game $game): void
    {
        abort_unless($game->user_id === auth()->id(), 403, 'Kamu tidak punya akses ke game ini.');
    }
}
