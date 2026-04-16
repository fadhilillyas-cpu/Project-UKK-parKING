<?php

namespace App\Http\Controllers;

use App\Models\AreaParkir;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;

class AreaParkirController extends Controller
{
    public function index()
    {
        $areas = AreaParkir::latest()->get();
        return view('admin.area.index', compact('areas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_area' => 'required|string|max:50',
            'kapasitas' => 'required|integer|min:1',
        ]);

        AreaParkir::create([
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas,
            'terisi' => 0,
            'status' => 'tersedia',
        ]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Menambahkan area parkir baru: ' . $request->nama_area,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area parkir baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $area = AreaParkir::findOrFail($id);

        $request->validate([
            'nama_area' => 'required|string|max:50',
            'kapasitas' => 'required|integer|min:1',
        ]);

        $area->update([
            'nama_area' => $request->nama_area,
            'kapasitas' => $request->kapasitas,
        ]);

        // Auto-update status
        if ($area->terisi >= $area->kapasitas) {
            $area->update(['status' => 'penuh']);
        } else {
            $area->update(['status' => 'tersedia']);
        }

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Mengubah area parkir: ' . $area->nama_area,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil diperbarui!');
    }

    public function destroy(Request $request, $id)
    {
        $area = AreaParkir::findOrFail($id);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Menghapus area parkir: ' . $area->nama_area,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        $area->delete();

        return redirect()->route('admin.area.index')->with('success', 'Area parkir berhasil dihapus!');
    }
}