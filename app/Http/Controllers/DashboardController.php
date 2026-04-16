<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AreaParkir;
use App\Models\Kendaraan;
use App\Models\Transaksi;
use App\Models\Gerbang;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $data = [];

        // Ambil riwayat 5 transaksi terakhir untuk semua role agar tabel terisi
        $data['recentTransactions'] = Transaksi::with(['kendaraan', 'area'])
            ->orderBy('waktu_masuk', 'desc')
            ->limit(5)
            ->get();

        // Siapkan data grafik 7 hari terakhir
        $chartLabels = [];
        $chartKendaraan = [];
        $chartPendapatan = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $chartLabels[] = $date->translatedFormat('d M');
            
            $kendaraanHarian = Transaksi::whereDate('waktu_masuk', $date)->count();
            $pendapatanHarian = Transaksi::whereDate('waktu_keluar', $date)
                ->where('status', 'keluar')
                ->sum('biaya_total');

            $chartKendaraan[] = $kendaraanHarian;
            $chartPendapatan[] = $pendapatanHarian;
        }

        $data['chartData'] = [
            'labels' => $chartLabels,
            'kendaraan' => $chartKendaraan,
            'pendapatan' => $chartPendapatan,
        ];

        // Hitung persentase kapasitas parkir untuk grafik Doughnut
        $totalKapasitas = AreaParkir::sum('kapasitas') ?: 1; 
        $terisi = Transaksi::where('status', 'masuk')->count();
        $persentaseTerisi = round(($terisi / $totalKapasitas) * 100);

        $data['doughnutData'] = [
            'terisi' => $terisi,
            'kosong' => max(0, $totalKapasitas - $terisi),
            'persentase' => $persentaseTerisi,
            'kapasitas' => $totalKapasitas
        ];

        if ($user->role === 'admin') {
            $data['totalUser'] = User::count();
            $data['totalArea'] = AreaParkir::count();
            $data['totalKendaraan'] = Kendaraan::count();
            $data['areaTersedia'] = AreaParkir::where('status', 'tersedia')->count();
            
            // Server load pseudo-calculation based on active session/memory usage
            // Since we can't reliably read hardware load on shared hosting, 
            // we use the percentage of active parking spots to simulate transactional "load"
            $data['serverLoad'] = min(100, max(1, round(($terisi / max(1, $totalKapasitas)) * 100)));
        }

        if ($user->role === 'petugas') {
            $data['masukHariIni'] = Transaksi::whereDate('waktu_masuk', Carbon::today())
                ->where('status', 'masuk')
                ->count();
            $data['keluarHariIni'] = Transaksi::whereDate('waktu_keluar', Carbon::today())
                ->where('status', 'keluar')
                ->count();
            $data['totalDiparkir'] = Transaksi::where('status', 'masuk')->count();
        }

        if ($user->role === 'pemilik') {
            $data['pendapatanHariIni'] = Transaksi::whereDate('waktu_keluar', Carbon::today())
                ->where('status', 'keluar')
                ->sum('biaya_total');
            $data['pendapatanBulanIni'] = Transaksi::whereMonth('waktu_keluar', Carbon::now()->month)
                ->whereYear('waktu_keluar', Carbon::now()->year)
                ->where('status', 'keluar')
                ->sum('biaya_total');
            $data['totalTransaksiSelesai'] = Transaksi::where('status', 'keluar')->count();
            
            // Calculate Estimation Target based on an assumed fixed target (e.g. 10.000.000)
            $assumedTarget = 10000000;
            $data['estTarget'] = min(100, round(($data['pendapatanBulanIni'] / $assumedTarget) * 100));
        }

        // Ambil status gerbang real untuk widget Operasional Gate
        $data['gerbangs'] = Gerbang::all();

        return view('dashboard', compact('data'));
    }
}
