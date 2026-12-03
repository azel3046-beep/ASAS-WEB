<?php

namespace App\Services;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Logika simpan game yang dipakai bersama oleh user (upload) dan admin (kelola produk).
 */
class GameSaver
{
    public static function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:3000'],
            'itch_url' => ['required', 'url', 'max:255'],
            'cover' => ['nullable', 'image', 'max:3072'],
            'screenshots' => ['nullable', 'array', 'max:3'],
            'screenshots.*' => ['image', 'max:3072'],
        ];
    }

    public static function save(Request $request, ?Game $game, int $ownerId): Game
    {
        $data = $request->validate(self::rules());

        $payload = [
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'itch_url' => $data['itch_url'],
        ];

        if ($request->hasFile('cover')) {
            if ($game?->cover) {
                Storage::disk('public')->delete($game->cover);
            }
            $payload['cover'] = $request->file('cover')->store('covers', 'public');
        }

        if ($request->hasFile('screenshots')) {
            foreach ($game?->screenshots ?? [] as $old) {
                Storage::disk('public')->delete($old);
            }
            $payload['screenshots'] = collect($request->file('screenshots'))
                ->map(fn ($file) => $file->store('screenshots', 'public'))
                ->all();
        }

        if ($game) {
            $game->update($payload);

            return $game;
        }

        return Game::create($payload + ['user_id' => $ownerId]);
    }

    public static function delete(Game $game): void
    {
        if ($game->cover) {
            Storage::disk('public')->delete($game->cover);
        }
        foreach ($game->screenshots ?? [] as $path) {
            Storage::disk('public')->delete($path);
        }
        $game->delete();
    }
}
