<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\Tarif;
use App\Models\AreaParkir;
use App\Models\Gerbang;
use App\Models\Darurat;
use App\Models\LogAktivitas;
use App\Models\User;
use App\Models\Lockdown;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class KioskController extends Controller
{
    private function getGateUser()
    {
        $user = Auth::user();
        if (!$user || !$user->isGate() || !$user->gerbang) {
            abort(403, 'Akses ditolak. Layar ini khusus untuk akun Gate.');
        }
        return $user;
    }

    // ============================
    // KIOSK MASUK
    // ============================
    public function masuk()
    {
        $user = $this->getGateUser();
        $gerbang = $user->gerbang;
        
        if ($gerbang->tipe !== 'masuk') {
            abort(403, 'Salah penempatan layar. Ini gate keluar.');
        }

        $lockdown = Lockdown::getActiveLockdown();
        $tarif = Tarif::where('jenis_kendaraan', $gerbang->jenis_kendaraan)->first();

        return view('kiosk.masuk', compact('gerbang', 'lockdown', 'tarif'));
    }

    public function prosesMasuk(Request $request)
    {
        $user = $this->getGateUser();
        $gerbang = $user->gerbang;

        if (Lockdown::isLockdownActive()) {
            return redirect()->route('kiosk.masuk')->with('error', 'SISTEM LOCKDOWN. Hubungi petugas!');
        }

        $request->validate([
            'plat_nomor' => 'required|string|max:15',
            'foto_kendaraan' => 'nullable|string',
        ]);

        $area = $gerbang->area;
        if ($area->status === 'penuh') {
            return redirect()->route('kiosk.masuk')->with('error', 'Maaf, area / blok ini sedang penuh!');
        }

        $tarif = Tarif::where('jenis_kendaraan', $gerbang->jenis_kendaraan)->first();
        if (!$tarif) {
            return redirect()->route('kiosk.masuk')->with('error', 'Tarif belum dikonfigurasi.');
        }

        $kode_unik = 'PRK-' . strtoupper(Str::random(7));

        $kendaraan = Kendaraan::create([
            'kode_unik' => $kode_unik,
            'plat_nomor' => strtoupper($request->plat_nomor),
            'foto_kendaraan' => $request->foto_kendaraan ?? '-',
            'jenis_kendaraan' => $gerbang->jenis_kendaraan, // Dari tipe gerbang
            'warna' => '-',
            'pemilik' => '-',
            'id_user' => $user->id_user,
        ]);

        $transaksi = Transaksi::create([
            'id_kendaraan' => $kendaraan->id_kendaraan,
            'waktu_masuk' => now(),
            'id_tarif' => $tarif->id_tarif,
            'status' => 'masuk',
            'token_download' => Str::random(40),
            'id_user' => $user->id_user,
            'id_area' => $area->id_area,
        ]);

        $area->increment('terisi');
        if ($area->terisi >= $area->kapasitas) {
            $area->update(['status' => 'penuh']);
        }

        // Buka portal 10 detik
        $gerbang->update([
            'status' => 'buka',
            'buka_hingga' => now()->addSeconds(10)
        ]);

        LogAktivitas::create([
            'id_user' => $user->id_user,
            'aktivitas' => '[KIOSK] Entri kendaraan: ' . $kode_unik . ' | Plat: ' . $kendaraan->plat_nomor,
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('kiosk.masuk.tiket', [
            'id' => $transaksi->id_parkir,
            'tipe' => 'digital'
        ]);
    }

    public function tiketMasuk(Request $request, $id)
    {
        $tipe = $request->query('tipe', 'digital');
        $transaksi = Transaksi::with(['kendaraan', 'area'])->findOrFail($id);
        
        $gerbang = Auth::user()->gerbang ?? null; // To handle UI state 
        
        return view('petugas.masuk.tiket', compact('transaksi', 'tipe', 'gerbang'));
    }

    // ============================
    // KIOSK KELUAR
    // ============================
    public function keluar()
    {
        $user = $this->getGateUser();
        $gerbang = $user->gerbang;
        
        if ($gerbang->tipe !== 'keluar') {
            abort(403, 'Salah penempatan layar. Ini gate masuk.');
        }

        $lockdown = Lockdown::getActiveLockdown();
        return view('kiosk.keluar', compact('gerbang', 'lockdown'));
    }

    public function cariTiket(Request $request)
    {
        if (Lockdown::isLockdownActive()) {
            return response()->json(['success' => false, 'message' => 'SISTEM LOCKDOWN']);
        }

        $kode = $request->kode_unik;

        if (strpos($kode, '/tiket/') !== false) {
            $pathParts = explode('/tiket/', $kode);
            $token = end($pathParts);
            $transaksi = Transaksi::with(['tarif', 'area', 'kendaraan'])->where('token_download', $token)->where('status', 'masuk')->first();
        } else {
            $kendaraan = Kendaraan::where('kode_unik', $kode)->first();
            if ($kendaraan) {
                $transaksi = Transaksi::with(['tarif', 'area', 'kendaraan'])->where('id_kendaraan', $kendaraan->id_kendaraan)->where('status', 'masuk')->first();
            } else {
                $transaksi = null;
            }
        }

        if (!$transaksi) {
            return response()->json(['success' => false, 'message' => 'Tiket tidak valid/ditemukan.']);
        }

        $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);
        $durasiJam = max(1, (int) ceil($waktuMasuk->diffInMinutes(now()) / 60));
        $estimasi = $durasiJam * $transaksi->tarif->tarif_per_jam;

        return response()->json([
            'success' => true,
            'transaksi_id' => $transaksi->id_parkir,
            'kode_unik' => $transaksi->kendaraan->kode_unik,
            'plat_nomor' => $transaksi->kendaraan->plat_nomor,
            'jenis' => $transaksi->kendaraan->jenis_kendaraan,
            'area' => $transaksi->area->nama_area,
            'waktu_masuk' => $waktuMasuk->format('d/m/Y H:i'),
            'durasi' => $durasiJam . ' jam',
            'estimasi' => 'Rp ' . number_format($estimasi),
            'estimasi_raw' => $estimasi,
        ]);
    }

    public function prosesKeluar(Request $request, $id)
    {
        if (Lockdown::isLockdownActive()) {
            return response()->json(['success' => false, 'message' => 'SISTEM LOCKDOWN']);
        }

        $user = $this->getGateUser();
        $gerbang = $user->gerbang;
        
        $transaksi = Transaksi::with(['kendaraan', 'tarif', 'area'])->findOrFail($id);

        if ($transaksi->status === 'keluar') {
            return response()->json(['success' => false, 'message' => 'Transaksi sudah selesai.']);
        }

        $waktuKeluar = now();
        $waktuMasuk = Carbon::parse($transaksi->waktu_masuk);
        $durasiJam = max(1, (int) ceil($waktuMasuk->diffInMinutes($waktuKeluar) / 60));
        $biayaTotal = $durasiJam * $transaksi->tarif->tarif_per_jam;

        $transaksi->update([
            'waktu_keluar' => $waktuKeluar,
            'durasi_jam' => $durasiJam,
            'biaya_total' => $biayaTotal,
            'status' => 'keluar',
        ]);

        $area = $transaksi->area;
        $area->decrement('terisi');
        if ($area->terisi < $area->kapasitas) {
            $area->update(['status' => 'tersedia']);
        }

        $gerbang->update([
            'status' => 'buka',
            'buka_hingga' => now()->addSeconds(5)
        ]);

        LogAktivitas::create([
            'id_user' => $user->id_user,
            'aktivitas' => '[KIOSK] Keluar: ' . $transaksi->kendaraan->kode_unik . ' | Biaya: Rp ' . number_format($biayaTotal),
            'waktu' => now(),
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil! Portal terbuka selama 5 detik.',
            'biaya' => 'Rp ' . number_format($biayaTotal),
        ]);
    }

    // ============================
    // DARURAT
    // ============================
    public function darurat(Request $request)
    {
        $user = $this->getGateUser();
        $gerbang = $user->gerbang;

        Darurat::create([
            'lokasi' => 'Gerbang: ' . $gerbang->nama_gerbang,
            'pesan' => 'Panggilan Bantuan dari Layar Kiosk',
            'status' => 'baru',
        ]);

        return response()->json(['success' => true, 'message' => 'Petugas telah dipanggil.']);
    }
}
