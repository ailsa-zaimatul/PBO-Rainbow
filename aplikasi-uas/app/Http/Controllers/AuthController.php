<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses Login semua role (Kasir, Manajer, Pelanggan)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nomer_telepon' => 'required|string',
            'password'      => 'required|string',
        ]);

        // Mencocokkan nomer_telepon dan password (otomatis mengecek Hash)
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Arahkan halaman berdasarkan role
            $role = Auth::user()->role;
            if ($role === 'manajer') {
                return redirect()->intended('/manajer/dashboard');
            } elseif ($role === 'kasir') {
                return redirect()->intended('/kasir/transaksi');
            } else {
                return redirect()->intended('/pelanggan/menu');
            }
        }

        return back()->withErrors([
            'nomer_telepon' => 'Nomor telepon atau password salah.',
        ])->onlyInput('nomer_telepon');
    }

    // Menampilkan halaman daftar akun Pelanggan
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses Daftar Akun (Role otomatis menjadi 'pelanggan')
    public function register(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string|max:100',
            'nomer_telepon' => 'required|string|max:20|unique:pengguna,nomer_telepon',
            'password'      => 'required|string|min:6|confirmed', // Butuh input password_confirmation
        ]);

        Pengguna::create([
            'id'            => 'USR-' . strtoupper(Str::random(6)),
            'nama'          => $request->nama,
            'nomer_telepon' => $request->nomer_telepon,
            'password'      => Hash::make($request->password), // Wajib di-hash!
            'role'          => 'pelanggan',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}