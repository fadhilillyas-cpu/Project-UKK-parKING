@extends('layouts.app')
@section('title', 'Laporan Finansial')
@section('content')
<div class="px-8 py-6 h-full flex flex-col">
    <!-- Header Minimalis -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-xs uppercase tracking-widest text-gray-500 font-bold mb-1">CFO / Manajemen</h2>
            <h1 class="text-3xl text-slate-800 dark:text-white font-black">Audit Transaksi Masuk</h1>
        </div>
    </div>

    <!-- Filter Bar (Minimalist) -->
    <div class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter mb-8 flex items-center justify-between p-4 px-6 relative overflow-hidden">
        <form action="{{ route('pemilik.laporan') }}" method="GET" class="flex flex-wrap items-center gap-6 w-full">
            <div class="flex items-center gap-4">
                <span class="text-[10px] uppercase font-bold text-gray-500 tracking-wider">Persempit Waktu</span>
                <div class="flex items-center gap-2 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] px-3 py-1.5 rounded-lg focus-within:border-brand transition-colors">
                    <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="bg-transparent text-sm text-slate-800 dark:text-white font-mono focus:outline-none placeholder-gray-600 appearance-none">
                    <span class="text-gray-500 text-xs">/</span>
                    <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="bg-transparent text-sm text-slate-800 dark:text-white font-mono focus:outline-none placeholder-gray-600 appearance-none">
                </div>
            </div>
            <button type="submit" class="bg-brand text-white font-bold uppercase tracking-widest text-[10px] px-6 py-2.5 rounded-lg hover:bg-brand-dark transition-colors shadow-[0_0_10px_rgba(37,99,235,0.3)]">
                Proses Filter
            </button>
        </form>
    </div>

    <!-- Widget Ringkasan (Mirip Kartu Dwison) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-slate-50 dark:bg-[#121212] rounded-2xl p-6 border border-slate-200 dark:border-[#2a2a2a] relative overflow-hidden group">
            <h4 class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mb-2 z-10 relative">Pendapatan Kotor</h4>
            <p class="text-3xl font-black text-brand tracking-tight z-10 relative">Rp {{ number_format($totalPendapatan) }}</p>
            <div class="absolute right-0 top-0 h-full w-24 bg-gradient-to-l from-brand/10 to-transparent pointer-events-none transition-transform group-hover:scale-125"></div>
        </div>
        <div class="bg-slate-50 dark:bg-[#121212] rounded-2xl p-6 border border-slate-200 dark:border-[#2a2a2a]">
            <h4 class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mb-2">Volume Kendaraan</h4>
            <p class="text-3xl font-black text-slate-800 dark:text-white tracking-tight">{{ $totalTransaksi }} <span class="text-sm font-normal text-gray-600 uppercase">Unit</span></p>
        </div>
        <div class="bg-slate-50 dark:bg-[#121212] rounded-2xl p-6 border border-slate-200 dark:border-[#2a2a2a]">
            <h4 class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mb-2">Periode Terpilih</h4>
            <p class="text-sm font-bold text-slate-600 dark:text-gray-300 mt-2">{{ \Carbon\Carbon::parse($tanggalMulai)->format('d M y') }} — {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M y') }}</p>
        </div>
    </div>

    <!-- Tabel Buku Besar Minimalis -->
    <div class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter flex-1 flex flex-col">
        <div class="p-5 border-b border-slate-200 dark:border-[#2a2a2a]">
            <h3 class="text-sm font-semibold text-slate-800 dark:text-white">Lembaran Log Finansial</h3>
        </div>
        <div class="overflow-x-auto flex-1">
            <table class="w-full text-left border-collapse border-spacing-0">
                <thead>
                    <tr class="text-[9px] uppercase tracking-widest text-gray-500 bg-slate-50 dark:bg-[#161616]">
                        <th class="p-4 pl-6 border-b border-slate-200 dark:border-[#2a2a2a] font-bold">No</th>
                        <th class="p-4 border-b border-slate-200 dark:border-[#2a2a2a] font-bold">Digital Ident / Tiket</th>
                        <th class="p-4 border-b border-slate-200 dark:border-[#2a2a2a] font-bold">Deskripsi</th>
                        <th class="p-4 border-b border-slate-200 dark:border-[#2a2a2a] font-bold">Timing Interval</th>
                        <th class="p-4 border-b border-slate-200 dark:border-[#2a2a2a] font-bold text-center">Durasi Total</th>
                        <th class="p-4 pr-6 border-b border-slate-200 dark:border-[#2a2a2a] text-right font-bold w-1/6">Net. Profit</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $i => $t)
                        <tr class="hover:bg-slate-50 dark:hover:bg-[#1a1a1c] transition-colors group text-xs text-slate-500 dark:text-gray-400">
                            <td class="p-4 pl-6 border-b border-slate-200 dark:border-[#2a2a2a]/30">{{ $i + 1 }}</td>
                            <td class="p-4 border-b border-slate-200 dark:border-[#2a2a2a]/30">
                                <span class="font-mono text-brand font-bold opacity-80">{{ $t->kendaraan->kode_unik }}</span>
                            </td>
                            <td class="p-4 border-b border-slate-200 dark:border-[#2a2a2a]/30">
                                <span class="uppercase font-bold text-slate-800 dark:text-white block mb-0.5">{{ $t->kendaraan->jenis_kendaraan }}</span>
                                <span class="text-[9px]">{{ $t->area->nama_area }}</span>
                            </td>
                            <td class="p-4 border-b border-slate-200 dark:border-[#2a2a2a]/30 font-mono text-[10px]">
                                {{ $t->waktu_masuk->format('d/m H:i') }} <span class="mx-1 text-gray-600">→</span> {{ $t->waktu_keluar->format('d/m H:i') }}
                            </td>
                            <td class="p-4 border-b border-slate-200 dark:border-[#2a2a2a]/30 text-center">
                                <span class="bg-slate-50 dark:bg-[#121212] px-2 py-1 rounded border border-slate-200 dark:border-[#333] font-mono font-bold">{{ $t->durasi_jam }}H</span>
                            </td>
                            <td class="p-4 pr-6 border-b border-slate-200 dark:border-[#2a2a2a]/30 text-right">
                                <span class="font-black text-slate-800 dark:text-white text-sm tracking-widest group-hover:text-brand transition-colors">Rp {{ number_format($t->biaya_total) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-20 text-center text-[10px] text-gray-500 font-mono uppercase tracking-widest">
                                - Nol Transaksi di Periode Terpilih -
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if($transaksis->count() > 0)
                <tfoot>
                    <tr class="bg-slate-100 dark:bg-[#121212]">
                        <td colspan="5" class="p-6 text-right font-bold text-gray-500 uppercase tracking-widest text-xs">Total Pembukuan Layar</td>
                        <td class="p-6 text-right font-black text-brand text-lg border-l border-slate-200 dark:border-[#2a2a2a] tracking-widest">Rp {{ number_format($totalPendapatan) }}</td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection
