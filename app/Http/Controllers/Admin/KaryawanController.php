<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class KaryawanController extends Controller
{
    /**
     * Tampilkan daftar karyawan.
     */
    public function index()
    {
        $karyawans = User::where('role', User::ROLE_KARYAWAN)->latest()->get();
        return view('admin.karyawan.index', compact('karyawans'));
    }

    /**
     * Tampilkan form pembuatan karyawan baru.
     */
    public function create()
    {
        return view('admin.karyawan.create');
    }

    /**
     * Simpan karyawan baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => User::ROLE_KARYAWAN,
        ]);

        return redirect()->route('admin.karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    /**
     * Cabut hak karyawan (kembalikan ke user biasa) atau hapus (sesuai opsi, disini kita hapus akun).
     */
    public function destroy(User $karyawan)
    {
        // Pastikan hanya memproses yang memiliki role karyawan
        if ($karyawan->role === User::ROLE_KARYAWAN) {
            $karyawan->delete();
            return redirect()->route('admin.karyawan.index')->with('success', 'Akun Karyawan berhasil dihapus.');
        }

        return redirect()->route('admin.karyawan.index')->with('error', 'Aksi tidak valid.');
    }
}
