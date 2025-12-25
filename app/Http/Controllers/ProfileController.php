<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan form edit profil.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update data profil user.
     */
    public function update(Request $request): RedirectResponse
    {
        // 1. Validasi
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'numeric', 'digits:16'], // Validasi NIK
            'alamat' => ['nullable', 'string'],
            // Password bersifat opsional (nullable)
            'password' => ['nullable', 'confirmed', 'min:6'], 
        ]);

        $user = $request->user();

        // 2. Update Data Dasar
        $user->fill([
            'name' => $request->name,
            'nik' => $request->nik,
            'alamat' => $request->alamat,
        ]);

        // 3. Update Password HANYA jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }
}