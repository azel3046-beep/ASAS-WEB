<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'games' => Game::count(),
            'categories' => Category::count(),
            'users' => User::where('role', 'user')->count(),
            'week' => Game::where('created_at', '>=', now()->subDays(7))->count(),
        ];

        $perCategory = Category::withCount('games')->orderByDesc('games_count')->get();
        $max = max(1, (int) $perCategory->max('games_count'));

        return view('admin.reports', compact('stats', 'perCategory', 'max'));
    }

    public function export(string $type): StreamedResponse
    {
        abort_unless(in_array($type, ['game', 'kategori'], true), 404);

        $filename = "laporan-{$type}-".now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($type) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel

            if ($type === 'game') {
                fputcsv($out, ['ID', 'Judul', 'Kategori', 'Pembuat', 'Link itch.io', 'Tanggal Upload']);
                Game::with(['category', 'user'])->orderBy('id')->each(function ($g) use ($out) {
                    fputcsv($out, [$g->id, $g->title, $g->category?->name, '@'.$g->user?->username, $g->itch_url, $g->created_at]);
                });
            } else {
                fputcsv($out, ['Kategori', 'Jumlah Game']);
                Category::withCount('games')->orderByDesc('games_count')->each(function ($c) use ($out) {
                    fputcsv($out, [$c->name, $c->games_count]);
                });
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
