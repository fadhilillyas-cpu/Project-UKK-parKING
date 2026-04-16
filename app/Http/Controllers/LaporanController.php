<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::today()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->input('tanggal_akhir', Carbon::today()->toDateString());

        $transaksis = Transaksi::with(['kendaraan', 'area', 'tarif', 'user'])
            ->where('status', 'keluar')
            ->whereDate('waktu_masuk', '>=', $tanggalMulai)
            ->whereDate('waktu_masuk', '<=', $tanggalAkhir)
            ->latest('waktu_keluar')
            ->get();

        $totalPendapatan = $transaksis->sum('biaya_total');
        $totalTransaksi = $transaksis->count();

        return view('pemilik.laporan.index', compact(
            'transaksis',
            'totalPendapatan',
            'totalTransaksi',
            'tanggalMulai',
            'tanggalAkhir'
        ));
    }
}
