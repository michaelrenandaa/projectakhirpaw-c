<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengaturanAkunPemilikController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('pemilik.pengaturan-akun', compact('user'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'foto_profil' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->no_telepon = $validated['no_telepon'] ?? null;
        $user->alamat = $validated['alamat'] ?? null;

        if ($request->hasFile('foto_profil')) {

            if (
                $user->foto_profil &&
                Storage::disk('public')->exists($user->foto_profil)
            ) {
                Storage::disk('public')->delete($user->foto_profil);
            }

            $user->foto_profil = $request
                ->file('foto_profil')
                ->store('foto-profil/pemilik', 'public');
        }

        $user->save();

        return redirect()
            ->route('pemilik.pengaturan-akun')
            ->with('success_profile', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ]);

        $user = $request->user();

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()
            ->route('pemilik.pengaturan-akun')
            ->with('success_password', 'Password berhasil diperbarui.');
    }
}
