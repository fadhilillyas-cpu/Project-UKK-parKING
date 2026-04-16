@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<div class="px-8 py-6 h-full flex flex-col">

    <!-- Top Navigation Bar (Inner) -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3 text-slate-500 dark:text-gray-400 text-sm">
            <span><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zM9 9a1 1 0 112 0v4a1 1 0 11-2 0V9zm1-5a1 1 0 110 2 1 1 0 010-2z"></path></svg></span>
            <span>Beranda</span>
            <span>/</span>
            <span class="text-slate-800 dark:text-white font-medium">Ringkasan</span>
        </div>
        <div class="flex items-center gap-4 text-slate-500 dark:text-gray-400">
            <button onclick="window.location.reload()" title="Refresh Data" class="hover:text-slate-800 dark:text-white transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg></button>
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" title="Logout Cepat" class="hover:text-red-500 transition"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></button>
            </form>
        </div>
    </div>

    <!-- Main Grid Layout -->
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <!-- Center/Left Content (Span 3) -->
        <div class="lg:col-span-3 space-y-6">
            
            <!-- Quick Stats Row -->
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-medium text-slate-800 dark:text-white">Ringkasan Sistem</h2>
                <div class="text-xs text-gray-500 bg-slate-100 dark:bg-dark-lighter px-3 py-1.5 rounded-md border border-slate-200 dark:border-[#2a2a2a] uppercase tracking-widest font-bold">Live Hari Ini</div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @if(auth()->user()->role === 'admin')
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">TOTAL PENGGUNA</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">{{ $data['totalUser'] ?? 0 }} <span class="text-sm font-normal text-gray-500">Akun</span></h3>
                    <p class="text-brand text-[10px] uppercase"><span class="mr-1">&#8599;</span> Akses Aktif</p>
                </div>
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">TOTAL AREA</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">{{ $data['totalArea'] ?? 0 }} <span class="text-sm font-normal text-gray-500">Lokasi</span></h3>
                    <p class="text-brand text-[10px] uppercase"><span class="mr-1">&#8599;</span> Tersedia: {{ $data['areaTersedia'] ?? 0 }}</p>
                </div>
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">TOTAL KENDARAAN</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">{{ $data['totalKendaraan'] ?? 0 }}</h3>
                    <p class="text-brand text-[10px] uppercase"><span class="mr-1">&#8599;</span> Terdaftar di Basis Data</p>
                </div>
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter flex justify-between items-center">
                    <div>
                        <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">LOAD SISTEM</p>
                        <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-1">{{ $data['serverLoad'] ?? 0 }}%</h3>
                        <p class="text-gray-500 text-[10px] uppercase">Penggunaan Resources</p>
                    </div>
                </div>
                @elseif(auth()->user()->role === 'petugas')
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">MASUK HARI INI</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">{{ $data['masukHariIni'] ?? 0 }}</h3>
                    <p class="text-brand text-[10px] uppercase"><span class="mr-1">&#8599;</span> Trafik Unit</p>
                </div>
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">KELUAR HARI INI</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">{{ $data['keluarHariIni'] ?? 0 }}</h3>
                    <p class="text-[10px] text-slate-500 dark:text-gray-400 uppercase"><span class="mr-1">&#8600;</span> Selesai Parkir</p>
                </div>
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">KENDARAAN TERPARKIR</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">{{ $data['totalDiparkir'] ?? 0 }}</h3>
                    <p class="text-brand text-[10px] uppercase"><span class="mr-1">&#8599;</span> Status In-Area</p>
                </div>
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">GATE SYSTEM</p>
                    <h3 class="text-2xl font-bold text-brand mb-2">ON</h3>
                    <p class="text-[10px] text-slate-500 dark:text-gray-400 uppercase">Scanner Aktif</p>
                </div>
                @elseif(auth()->user()->role === 'pemilik')
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">PENDAPATAN HARI INI</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">Rp {{ number_format($data['pendapatanHariIni'] ?? 0) }}</h3>
                    <p class="text-brand text-[10px] uppercase"><span class="mr-1">&#8599;</span> Real-time</p>
                </div>
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">PENDAPATAN BULAN INI</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">Rp {{ number_format($data['pendapatanBulanIni'] ?? 0) }}</h3>
                    <p class="text-brand text-[10px] uppercase"><span class="mr-1">&#8599;</span> Akumulasi Bulanan</p>
                </div>
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">TRANSAKSI SELESAI</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">{{ $data['totalTransaksiSelesai'] ?? 0 }}</h3>
                    <p class="text-[10px] text-slate-500 dark:text-gray-400 uppercase"><span class="mr-1">&#8594;</span> Unit Keluar</p>
                </div>
                <div class="bg-white dark:bg-dark-panel p-5 rounded-2xl border border-slate-200 dark:border-dark-lighter">
                    <p class="text-xs text-slate-500 dark:text-gray-400 font-medium tracking-wide mb-1">EST. TARGET</p>
                    <h3 class="text-2xl font-bold text-slate-800 dark:text-white mb-2">{{ $data['estTarget'] ?? 0 }}%</h3>
                    <p class="text-brand text-[10px] uppercase">Bulan Ini (Terhadap Rp 10 Juta)</p>
                </div>
                @endif
            </div>

            <!-- Dashboard Analytics Middle Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Doughnut Chart (Kapasitas Parkir) -->
                <div class="bg-white dark:bg-dark-panel p-6 rounded-2xl border border-slate-200 dark:border-dark-lighter col-span-1">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-[15px] font-semibold text-slate-700 dark:text-gray-200">Kapasitas Area</h3>
                        <span class="text-gray-500"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path></svg></span>
                    </div>
                    <div class="relative flex justify-center items-center h-40 mb-4">
                        <canvas id="kapasitasChart"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-xl font-bold text-slate-800 dark:text-white">{{ $data['doughnutData']['terisi'] ?? 0 }}</span>
                            <span class="text-[10px] text-slate-500 dark:text-gray-400">Terisi</span>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-2">
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-2 h-2 rounded-full bg-brand"></div>
                                <span class="text-[11px] text-slate-500 dark:text-gray-400">Terisi</span>
                            </div>
                            <span class="text-sm font-semibold text-slate-800 dark:text-white ml-4">{{ $data['doughnutData']['terisi'] ?? 0 }} Unit</span>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <div class="w-2 h-2 rounded-full bg-slate-100 dark:bg-dark-lighter"></div>
                                <span class="text-[11px] text-slate-500 dark:text-gray-400">Kosong</span>
                            </div>
                            <span class="text-sm font-semibold text-slate-800 dark:text-white ml-4">{{ $data['doughnutData']['kosong'] ?? 0 }} Unit</span>
                        </div>
                    </div>
                </div>

                <!-- Line Chart (Pendapatan/Aktivitas) -->
                <div class="bg-white dark:bg-dark-panel p-6 rounded-2xl border border-slate-200 dark:border-dark-lighter col-span-2 flex flex-col">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-[15px] font-semibold text-slate-700 dark:text-gray-200 mb-1">Tren Aktivitas Terakhir</h3>
                            <p class="text-xs text-gray-500">Metrik 7 Hari</p>
                        </div>
                        <h3 class="text-xl font-bold text-brand">{{ auth()->user()->role === 'pemilik' ? 'Rp '.number_format(array_sum($data['chartData']['pendapatan'] ?? [])) : array_sum($data['chartData']['kendaraan'] ?? []).' Unit' }}</h3>
                    </div>
                    <div class="flex-1 w-full relative">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Bottom Section (Table & Widget) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- Table Riwayat Transaksi -->
                <div class="bg-white dark:bg-dark-panel p-6 rounded-2xl border border-slate-200 dark:border-dark-lighter col-span-2">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-[15px] font-semibold text-slate-700 dark:text-gray-200">Riwayat Kendaraan</h3>
                        <span class="text-gray-500"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path></svg></span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="text-[10px] text-gray-500 uppercase border-b border-slate-200 dark:border-[#2a2a2a]">
                                    <th class="pb-3 font-semibold w-1/3">Kendaraan</th>
                                    <th class="pb-3 font-semibold">Area</th>
                                    <th class="pb-3 font-semibold text-right">Status</th>
                                    <th class="pb-3 font-semibold text-right">Biaya</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data['recentTransactions'] ?? [] as $transaksi)
                                <tr class="border-b border-slate-200 dark:border-[#2a2a2a]/50 hover:bg-slate-50 dark:hover:bg-[#1a1a1c] transition-colors">
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-dark-lighter flex justify-center items-center text-xs font-bold text-slate-600 dark:text-gray-300">
                                                {{ substr($transaksi->kendaraan->plat_nomor ?? 'X', 0, 1) }}
                                            </div>
                                            <div>
                                                <p class="text-xs font-semibold text-slate-800 dark:text-white">{{ $transaksi->kendaraan->plat_nomor ?? '-' }}</p>
                                                <p class="text-[10px] text-gray-500">{{ $transaksi->waktu_masuk->format('d M, H:i') }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 text-xs text-slate-500 dark:text-gray-400">
                                        {{ $transaksi->area->nama_area ?? 'N/A' }}
                                    </td>
                                    <td class="py-4 text-right">
                                        @if($transaksi->status === 'masuk')
                                            <span class="inline-block px-2 py-1 bg-yellow-500/10 text-yellow-500 text-[10px] font-bold rounded-md">MASUK</span>
                                        @else
                                            <span class="inline-block px-2 py-1 bg-brand/10 text-brand text-[10px] font-bold rounded-md">KELUAR</span>
                                        @endif
                                    </td>
                                    <td class="py-4 text-xs font-semibold text-slate-800 dark:text-white text-right">
                                        {{ $transaksi->biaya_total > 0 ? 'Rp '.number_format($transaksi->biaya_total) : '-' }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center text-xs text-gray-500">Belum ada data transaksi.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Action Widget -->
                <div class="bg-gradient-to-br from-brand-dark to-brand p-6 rounded-2xl shadow-[0_0_20px_rgba(37,99,235,0.3)] flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 mb-6">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            <span class="text-xs font-bold text-white uppercase tracking-wider">Aksi Cepat</span>
                        </div>
                        <h3 class="text-3xl font-black text-white mb-2 opacity-90">Pemantauan Maksimal</h3>
                        <p class="text-white/70 text-xs font-medium mt-3">Sistem terintegrasi untuk melihat lalu-lintas parkir dan meminimalisir kesalahan pelaporan uang.</p>
                    </div>
                    <a href="{{ auth()->user()->role === 'pemilik' ? route('pemilik.laporan') : (auth()->user()->role === 'admin' ? route('admin.log.index') : route('petugas.kontrol')) }}" class="mt-8 block text-center w-full bg-slate-900 text-white font-bold text-sm py-3 px-4 rounded-xl shadow-lg transition-colors">
                        Laporan Terperinci
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Content (Span 1) - Notifications & Activities -->
        <div class="lg:col-span-1 space-y-6 flex flex-col">
            
            <div class="bg-white dark:bg-dark-panel p-6 rounded-2xl border border-slate-200 dark:border-dark-lighter flex-1">
                <h3 class="text-[14px] font-bold text-slate-700 dark:text-gray-200 mb-6 uppercase tracking-wider">Notifikasi Panel</h3>
                
                <div class="space-y-5">
                    @forelse(array_slice($data['recentTransactions']->toArray() ?? [], 0, 3) as $log)
                    <div class="flex gap-4">
                        <div class="mt-1">
                            <div class="w-2 h-2 rounded-full {{ $log['status'] === 'masuk' ? 'bg-yellow-500 shadow-[0_0_8px_rgba(234,179,8,0.5)]' : 'bg-brand shadow-[0_0_8px_rgba(37,99,235,0.5)]' }}"></div>
                        </div>
                        <div>
                            <p class="text-xs text-slate-600 dark:text-gray-300 font-medium">Kendaraan {{ $log['status'] }} <span class="text-slate-800 dark:text-white">{{ $log['kendaraan']['plat_nomor'] ?? '' }}</span></p>
                            <p class="text-[10px] text-gray-500 mt-1">{{ \Carbon\Carbon::parse($log['waktu_masuk'])->diffForHumans() }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-xs text-gray-500 text-center py-4">Tidak ada log notifikasi</div>
                    @endforelse
                </div>

                <div class="my-6 border-b border-slate-200 dark:border-[#2a2a2a]"></div>

                <h3 class="text-[14px] font-bold text-slate-700 dark:text-gray-200 mb-6 uppercase tracking-wider">Operasional Gate</h3>
                <ul class="space-y-4">
                    @foreach($data['gerbangs'] ?? [] as $gerbang)
                    <li class="flex items-center justify-between group cursor-pointer hover:bg-slate-100 dark:bg-dark-lighter p-2 -mx-2 rounded-xl transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full border flex justify-center items-center {{ $gerbang->status === 'buka' ? 'bg-emerald-500/20 text-emerald-500 border-emerald-500/30' : 'bg-red-500/20 text-red-500 border-red-500/30' }}">
                                <span class="text-[10px] font-bold">{{ strtoupper(substr($gerbang->nama_gerbang ?? 'G', 0, 1)) }}</span>
                            </div>
                            <span class="text-xs text-slate-600 dark:text-gray-300 font-medium">{{ $gerbang->nama_gerbang }}</span>
                        </div>
                        <span class="text-[10px] font-bold px-2 py-0.5 rounded {{ $gerbang->status === 'buka' ? 'text-emerald-500 bg-emerald-500/10' : 'text-red-500 bg-red-500/10' }}">
                            {{ strtoupper($gerbang->status) }}
                        </span>
                    </li>
                    @endforeach
                </ul>

                <div class="mt-8 relative">
                    <div class="absolute inset-0 bg-gradient-to-t from-dark-panel to-transparent pointer-events-none"></div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    Chart.defaults.color = '#737373';
    Chart.defaults.font.family = "'Inter', sans-serif";

    // 1. Doughnut Chart
    const ctxDoughnut = document.getElementById('kapasitasChart').getContext('2d');
    new Chart(ctxDoughnut, {
        type: 'doughnut',
        data: {
            labels: ['Terisi', 'Kosong'],
            datasets: [{
                data: [{{ $data['doughnutData']['terisi'] ?? 0 }}, {{ $data['doughnutData']['kosong'] ?? 1 }}],
                backgroundColor: [
                    '#2563eb', // Neon
                    '#e2e8f0'  // Slate-200
                ],
                borderWidth: 0,
                cutout: '80%'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1e1e1e',
                    titleColor: '#fff',
                    bodyColor: '#2563eb',
                    borderColor: '#333',
                    borderWidth: 1
                }
            }
        }
    });

    // 2. Line Chart
    const ctxLine = document.getElementById('trendChart').getContext('2d');
    
    // Create gradient
    let gradient = ctxLine.createLinearGradient(0, 0, 0, 300);
    gradient.addColorStop(0, 'rgba(37, 99, 235, 0.4)');
    gradient.addColorStop(1, 'rgba(37, 99, 235, 0)');

    const isPemilik = '{{ auth()->user()->role }}' === 'pemilik';
    const chartDataValues = isPemilik 
        ? {!! json_encode($data['chartData']['pendapatan'] ?? []) !!} 
        : {!! json_encode($data['chartData']['kendaraan'] ?? []) !!};

    new Chart(ctxLine, {
        type: 'line',
        data: {
            labels: {!! json_encode($data['chartData']['labels'] ?? []) !!}.reverse(),
            datasets: [{
                label: isPemilik ? 'Pendapatan' : 'Kendaraan',
                data: chartDataValues.reverse(),
                borderColor: '#2563eb',
                borderWidth: 2,
                backgroundColor: gradient,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#2563eb',
                pointBorderWidth: 2,
                pointRadius: 3,
                pointHoverRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: {
                    grid: { display: false, drawBorder: false }
                },
                y: {
                    display: false, // hide y axis completely for clean look
                    grid: { display: false, drawBorder: false }
                }
            }
        }
    });
});
</script>
@endsection