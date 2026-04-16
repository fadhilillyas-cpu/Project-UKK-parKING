<?php

namespace App\Http\Controllers;

use App\Models\Tarif;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = Tarif::latest()->get();
        return view('admin.tarif.index', compact('tarifs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenis_kendaraan' => 'required|in:motor,mobil,lainnya',
            'tarif_per_jam' => 'required|numeric|min:0',
        ]);

        // Cek apakah tarif untuk jenis kendaraan ini sudah ada
        $existing = Tarif::where('jenis_kendaraan', $request->jenis_kendaraan)->first();
        if ($existing) {
            return redirect()->route('admin.tarif.index')->with('error', 'Tarif untuk jenis kendaraan ini sudah ada! Silakan edit yang sudah ada.');
        }

        Tarif::create([
            'jenis_kendaraan' => $request->jenis_kendaraan,
            'tarif_per_jam' => $request->tarif_per_jam,
        ]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Menambahkan tarif baru: ' . $request->jenis_kendaraan . ' - Rp ' . number_format($request->tarif_per_jam),
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $tarif = Tarif::findOrFail($id);

        $request->validate([
            'tarif_per_jam' => 'required|numeric|min:0',
        ]);

        $tarif->update([
            'tarif_per_jam' => $request->tarif_per_jam,
        ]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Mengubah tarif ' . $tarif->jenis_kendaraan . ' menjadi Rp ' . number_format($request->tarif_per_jam),
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $tarif = Tarif::findOrFail($id);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Menghapus tarif: ' . $tarif->jenis_kendaraan,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        $tarif->delete();

        return redirect()->route('admin.tarif.index')->with('success', 'Tarif berhasil dihapus!');
    }
}
