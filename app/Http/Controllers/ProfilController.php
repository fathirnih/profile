<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('dashboard.profil.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
         $user->name = $request->name;
    $user->email = $request->email;

        if ($request->hasFile('foto')) {
            // Simpan foto baru
            $path = $request->file('foto')->store('foto-profil', 'public');

            // Hapus foto lama jika ada
            if ($user->foto && file_exists(public_path('storage/' . $user->foto))) {
                unlink(public_path('storage/' . $user->foto));
            }

            $user->foto = $path;
        }

        $user->save();

         Auth::setUser($user); 

        return redirect()->route('dashboard.siswa')->with('success', 'Profil berhasil diperbarui!');

    }
    public function destroy(Request $request)
{
    $user = Auth::user();

    // Hapus foto dari storage kalau ada
    if ($user->foto && \Storage::exists('public/' . $user->foto)) {
        \Storage::delete('public/' . $user->foto);
    }

    // Reset profil ke default, tapi jangan hapus akun
    $user->update([
        'foto' => null,
        'name' => 'User-' . $user->id, // atau kosongkan: ''
        'email' => $user->email, // email tetap, biar bisa login
    ]);

    return redirect()->route('dashboard.siswa')
        ->with('success', 'Profil berhasil direset.');
}



}
