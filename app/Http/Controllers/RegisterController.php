<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    // Menampilkan halaman register
    public function index()
    {
        return view('page.register-page');
    }

    // Memproses pendaftaran akun
    public function register(Request $request)
    {
        // Validasi data register
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        // Menyimpan data pengguna ke database
        User::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'password' => $validated['password'],
        ]);

        // Mengarahkan pengguna ke halaman login
        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil. Silakan masuk menggunakan akun Anda.');
    }
}
