<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use App\Models\Pengguna;

class ProfilController extends Controller
{
    public function index()
    {
        $id_pengguna = Session::get('id_pengguna');
        if (!$id_pengguna) {
            return redirect()->route('login');
        }
        $pengguna = Pengguna::findOrFail($id_pengguna);
        return view('user.profil', compact('pengguna'));
    }

    public function update(Request $request)
    {
        $id_pengguna = Session::get('id_pengguna');
        if (!$id_pengguna) {
            return redirect()->route('login');
        }
        $user = Pengguna::findOrFail($id_pengguna);

        $rules = [
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:pengguna,email,' . $user->id_pengguna . ',id_pengguna',
            'no_hp' => 'nullable|string|max:20',
        ];

        $changePassword = $request->filled('password') || $request->filled('password_confirmation') || $request->filled('current_password');
        if ($changePassword) {
            $rules['current_password'] = 'required';
            $rules['password'] = 'required|min:8|confirmed';
        }

        $validated = $request->validate($rules);

        if ($changePassword) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors([
                    'current_password' => 'Password saat ini tidak sesuai'
                ])->withInput();
            }
        }

        $user->nama = $validated['nama'];
        $user->email = $validated['email'];
        $user->no_hp = $validated['no_hp'] ?? null;

        if ($changePassword) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        Session::put('nama', $user->nama);
        Session::put('email', $user->email);

        return redirect()->route('profil')
            ->with('success', 'Profil berhasil diperbarui');
    }
}