<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Alert;

class UserController extends Controller
{
    // Menampilkan form edit profil
    public function editProfil()
    {
        $user = Auth::user(); // Mendapatkan user yang sedang login
        return view('dashboard.user.edit_profil', compact('user'));
    }

    // Memproses form edit profil
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nohp' => 'required|string|max:15',
            'alamat' => 'required|string|max:255',
            'username' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
            'fotoprofil' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Mengupdate data user
        $user->nama = $request->nama;
        $user->email = $request->email;
        $user->nohp = $request->nohp;
        $user->alamat = $request->alamat;
        $user->username = $request->username;

        // Mengupdate password jika diisi
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        // Mengupdate foto profil jika diunggah
        if ($request->hasFile('fotoprofil')) {
            // Hapus foto lama jika ada
            if ($user->fotoprofil) {
                // Hapus file lama dari storage
                Storage::disk('public')->delete($user->fotoprofil);
            }
        
            // Simpan foto profil baru ke folder public/fotoprofil
            $user->fotoprofil = $request->file('fotoprofil')->store('fotoprofil', 'public');
        }

        $user->save();

        Alert::success('Berhasil!', 'Profil berhasil diperbarui');
        return redirect()->route('edit.profil');
    }
}
