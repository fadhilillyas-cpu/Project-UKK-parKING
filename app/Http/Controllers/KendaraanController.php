<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::with('user')->latest()->get();
        return view('admin.kendaraan.index', compact('kendaraans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|string|max:20',
            'warna' => 'required|string|max:20',
            'pemilik' => 'required|string|max:100',
        ]);

        $kode_unik = 'PRK-' . strtoupper(Str::random(6));

        Kendaraan::create([
            'kode_unik' => $kode_unik,
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'warna' => $request->warna,
            'pemilik' => $request->pemilik,
            'id_user' => auth()->user()->id_user,
        ]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Mendaftarkan kendaraan otomatis dengan kode: ' . $kode_unik,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil didaftarkan dengan kode: ' . $kode_unik);
    }

    public function update(Request $request, $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        $request->validate([
            'jenis_kendaraan' => 'required|string|max:20',
            'warna' => 'required|string|max:20',
            'pemilik' => 'required|string|max:100',
        ]);

        $kendaraan->update([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'warna' => $request->warna,
            'pemilik' => $request->pemilik,
        ]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Mengubah data kendaraan: ' . $kendaraan->kode_unik,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.kendaraan.index')->with('success', 'Data kendaraan berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $kendaraan = Kendaraan::findOrFail($id);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Menghapus kendaraan: ' . $kendaraan->kode_unik,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        $kendaraan->delete();

        return redirect()->route('admin.kendaraan.index')->with('success', 'Kendaraan berhasil dihapus!');
    }
}
