<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /** Profil sendiri (/profile) atau profil publik user lain (/u/{username}). */
    public function show(?User $user = null)
    {
        $user ??= auth()->user();
        $games = $user->games()->with('category')->latest()->get();
        $isMe = $user->id === auth()->id();

        return view('profile.show', compact('user', 'games', 'isMe'));
    }

    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $data = $request->validate([
            'username' => ['required', 'alpha_dash', 'max:30', Rule::unique('users', 'username')->ignore($user->id)],
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'kelas' => ['nullable', 'string', 'max:30'],
            'umur' => ['nullable', 'integer', 'between:5,99'],
            'nis' => ['nullable', 'string', 'max:30'],
            'nik' => ['nullable', 'string', 'max:30'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'bio' => ['nullable', 'string', 'max:300'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        $to = $user->isAdmin() ? route('admin.profile') : route('profile');

        return redirect($to)->with('success', 'Profil berhasil disimpan.');
    }
}
