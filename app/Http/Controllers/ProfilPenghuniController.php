<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilPenghuniController extends Controller
{
    public function edit(): View
    {
        $penghuni = auth()->user();

        return view('penghuni.profil', compact('penghuni'));
    }

    public function update(Request $request): RedirectResponse
    {
        $penghuni = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($penghuni->id),
            ],
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:1000',
            'foto_profil' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'foto_profil.image' => 'File harus berupa gambar.',
            'foto_profil.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        unset($validated['foto_profil']);

        if ($request->hasFile('foto_profil')) {
            $fotoBaru = $request->file('foto_profil')
                ->store('profil', 'public');

            if ($penghuni->foto_profil) {
                Storage::disk('public')->delete($penghuni->foto_profil);
            }

            $validated['foto_profil'] = $fotoBaru;
        }

        $penghuni->update($validated);

        return redirect()
            ->route('penghuni.profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}