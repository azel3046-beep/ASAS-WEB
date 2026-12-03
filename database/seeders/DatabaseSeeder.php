<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Game;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Admin ----
        User::create([
            'username' => 'admin',
            'name' => 'Administrator',
            'email' => 'admin@vierraloka.test',
            'password' => 'admin12345',
            'role' => 'admin',
            'no_hp' => '081200000000',
        ]);

        // ---- User contoh ----
        $am = User::create([
            'username' => 'amprofile',
            'name' => 'Am Profile',
            'email' => 'user@vierraloka.test',
            'password' => 'user12345',
            'role' => 'user',
            'kelas' => 'XI RPL 1',
            'umur' => 17,
            'nis' => '123456789',
            'nik' => '3201000000000001',
            'no_hp' => '081234567890',
            'bio' => 'Suka game pixel art dan puzzle santai. Cek upload terbaruku di itch.io.',
        ]);
        $amel = User::create([
            'username' => 'ameliapoint', 'name' => 'Amelia Point', 'email' => 'amelia@vierraloka.test',
            'password' => 'user12345', 'role' => 'user', 'kelas' => 'XI RPL 2', 'umur' => 16,
        ]);
        $amar = User::create([
            'username' => 'amardewa', 'name' => 'Amar Dewa', 'email' => 'amar@vierraloka.test',
            'password' => 'user12345', 'role' => 'user', 'kelas' => 'XII RPL 1', 'umur' => 18,
        ]);

        // ---- Kategori ----
        $cats = collect(['Action', 'Adventure', 'Puzzle', 'RPG', 'Horror', 'Simulation', 'Racing'])
            ->mapWithKeys(fn ($n) => [$n => Category::create(['name' => $n, 'slug' => Str::slug($n)])]);

        // ---- Game contoh (tanpa cover → tampil gradasi) ----
        $games = [
            ['Pixel Quest', 'Action', $am, 'Petualangan pixel art dengan boss battle seru dan musik chiptune. Jelajahi dungeon, kumpulkan item, dan kalahkan raja kegelapan.'],
            ['Lumen Garden', 'Puzzle', $am, 'Puzzle santai tentang menyalakan taman cahaya. Atur lentera, pantulkan sinar, dan buat taman bersinar.'],
            ['Neon Drift', 'Racing', $am, 'Balapan drift di kota neon dengan kontrol sederhana dan trek yang makin menantang.'],
            ['Moss Kingdom', 'Adventure', $amel, 'Jelajahi kerajaan berlumut yang terlupakan dan temukan rahasia para penjaga hutan.'],
            ['Echo Rooms', 'Horror', $amel, 'Horor atmosferik: dengarkan gema, hindari bayangan, dan temukan jalan keluar.'],
            ['Tiny Farm', 'Simulation', $amar, 'Kelola kebun mungilmu, tanam, panen, dan jual hasilnya ke desa sekitar.'],
            ['Void Runner', 'Action', $amar, 'Runner cepat di dimensi hampa. Hindari rintangan dan kejar skor tertinggi.'],
            ['Bloom Tactics', 'RPG', $amel, 'RPG taktis berbasis giliran dengan bunga sebagai pasukanmu.'],
        ];

        foreach ($games as [$title, $cat, $owner, $desc]) {
            Game::create([
                'user_id' => $owner->id,
                'category_id' => $cats[$cat]->id,
                'title' => $title,
                'description' => $desc,
                'itch_url' => 'https://'.$owner->username.'.itch.io/'.Str::slug($title),
            ]);
        }
    }
}
