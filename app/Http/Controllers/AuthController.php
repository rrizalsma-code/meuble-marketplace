<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Keranjang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // Tampilkan halaman login
    public function showLogin()
    {
        if (Session::has('id_pengguna')) {
            // Cek apakah admin atau user
            if (Session::get('role') === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi'
        ]);

        // Cari pengguna berdasarkan email
        $pengguna = Pengguna::where('email', $request->email)->first();

        // Cek apakah pengguna ada dan password cocok
        if ($pengguna && Hash::check($request->password, $pengguna->password)) {
            // Simpan data pengguna ke session
            Session::put('id_pengguna', $pengguna->id_pengguna);
            Session::put('nama', $pengguna->nama);
            Session::put('email', $pengguna->email);
            Session::put('role', $pengguna->role);
            
            // Redirect berdasarkan role
            if ($pengguna->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Selamat datang Admin, ' . $pengguna->nama . '!');
            }

            // Cek atau buat keranjang untuk user
            $keranjang = Keranjang::firstOrCreate(
                ['id_pengguna' => $pengguna->id_pengguna]
            );
            Session::put('id_keranjang', $keranjang->id_keranjang);

            return redirect()->route('home')->with('success', 'Login berhasil! Selamat datang, ' . $pengguna->nama);
        }

        return back()->with('error', 'Email atau password salah')->withInput();
    }

    // Tampilkan halaman register
    public function showRegister()
    {
        if (Session::has('id_pengguna')) {
            if (Session::get('role') === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('home');
        }
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pengguna,email|max:100',
            'no_hp' => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed'
        ], [
            'nama.required' => 'Nama lengkap wajib diisi',
            'nama.max' => 'Nama maksimal 100 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'email.max' => 'Email maksimal 100 karakter',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 8 karakter',
            'password.confirmed' => 'Konfirmasi password tidak cocok'
        ]);

        // Buat pengguna baru (role default: user)
        $pengguna = Pengguna::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'password' => Hash::make($request->password),
            'role' => 'user' // Default role
        ]);

        // Buat keranjang untuk pengguna baru
        Keranjang::create([
            'id_pengguna' => $pengguna->id_pengguna
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // Tampilkan halaman profil
    public function profil()
    {
        // Middleware auth.session sudah menangani pengecekan login
        $id_pengguna = Session::get('id_pengguna');
        $pengguna = Pengguna::findOrFail($id_pengguna);
        
        return view('user.profil', compact('pengguna'));
    }

    // Update profil
    public function updateProfil(Request $request)
    {
        // Middleware auth.session sudah menangani pengecekan login
        $id_pengguna = Session::get('id_pengguna');
        $pengguna = Pengguna::findOrFail($id_pengguna);

        $rules = [
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pengguna,email,' . $pengguna->id_pengguna . ',id_pengguna',
            'no_hp' => 'nullable|string|max:20',
        ];

        $changePassword = $request->filled('password') || $request->filled('password_confirmation') || $request->filled('current_password');
        if ($changePassword) {
            $rules['current_password'] = 'required';
            $rules['password'] = 'required|min:8|confirmed';
        }

        $validated = $request->validate($rules);

        if ($changePassword) {
            if (!Hash::check($request->current_password, $pengguna->password)) {
                return back()->withErrors([
                    'current_password' => 'Password saat ini tidak sesuai'
                ])->withInput();
            }
        }

        // Update user data
        $pengguna->nama = $validated['nama'];
        $pengguna->email = $validated['email'];
        $pengguna->no_hp = $validated['no_hp'] ?? null;

        if ($changePassword) {
            $pengguna->password = Hash::make($request->password);
        }

        $pengguna->save();

        // Update session data
        Session::put('nama', $pengguna->nama);
        Session::put('email', $pengguna->email);

        return redirect()->route('profil')
            ->with('success', 'Profil berhasil diperbarui');
    }

    // Logout
    public function logout()
    {
        Session::flush();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout');
    }
}