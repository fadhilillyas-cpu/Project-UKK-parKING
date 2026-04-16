<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.user.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:50',
            'username' => 'required|string|max:50|unique:tb_user,username',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,petugas,pemilik',
        ]);

        User::create([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'password' => $request->password,
            'role' => $request->role,
            'status_aktif' => true,
        ]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Menambahkan pengguna baru: ' . $request->username,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.user.index')->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama_lengkap' => 'required|string|max:50',
            'username' => 'required|string|max:50|unique:tb_user,username,' . $id . ',id_user',
            'role' => 'required|in:admin,petugas,pemilik',
        ]);

        $user->update([
            'nama_lengkap' => $request->nama_lengkap,
            'username' => $request->username,
            'role' => $request->role,
            'status_aktif' => $request->has('status_aktif') ? 1 : 0,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => $request->password]);
        }

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Mengubah data pengguna: ' . $user->username,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.user.index')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->id_user === auth()->user()->id_user) {
            return redirect()->route('admin.user.index')->with('error', 'Tidak bisa menghapus akun sendiri!');
        }

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Menghapus pengguna: ' . $user->username,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        $user->delete();

        return redirect()->route('admin.user.index')->with('success', 'Pengguna berhasil dihapus!');
    }
}
