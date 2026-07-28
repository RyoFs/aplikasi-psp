<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Alert;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $this->validate($request, [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Mencari pengguna berdasarkan username
        $user = \App\Models\User::where('username', $request->username)->first();

        // Jika pengguna ditemukan dan password benar
        if ($user && Auth::attempt(['username' => $request->username, 'password' => $request->password], $request->remember)) {
            // Tampilkan alert sukses
            Alert::success('Login Berhasil', 'Selamat datang kembali, ' . $user->nama . '!');
            return redirect()->intended($this->redirectTo);
        }

        // Jika username tidak ditemukan
        if (!$user) {
            return back()->withErrors([
                'username' => 'Username tidak ditemukan.',
            ])->withInput($request->only('username', 'remember'));
        }

        // Jika password salah
        return back()->withErrors([
            'password' => 'Password yang Anda masukkan salah.',
        ])->withInput($request->only('username', 'remember'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        Alert::success('Logout Berhasil', 'Anda telah logout.');
        return redirect('/'); // Redirect ke halaman utama setelah logout
    }
}
