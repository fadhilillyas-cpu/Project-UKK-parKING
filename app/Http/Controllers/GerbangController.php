<?php

namespace App\Http\Controllers;

use App\Models\Gerbang;
use App\Models\AreaParkir;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class GerbangController extends Controller
{
    public function index()
    {
        $gerbangs = Gerbang::with(['area', 'user'])->latest()->get();
        $areas = AreaParkir::all();
        return view('admin.gerbang.index', compact('gerbangs', 'areas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_gerbang' => 'required|string|max:50',
            'tipe' => 'required|in:masuk,keluar',
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'id_area' => 'required|exists:tb_area_parkir,id_area',
        ]);

        $area = AreaParkir::find($request->id_area);

        // Create Gerbang
        $gerbang = Gerbang::create([
            'nama_gerbang' => $request->nama_gerbang,
            'tipe' => $request->tipe,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'status' => 'buka',
            'id_area' => $request->id_area,
        ]);

        // Auto Create Gate Account
        $username = 'gate-' . substr($request->tipe, 0, 1) . '-' . $area->id_area . '-' . substr($request->jenis_kendaraan, 0, 3) . '-' . strtolower(Str::random(3));
        $rawPassword = Str::random(8);

        User::create([
            'nama_lengkap' => 'Gate: ' . $request->nama_gerbang,
            'username' => $username,
            'password' => Hash::make($rawPassword),
            'role' => 'gate',
            'status_aktif' => 1,
            'id_gerbang' => $gerbang->id_gerbang,
        ]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Menambahkan gerbang dan akun baru: ' . $request->nama_gerbang,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.gerbang.index')->with('success', 'Gerbang dibuat. Akun Kiosk -> Username: ' . $username . ' | Password: ' . $rawPassword . ' (Simpan Password ini!)');
    }

    public function update(Request $request, $id)
    {
        $gerbang = Gerbang::findOrFail($id);

        $request->validate([
            'nama_gerbang' => 'required|string|max:50',
            'tipe' => 'required|in:masuk,keluar',
            'jenis_kendaraan' => 'required|in:motor,mobil',
            'id_area' => 'required|exists:tb_area_parkir,id_area',
        ]);

        $gerbang->update([
            'nama_gerbang' => $request->nama_gerbang,
            'tipe' => $request->tipe,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'id_area' => $request->id_area,
        ]);

        // Update User Name if exists
        if ($gerbang->user) {
            $gerbang->user->update([
                'nama_lengkap' => 'Gate: ' . $request->nama_gerbang
            ]);
        }

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Mengubah gerbang: ' . $gerbang->nama_gerbang,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.gerbang.index')->with('success', 'Gerbang diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $gerbang = Gerbang::findOrFail($id);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Menghapus gerbang: ' . $gerbang->nama_gerbang,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        // User akun gerbang otomatis terhapus (cascade belum tentu di id_gerbang, kita hapus manual untuk aman)
        if ($gerbang->user) {
            $gerbang->user->delete();
        }
        
        $gerbang->delete();

        return redirect()->route('admin.gerbang.index')->with('success', 'Gerbang dan akun terkait terhapus!');
    }
}
