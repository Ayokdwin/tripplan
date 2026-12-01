<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profil.edit', ['pengguna' => $request->user()]);
    }

    /** Informasi pribadi. */
    public function update(Request $request): RedirectResponse
    {
        $pengguna = $request->user();

        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        $data = $request->validateWithBag('profil', [
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($pengguna->id)],
        ], [
            'name.required'  => 'Nama lengkap wajib diisi.',
            'name.max'       => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah digunakan.',
        ]);

        $pengguna->forceFill([
            'name'  => trim($data['name']),
            'email' => $data['email'],
        ])->save();

        return redirect()->route('profil.edit')->with('status_profil', 'Informasi pribadi diperbarui.');
    }

    /** Keamanan akun: ubah kata sandi. */
    public function ubahSandi(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('sandi', [
            'sandi_lama' => ['required', 'current_password'],
            'sandi_baru' => ['required', 'string', 'min:8', 'confirmed', 'different:sandi_lama'],
        ], [
            'sandi_lama.required'         => 'Kata sandi saat ini wajib diisi.',
            'sandi_lama.current_password' => 'Kata sandi saat ini salah.',
            'sandi_baru.required'         => 'Kata sandi baru wajib diisi.',
            'sandi_baru.min'              => 'Kata sandi baru minimal 8 karakter.',
            'sandi_baru.confirmed'        => 'Konfirmasi kata sandi tidak sama.',
            'sandi_baru.different'        => 'Kata sandi baru harus berbeda dari yang lama.',
        ]);

        $request->user()->forceFill([
            'password' => Hash::make($data['sandi_baru']),
        ])->save();

        return redirect()->route('profil.edit')->with('status_sandi', 'Kata sandi berhasil diubah.');
    }
}
