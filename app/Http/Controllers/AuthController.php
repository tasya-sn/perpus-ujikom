<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan Form Login
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Memproses Login User
     */
    public function loginProcess(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah'
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        // Menggunakan helper isAdmin() yang ada di Model User kamu
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('student.dashboard');
    }

    /**
     * Menampilkan Form Register
     */
    public function register()
    {
        return view('auth.register'); 
    }

    /**
     * Memproses Registrasi Siswa Baru (User + Member)
     */
    public function registerStore(Request $request)
    {
        // 1. Validasi Input sesuai atribut 'name' pada form Blade kamu
        $request->validate([
            'nama'     => ['required', 'string', 'max:100'],
            'nis'      => ['required', 'string', 'max:20', 'unique:members,nis'],
            'kelas'    => ['required', 'string', 'max:20'],
            'no_hp'    => ['required', 'string', 'max:20'], 
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        // 2. Buat Akun User (Untuk otentikasi/login)
        $user = User::create([
            'name'     => $request->nama,
            'email'    => $request->email,
            'role'     => 'siswa', // Menetapkan role default sebagai siswa
            'password' => Hash::make($request->password),
        ]);

        // 3. Buat Data Member (Menggunakan relasi member() dari Model User kamu)
        // Ini solusi agar tombol pinjam tidak lagi hanya me-refresh atau error
        $user->member()->create([
            'nama'  => $request->nama,
            'nis'   => $request->nis,
            'kelas' => $request->kelas,
            'no_hp' => $request->no_hp,
        ]);

        return redirect()
            ->route('login')
            ->with('success', 'Registrasi berhasil, silakan login');
    }

    /**
     * Proses Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}