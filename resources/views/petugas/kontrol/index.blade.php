@extends('layouts.app')
@section('title', 'Kontrol Gerbang')
@section('content')
<div class="px-8 py-6 h-full flex flex-col">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h2 class="text-xs uppercase tracking-widest text-slate-400 font-bold mb-1">Pusat Komando</h2>
            <h1 class="text-2xl text-slate-800 dark:text-white font-black">Kontrol Gerbang & Darurat</h1>
        </div>
        <div class="flex items-center gap-3">
            <div id="darurat-badge" class="hidden bg-red-500 text-white text-xs font-black px-3 py-1.5 rounded-full animate-pulse flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                <span id="darurat-count">0</span> DARURAT
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 px-4 py-3 rounded-xl mb-6 text-sm font-medium flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        {{ session('success') }}
    </div>
    @endif
    
    @if(session('error'))
    <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 px-4 py-4 rounded-xl mb-6 text-sm font-medium flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        {{ session('error') }}
    </div>
    @endif

    <!-- LOCKDOWN CONTROL -->
    <div class="mb-8">
        @if($lockdown)
            <div class="bg-red-600 rounded-2xl p-6 shadow-[0_10px_30px_rgba(220,38,38,0.3)] flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-4 text-white">
                    <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center animate-pulse">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-black tracking-widest">STATUS LOCKDOWN ONSITE</h3>
                        <p class="text-xs font-medium text-red-100">Semua gate mati. Alasan: {{ $lockdown->alasan }}</p>
                    </div>
                </div>
                <form action="{{ route('petugas.lockdown.nonaktifkan', $lockdown->id_lockdown) }}" method="POST" onsubmit="return confirm('Cabut Lockdown? Semua gate akan kembali beroperasi normal.');">
                    @csrf
                    <button type="submit" class="bg-white hover:bg-slate-100 text-red-600 font-black px-6 py-3 rounded-xl transition shadow-lg text-sm">CABUT LOCKDOWN</button>
                </form>
            </div>
        @else
            <div class="bg-slate-900 border border-slate-700 rounded-2xl p-6 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4 relative overflow-hidden group">
                <div class="absolute -right-10 -top-10 w-32 h-32 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 transition"></div>
                <div class="flex items-center gap-4 z-10">
                    <div class="w-10 h-10 bg-slate-800 rounded-full flex items-center justify-center border border-slate-700">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white tracking-widest uppercase">Protokol Keamanan</h3>
                        <p class="text-xs text-slate-400">Gunakan bila terjadi insiden pencurian/kriminal pada area parkir.</p>
                    </div>
                </div>
                <button onclick="document.getElementById('modal-lockdown').classList.remove('hidden')" class="bg-red-500/10 hover:bg-red-600 hover:text-white border border-red-500/30 text-red-500 font-bold px-6 py-2.5 rounded-xl transition z-10 text-sm">AKTIFKAN LOCKDOWN</button>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Gate Cards -->
        @foreach($gerbang as $g)
        <div id="gate-card-{{ $g->id_gerbang }}" class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter p-6 shadow-sm relative overflow-hidden transition-all duration-300 transform">
            <!-- Status indicator -->
            <div id="gate-indicator-{{ $g->id_gerbang }}" class="absolute top-0 left-0 right-0 h-1 {{ $g->status === 'buka' ? 'bg-emerald-500' : 'bg-red-500' }}"></div>
            
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl {{ $g->tipe === 'masuk' ? 'bg-blue-100 dark:bg-blue-500/20 text-blue-600' : 'bg-orange-100 dark:bg-orange-500/20 text-orange-600' }} flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $g->tipe === 'masuk' ? 'M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1' : 'M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1' }}"></path></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-800 dark:text-white">{{ $g->nama_gerbang }}</p>
                        <p class="text-[10px] text-slate-400 uppercase tracking-widest">{{ $g->area->nama_area ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div id="gate-dot-{{ $g->id_gerbang }}" class="w-3 h-3 rounded-full {{ $g->status === 'buka' ? 'bg-emerald-500' : 'bg-red-500' }}"></div>
                    <span id="gate-text-{{ $g->id_gerbang }}" class="text-sm font-black {{ $g->status === 'buka' ? 'text-emerald-600' : 'text-red-500' }} uppercase tracking-wider relative">
                        {{ $g->status }}
                    </span>
                    <span id="gate-countdown-{{ $g->id_gerbang }}" class="text-xs text-brand font-bold bg-brand/10 px-2 py-0.5 rounded ml-2 {{ $g->buka_hingga ? '' : 'hidden' }}">
                        {{ $g->buka_hingga ? \Carbon\Carbon::parse($g->buka_hingga)->diffInSeconds(now(), false) . 's' : '' }}
                    </span>
                </div>
                <form action="{{ route('petugas.gate.toggle', $g->id_gerbang) }}" method="POST">
                    @csrf
                    <button type="submit" id="btn-toggle-{{ $g->id_gerbang }}" {{ $lockdown ? 'disabled' : '' }} class="px-4 py-2 rounded-xl text-[11px] font-black tracking-widest transition {{ $g->status === 'buka' ? 'bg-red-50 dark:bg-red-500/10 text-red-500 hover:bg-red-100 border border-red-200 dark:border-red-500/20' : 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 hover:bg-emerald-100 border border-emerald-200 dark:border-emerald-500/20' }} disabled:opacity-50 disabled:cursor-not-allowed">
                        {{ $g->status === 'buka' ? 'TUTUP MANUAL' : 'BUKA MANUAL' }}
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 flex-1">
        <!-- Emergency Alerts -->
        <div class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-wider">Panggilan Darurat</h3>
                <span class="text-[10px] text-slate-400 font-bold uppercase">Auto-refresh 5s</span>
            </div>

            <div id="darurat-list" class="space-y-3">
                @forelse($daruratBaru as $d)
                <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 rounded-xl p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-red-100 dark:bg-red-500/20 rounded-full flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-red-700 dark:text-red-400">{{ $d->lokasi }}</p>
                            <p class="text-xs text-red-500/70">{{ $d->pesan ?? 'Tidak ada pesan' }} -- {{ $d->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <form action="{{ route('petugas.darurat.handle', $d->id_darurat) }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-bold px-4 py-2 rounded-lg transition">TANGANI</button>
                    </form>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-emerald-100 dark:bg-emerald-500/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-slate-500">Tidak ada panggilan darurat</p>
                    <p class="text-xs text-slate-400">Semua gerbang beroperasi normal</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Active Vehicles -->
        <div class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter p-6 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-wider">Kendaraan Aktif</h3>
                <span class="bg-brand/10 text-brand text-xs font-bold px-3 py-1 rounded-full">{{ $transaksiAktif->count() }} unit</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead>
                        <tr class="text-[10px] text-slate-400 uppercase border-b border-slate-200 dark:border-dark-lighter">
                            <th class="pb-3 font-bold">Tiket</th>
                            <th class="pb-3 font-bold">Plat</th>
                            <th class="pb-3 font-bold">Area</th>
                            <th class="pb-3 font-bold text-right">Masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiAktif->take(10) as $t)
                        <tr class="border-b border-slate-100 dark:border-dark-lighter/50 hover:bg-slate-50 dark:hover:bg-dark-lighter transition">
                            <td class="py-3 text-xs font-mono font-bold text-brand">{{ $t->kendaraan->kode_unik }}</td>
                            <td class="py-3 text-xs font-bold text-slate-700 dark:text-gray-300">{{ $t->kendaraan->plat_nomor }}</td>
                            <td class="py-3 text-xs text-slate-500">{{ $t->area->nama_area ?? '-' }}</td>
                            <td class="py-3 text-xs text-slate-500 text-right">{{ $t->waktu_masuk->format('H:i') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="py-6 text-center text-xs text-slate-400">Tidak ada kendaraan terparkir</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Lockdown -->
<div id="modal-lockdown" class="hidden fixed inset-0 bg-black/80 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-dark-panel border border-red-500/30 rounded-2xl w-full max-w-md shadow-[0_0_50px_rgba(220,38,38,0.3)] overflow-hidden">
        <div class="p-6 border-b border-red-100 dark:border-red-500/20 bg-red-50 dark:bg-red-500/10 text-center">
            <div class="w-16 h-16 bg-red-100 dark:bg-red-500/20 rounded-full flex items-center justify-center mx-auto mb-3">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-xl font-black text-red-600 dark:text-red-400 uppercase tracking-widest">Aktivasi Lockdown</h3>
            <p class="text-xs text-red-500/70 mt-1 font-bold">Peringatan: Seluruh gerbang masuk & keluar akan dilumpuhkan!</p>
        </div>
        <div class="p-6">
            <form action="{{ route('petugas.lockdown.aktifkan') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Alasan Lockdown</label>
                    <select name="alasan" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl text-sm text-slate-800 dark:text-white focus:outline-none focus:border-red-500" required>
                        <option value="Laporan Kehilangan Kendaraan">Laporan Kehilangan Kendaraan</option>
                        <option value="Kendaraan Mencurigakan (Security Risk)">Kendaraan Mencurigakan (Security Risk)</option>
                        <option value="Force Majeure / Bencana Alam">Force Majeure / Bencana Alam</option>
                        <option value="Perintah Otoritas Keamanan">Perintah Otoritas Keamanan</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Plat Nomor (Bila Tersangka)</label>
                    <input type="text" name="plat_kendaraan_hilang" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl text-sm text-slate-800 dark:text-white focus:outline-none focus:border-red-500 uppercase tracking-widest" placeholder="Opsional...">
                </div>
                <div class="flex gap-3">
                    <button type="button" onclick="document.getElementById('modal-lockdown').classList.add('hidden')" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-4 py-3 rounded-xl transition text-sm">Batal</button>
                    <button type="submit" class="flex-1 bg-red-600 hover:bg-red-700 text-white font-black px-4 py-3 rounded-xl transition text-sm tracking-widest shadow-lg shadow-red-600/30">KUNCI GERBANG</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Polling for emergency notifications and gate status -->
<script>
setInterval(function() {
    // 1. Polling Darurat
    fetch('{{ route("petugas.api.darurat") }}')
    .then(r => r.json())
    .then(data => {
        const badge = document.getElementById('darurat-badge');
        const countEl = document.getElementById('darurat-count');
        if (data.count > 0) {
            badge.classList.remove('hidden');
            countEl.textContent = data.count;
            if (!window._lastDaruratCount || window._lastDaruratCount < data.count) {
                try { new Audio('data:audio/wav;base64,UklGRl9vT19telerik').play(); } catch(e) {}
                document.title = '(' + data.count + ') DARURAT - parKING';
            }
        } else {
            badge.classList.add('hidden');
            document.title = 'Kontrol Gerbang - parKING';
        }
        window._lastDaruratCount = data.count;
    }).catch(() => {});

    // 2. Polling Gate Status & Countdown
    fetch('{{ route("petugas.api.gate.status") }}')
    .then(r => r.json())
    .then(data => {
        if (data.lockdown && !window.lockdownMode) {
             window.location.reload(); // Reload to show lockdown state physically 
        }
        
        data.gates.forEach(gate => {
            const ind = document.getElementById('gate-indicator-' + gate.id);
            const dot = document.getElementById('gate-dot-' + gate.id);
            const txt = document.getElementById('gate-text-' + gate.id);
            const cd = document.getElementById('gate-countdown-' + gate.id);
            const btn = document.getElementById('btn-toggle-' + gate.id);
            
            if (ind && dot && txt && btn) {
                // Update styling based on open/close
                if (gate.status === 'buka') {
                    ind.className = 'absolute top-0 left-0 right-0 h-1 bg-emerald-500';
                    dot.className = 'w-3 h-3 rounded-full bg-emerald-500 animate-pulse';
                    txt.className = 'text-sm font-black text-emerald-600 uppercase tracking-wider relative';
                    txt.textContent = 'BUKA';
                    btn.className = 'px-4 py-2 rounded-xl text-[11px] font-black tracking-widest transition bg-red-50 dark:bg-red-500/10 text-red-500 hover:bg-red-100 border border-red-200 dark:border-red-500/20';
                    btn.textContent = 'TUTUP MANUAL';
                    
                    if (gate.countdown !== null && gate.countdown > 0) {
                        cd.classList.remove('hidden');
                        cd.textContent = Math.round(Math.abs(gate.countdown)) + 's';
                    } else {
                        cd.classList.add('hidden');
                    }
                } else {
                    ind.className = 'absolute top-0 left-0 right-0 h-1 bg-red-500';
                    dot.className = 'w-3 h-3 rounded-full bg-red-500';
                    txt.className = 'text-sm font-black text-red-500 uppercase tracking-wider relative';
                    txt.textContent = 'TUTUP';
                    btn.className = 'px-4 py-2 rounded-xl text-[11px] font-black tracking-widest transition bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 hover:bg-emerald-100 border border-emerald-200 dark:border-emerald-500/20';
                    btn.textContent = 'BUKA MANUAL';
                    cd.classList.add('hidden');
                }
            }
        });
    }).catch(() => {});
}, 1000);
</script>
@endsection
