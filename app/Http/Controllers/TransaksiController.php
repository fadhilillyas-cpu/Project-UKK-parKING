<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\Tarif;
use App\Models\Gerbang;
use App\Models\Darurat;
use App\Models\Lockdown;
use App\Models\KehilanganTiket;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    // ============================
    // GATE CONTROL PANEL (Petugas)
    // ============================
    public function gateControl()
    {
        // Auto-close open gates
        $gates = Gerbang::all();
        foreach ($gates as $gate) {
            $gate->autoClose();
        }

        $gerbang = Gerbang::with('area')->get();
        $daruratBaru = Darurat::where('status', 'baru')->latest()->get();
        $transaksiAktif = Transaksi::with(['kendaraan', 'area'])->where('status', 'masuk')->latest()->get();
        $lockdown = Lockdown::getActiveLockdown();

        return view('petugas.kontrol.index', compact('gerbang', 'daruratBaru', 'transaksiAktif', 'lockdown'));
    }

    public function toggleGate(Request $request, $id)
    {
        if (Lockdown::isLockdownActive()) {
            return redirect()->route('petugas.kontrol')->with('error', 'SISTEM SEDANG LOCKDOWN. Gate tidak bisa dioperasikan!');
        }

        $gate = Gerbang::findOrFail($id);
        
        if ($gate->status === 'buka') {
            $gate->update(['status' => 'tutup', 'buka_hingga' => null]);
        } else {
            $gate->update(['status' => 'buka', 'buka_hingga' => null]); // Manual open, no auto close
        }

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Toggle manual Gerbang: ' . $gate->nama_gerbang . ' -> ' . strtoupper($gate->status),
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('petugas.kontrol')->with('success', $gate->nama_gerbang . ' sekarang ' . strtoupper($gate->status));
    }

    public function getGateStatus()
    {
        // Polling API for Real Time Updates
        $gates = Gerbang::all();
        foreach ($gates as $gate) {
            $gate->autoClose();
        }

        $lockdown = Lockdown::isLockdownActive();

        return response()->json([
            'lockdown' => $lockdown,
            'gates' => $gates->map(function ($g) {
                return [
                    'id' => $g->id_gerbang,
                    'status' => $g->status,
                    'countdown' => $g->buka_hingga ? Carbon::parse($g->buka_hingga)->diffInSeconds(now(), false) : null
                ];
            })
        ]);
    }

    // ============================
    // LOCKDOWN DARURAT
    // ============================
    public function aktivasiLockdown(Request $request)
    {
        $request->validate([
            'alasan' => 'required|string',
            'plat_kendaraan_hilang' => 'nullable|string'
        ]);

        // Aktifkan Lockdown
        Lockdown::create([
            'alasan' => $request->alasan,
            'plat_kendaraan_hilang' => strtoupper($request->plat_kendaraan_hilang),
            'status' => 'aktif',
            'diaktifkan_oleh' => auth()->user()->id_user,
        ]);

        // TUTUP SEMUA GATE
        Gerbang::query()->update(['status' => 'tutup', 'buka_hingga' => null]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => '!!! MENGAKTIFKAN LOCKDOWN DARURAT !!! Alasan: ' . $request->alasan,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('petugas.kontrol')->with('success', 'LOCKDOWN DIAKTIFKAN. SEMUA GERBANG DILUMPUHKAN.');
    }

    public function nonaktifkanLockdown(Request $request, $id)
    {
        $lockdown = Lockdown::findOrFail($id);
        $lockdown->update([
            'status' => 'selesai',
            'diselesaikan_oleh' => auth()->user()->id_user,
            'waktu_selesai' => now(),
        ]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Mencabut status Lockdown',
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('petugas.kontrol')->with('success', 'Lockdown dicabut. Gerbang beroperasi normal.');
    }

    // ============================
    // DARURAT
    // ============================
    public function handleDarurat(Request $request, $id)
    {
        $darurat = Darurat::findOrFail($id);
        $darurat->update([
            'status' => 'ditangani',
            'ditangani_oleh' => auth()->user()->id_user,
        ]);

        return redirect()->route('petugas.kontrol')->with('success', 'Panggilan darurat ditangani.');
    }

    public function getDaruratNotif()
    {
        $darurat = Darurat::where('status', 'baru')->latest()->get();
        return response()->json([
            'count' => $darurat->count(),
            'items' => $darurat->map(function ($d) {
                return [
                    'id' => $d->id_darurat,
                    'lokasi' => $d->lokasi,
                    'pesan' => $d->pesan ?? 'Tidak ada pesan',
                    'waktu' => $d->created_at->diffForHumans(),
                ];
            }),
        ]);
    }

    // ============================
    // SOP KEHILANGAN TIKET
    // ============================
    public function kehilanganTiket()
    {
        return view('petugas.kehilangan.index');
    }

    public function cariByPlat(Request $request)
    {
        $request->validate(['plat_nomor' => 'required|string']);
        
        $plat = strtoupper(preg_replace('/[^A-Z0-9]/', '', $request->plat_nomor));
        
        // Cari kendaraan dengan plat LIKE dan berstatus masuk, abaikan spasi & strip
        $kendaraan = Kendaraan::whereRaw("REPLACE(REPLACE(plat_nomor, ' ', ''), '-', '') LIKE ?", ["%{$plat}%"])->pluck('id_kendaraan');
        
        $transaksi = Transaksi::with(['kendaraan', 'area', 'tarif'])
            ->whereIn('id_kendaraan', $kendaraan)
            ->where('status', 'masuk')
            ->get();

        if ($transaksi->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'Kendaraan tidak ditemukan di area parkir.']);
        }

        return response()->json([
            'success' => true,
            'items' => $transaksi->map(function ($t) {
                $durasiJam = max(1, (int) ceil(Carbon::parse($t->waktu_masuk)->diffInMinutes(now()) / 60));
                return [
                    'id' => $t->id_parkir,
                    'plat_nomor' => $t->kendaraan->plat_nomor,
                    'foto' => $t->kendaraan->foto_kendaraan,
                    'waktu_masuk' => Carbon::parse($t->waktu_masuk)->format('d-m-Y H:i'),
                    'area' => $t->area->nama_area,
                    'durasi' => $durasiJam,
                    'estimasi' => ($durasiJam * $t->tarif->tarif_per_jam) + 50000 // Tarif + Denda 50k
                ];
            })
        ]);
    }

    public function prosesKehilangan(Request $request, $id)
    {
        if (Lockdown::isLockdownActive()) {
            return redirect()->route('petugas.kehilangan')->with('error', 'SISTEM LOCKDOWN. Tidak dapat memproses transaksi!');
        }

        $transaksi = Transaksi::with(['kendaraan', 'tarif', 'area'])->findOrFail($id);

        if ($transaksi->status === 'keluar') {
            return redirect()->route('petugas.kehilangan')->with('error', 'Transaksi ini sudah selesai!');
        }

        $request->validate([
            'nama_pelapor' => 'required|string|max:100',
            'no_identitas' => 'required|string|max:50',
            'no_stnk' => 'required|string|max:50',
            'foto_stnk' => 'required|string',
            'foto_ktp' => 'required|string',
        ]);

        $waktuKeluar = now();
        $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);
        $durasiJam = max(1, (int) ceil($waktuMasuk->diffInMinutes($waktuKeluar) / 60));
        
        $denda = 50000;
        $biayaTotal = ($durasiJam * $transaksi->tarif->tarif_per_jam) + $denda;

        // Simpan log kehilangan
        KehilanganTiket::create([
            'id_transaksi' => $transaksi->id_parkir,
            'nama_pelapor' => $request->nama_pelapor,
            'no_identitas' => $request->no_identitas,
            'no_stnk' => $request->no_stnk,
            'foto_stnk' => $request->foto_stnk,
            'foto_ktp' => $request->foto_ktp,
            'keterangan' => $request->keterangan,
            'denda' => $denda,
            'id_petugas' => auth()->user()->id_user,
        ]);

        // Selesaikan Transaksi
        $transaksi->update([
            'waktu_keluar' => $waktuKeluar,
            'durasi_jam' => $durasiJam,
            'biaya_total' => $biayaTotal,
            'denda' => $denda,
            'status' => 'keluar',
        ]);

        $area = $transaksi->area;
        $area->decrement('terisi');
        if ($area->terisi < $area->kapasitas) {
            $area->update(['status' => 'tersedia']);
        }

        // Buka gate keluar acak (atau semua yang tipenya keluar) selama 5s untuk memberi jalan pelapor
        Gerbang::where('tipe', 'keluar')->update([
            'status' => 'buka',
            'buka_hingga' => now()->addSeconds(5)
        ]);

        LogAktivitas::create([
            'id_user' => auth()->user()->id_user,
            'aktivitas' => 'Proses Kehilangan Tiket (' . $request->nama_pelapor . '). Plat: ' . $transaksi->kendaraan->plat_nomor,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('petugas.kehilangan')->with('success', 'Tiket Hilang Diproses. Pelanggan didenda Rp 50.000. Portal keluar dibuka selama 5 detik.');
    }

    // ============================
    // STRUK PETUGAS (Legacy support)
    // ============================
    public function struk($id)
    {
        $transaksi = Transaksi::with(['kendaraan', 'area', 'tarif', 'user'])->findOrFail($id);
        return view('petugas.struk', compact('transaksi'));
    }
}
