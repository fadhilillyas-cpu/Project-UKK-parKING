@extends('layouts.app')

@section('title', 'Scan Keluar')
@section('content')
<div class="px-8 py-6 h-full flex flex-col">
    <!-- Header -->
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-xs uppercase tracking-widest text-gray-500 font-bold mb-1">Gate Keluar</h2>
            <h1 class="text-3xl text-slate-800 dark:text-white font-black">Scanner Pembayaran</h1>
        </div>
        <div id="scan-status" class="flex items-center gap-2">
            <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span></span>
            <span class="text-[10px] font-semibold text-emerald-500 uppercase tracking-widest">Kamera Scanning</span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 px-4 py-4 rounded-xl mb-6 text-sm font-bold flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-500 px-4 py-4 rounded-xl mb-6 text-sm font-bold flex items-center gap-3">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Kolom Scanner Minimalis -->
        <div class="lg:col-span-5 flex flex-col gap-6">
            <div class="bg-white dark:bg-dark-panel rounded-2xl shadow-xl border border-slate-200 dark:border-dark-lighter overflow-hidden relative border-t-2 border-t-brand">
                
                <div class="p-2 bg-slate-900 relative">
                    <!-- Scanner Container -->
                    <div id="reader" width="100%" class="rounded-xl overflow-hidden aspect-square relative bg-slate-50 dark:bg-[#121212] flex justify-center items-center">
                        <span class="text-xs font-mono text-gray-500 z-0">Initializing Camera...</span>
                    </div>
                </div>
                
                <div class="p-5 border-t border-slate-200 dark:border-[#1a1a1c] bg-slate-50 dark:bg-[#1a1a1c]">
                    <div class="flex gap-2">
                        <input type="text" id="manual-code" class="flex-1 px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] focus:border-brand rounded-xl text-slate-800 dark:text-white focus:outline-none transition-all font-mono font-bold uppercase tracking-widest text-center" placeholder="ID TIKET MANUAL">
                        <button id="btn-manual" class="bg-brand hover:bg-brand-dark text-white font-black px-6 py-3 rounded-xl transition-all tracking-wider text-xs">CARI</button>
                    </div>
                    <button onclick="document.getElementById('modalHilang').classList.remove('hidden')" class="w-full mt-4 text-[10px] uppercase font-bold text-red-500 hover:text-red-400 bg-red-500/10 py-3 rounded-xl hover:bg-red-500/20 transition-colors border border-red-500/20">
                        Tiket/QR Code Hilang? Proses Denda
                    </button>
                </div>
            </div>
        </div>

        <!-- Kolom Hasil -->
        <div class="lg:col-span-7 flex flex-col h-full">
            <div class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter flex-1 flex flex-col relative h-full overflow-hidden shadow-lg dark:shadow-[0_10px_30px_rgb(0,0,0,0.5)]">
                
                <!-- Data kosong state -->
                <div id="empty-state" class="absolute inset-0 flex flex-col items-center justify-center text-center p-8 z-10 bg-white dark:bg-dark-panel">
                    <div class="w-24 h-24 bg-slate-50 dark:bg-[#121212] rounded-full flex items-center justify-center mb-6 text-[#333] border border-slate-200 dark:border-[#2a2a2a] shadow-inner">
                        <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <h3 class="text-[15px] font-bold text-slate-600 dark:text-gray-300 mb-2 uppercase tracking-wide">Mode Standby</h3>
                    <p class="text-[10px] text-gray-500 uppercase tracking-widest">Arahkan scanner ke kode QR atau ketik manual</p>
                </div>

                <!-- Result state Minimalist -->
                <div id="result-state" class="hidden flex-1 flex flex-col z-20 bg-white dark:bg-dark-panel">
                    
                    <div class="p-8 border-b border-slate-200 dark:border-dark-lighter flex justify-between items-center bg-slate-50 dark:bg-[#121212]">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-gray-500 tracking-widest">Kalkulasi Selesai</p>
                            <h2 class="text-3xl font-black mt-1 font-mono tracking-wider text-brand" id="res-kode">PRK-000</h2>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] uppercase font-bold text-gray-500 tracking-widest">Durasi Sistem</p>
                            <p class="text-xl font-black mt-1 text-slate-800 dark:text-white" id="res-durasi">0 Jam</p>
                        </div>
                    </div>
                    
                    <div class="p-8 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="bg-slate-50 dark:bg-[#161618] border border-slate-200 dark:border-[#333] rounded-xl flex items-center p-6 gap-6">
                                <div class="w-12 h-12 bg-slate-200 dark:bg-[#2a2a2a] rounded-full flex justify-center items-center text-slate-500 dark:text-gray-400">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                </div>
                                <div class="flex-1 border-r border-slate-200 dark:border-[#333]">
                                    <p class="text-[10px] uppercase font-bold text-gray-500 tracking-widest mb-1">Jam Kedatangan</p>
                                    <p class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2" id="res-masuk">-</p>
                                </div>
                                <div class="flex-1 pl-4">
                                    <p class="text-[10px] uppercase font-bold text-brand tracking-widest mb-1">Jam Kepulangan</p>
                                    <p class="text-lg font-bold text-slate-800 dark:text-white flex items-center gap-2">{{ date('H:i') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-[#2563eb] p-8 rounded-2xl flex items-center justify-between text-white mt-8 relative overflow-hidden shadow-[0_0_30px_rgba(37,99,235,0.2)]">
                            <div class="absolute -right-10 -top-10 text-slate-800 dark:text-white/50 w-32 h-32 blur-2xl">
                                <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 15h-2v-2h2v2zm0-4h-2V7h2v6z"/></svg>
                            </div>
                            <div class="relative z-10">
                                <p class="text-[11px] font-black uppercase tracking-widest mb-1 opacity-60">Total Biaya Finansial</p>
                                <p class="text-4xl font-black tracking-tight" id="res-biaya">Rp 0</p>
                            </div>
                            <div class="relative z-10 bg-slate-900 text-brand p-4 rounded-xl">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                        </div>

                        <form id="form-keluar" method="POST" action="" class="mt-4">
                            @csrf
                            <button type="submit" id="btn-checkout" class="w-full bg-slate-50 dark:bg-[#121212] hover:bg-slate-900 border border-slate-200 dark:border-[#333] hover:border-gray-500 text-slate-800 dark:text-white font-bold py-5 rounded-2xl transition-all flex items-center justify-center gap-3 text-[15px] hover:shadow-[0_0_15px_rgba(255,255,255,0.1)]">
                                OTORISASI PEMBAYARAN & ANGKAT PORTAL
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Not found state Minimalist -->
                <div id="error-state" class="hidden absolute inset-0 flex flex-col items-center justify-center text-center p-8 z-30 bg-slate-50 dark:bg-[#121212]">
                    <div class="w-20 h-20 bg-red-500/10 text-red-500 rounded-full flex items-center justify-center mb-6 border border-red-500/30">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white mb-2 uppercase tracking-widest">Verifikasi Gagal</h3>
                    <p class="text-xs text-gray-500 mb-8 max-w-sm uppercase tracking-wider" id="error-msg">Unknown Ticket Error</p>
                    <button onclick="resetScannerState()" class="bg-slate-200 dark:bg-gray-800 text-slate-800 dark:text-white px-8 py-3 rounded-xl font-bold hover:bg-gray-700 transition-colors uppercase tracking-widest text-xs">Ulangi Scan Terakhir</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tiket Hilang (Denda Area) -->
    <div id="modalHilang" class="hidden fixed inset-0 bg-gray-900 dark:bg-gray-900/90 dark:bg-black/50 dark:bg-black/80 backdrop-blur-md z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-dark-panel w-full max-w-5xl rounded-[2rem] border border-slate-200 dark:border-dark-lighter overflow-hidden flex flex-col max-h-[85vh] shadow-2xl dark:shadow-[0_0_50px_rgba(0,0,0,1)]">
            <div class="p-6 border-b border-slate-200 dark:border-[#2a2a2a] flex justify-between items-center bg-slate-50 dark:bg-[#121212]">
                <h3 class="font-bold flex items-center gap-2 text-red-500 uppercase tracking-widest text-sm">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Protokol Investigasi Kehilangan Tiket
                </h3>
                <button onclick="document.getElementById('modalHilang').classList.add('hidden')" class="hover:bg-slate-100 dark:hover:bg-[#333] text-gray-500 p-2 rounded-xl transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-8 overflow-y-auto bg-white dark:bg-dark-panel flex-1">
                <p class="text-xs font-bold text-slate-500 dark:text-gray-400 mb-6 border-l-2 border-red-500 pl-4 py-1">Semua unit di bawah dilaporkan masih AKTIF di area parkir. Pembayaran tanpa tiket fisik akan dikenakan DENDA Rp 50.000 otomatis.</p>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($transaksiAktif as $t)
                    <div class="bg-slate-50 dark:bg-[#121212] rounded-2xl shadow-sm border border-slate-200 dark:border-[#333] overflow-hidden flex flex-col group">
                        <div class="h-44 bg-slate-50 dark:bg-[#1a1a1c] relative overflow-hidden border-b border-slate-200 dark:border-[#333]">
                            @if($t->kendaraan->foto_kendaraan)
                                <img src="{{ $t->kendaraan->foto_kendaraan }}" class="w-full h-full object-cover mix-blend-luminosity group-hover:mix-blend-normal transition-all duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-600 font-mono text-[10px] uppercase">Blank Image</div>
                            @endif
                            <div class="absolute bottom-3 right-3 bg-brand text-white px-2 py-1 rounded text-[10px] font-mono font-bold tracking-widest shadow-md">
                                {{ $t->kendaraan->plat_nomor ?? 'N/A' }}
                            </div>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <div class="text-[9px] text-gray-500 uppercase tracking-widest font-bold mb-1">Tiket Sistem</div>
                                    <div class="text-xs font-mono font-bold text-slate-600 dark:text-gray-300">{{ $t->kendaraan->kode_unik }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-[9px] text-gray-500 uppercase tracking-widest font-bold mb-1">Masuk</div>
                                    <div class="text-xs font-bold text-slate-800 dark:text-white">{{ $t->waktu_masuk->format('H:i') }}</div>
                                </div>
                            </div>
                            <form action="/petugas/keluar/hilang/{{ $t->id_parkir }}" method="POST" class="mt-auto pt-4 border-t border-slate-200 dark:border-[#2a2a2a]" id="form-hilang-{{ $t->id_parkir }}">
                                @csrf
                                <button type="button" onclick="confirmHilang({{ $t->id_parkir }})" class="w-full bg-red-500/10 hover:bg-red-500 hover:text-slate-800 dark:text-white text-red-500 font-bold py-3 rounded-xl transition-all text-xs border border-red-500/30 uppercase tracking-widest">
                                    Approve Eksekusi Denda
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full py-16 text-center text-gray-500 font-mono text-xs uppercase tracking-widest">
                        Seluruh slot area saat ini KOSONG.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Scanner script (No logic changes) -->
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmHilang(id) {
            Swal.fire({
                title: 'Konfirmasi Denda Hilang',
                text: "Pelanggan ditegaskan akan membayar denda Rp 50.000 berserta tarif dasar. Lanjutkan pembayaran?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#333',
                confirmButtonText: 'EKSEKUSI',
                cancelButtonText: 'Batal',
                background: document.documentElement.classList.contains('dark') ? '#121212' : '#fff',
                color: document.documentElement.classList.contains('dark') ? '#fff' : '#1e293b'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-hilang-' + id).submit();
                }
            })
        }

        function showResult(data) {
            document.getElementById('empty-state').classList.add('hidden');
            document.getElementById('error-state').classList.add('hidden');
            document.getElementById('result-state').classList.remove('hidden');
            document.getElementById('res-kode').innerText = data.kode_unik;
            document.getElementById('res-masuk').innerText = data.waktu_masuk;
            document.getElementById('res-durasi').innerText = data.durasi;
            document.getElementById('res-biaya').innerText = data.estimasi;
            document.getElementById('form-keluar').action = "/petugas/keluar/" + data.transaksi_id;
            playBeep('success');
        }

        function showError(message) {
            document.getElementById('empty-state').classList.add('hidden');
            document.getElementById('result-state').classList.add('hidden');
            document.getElementById('error-state').classList.remove('hidden');
            document.getElementById('error-msg').innerText = message;
            playBeep('error');
        }

        function resetScannerState() {
            document.getElementById('error-state').classList.add('hidden');
            document.getElementById('result-state').classList.add('hidden');
            document.getElementById('empty-state').classList.remove('hidden');
            if(html5QrcodeScanner && html5QrcodeScanner.getState() === 2) {
                html5QrcodeScanner.resume();
            }
        }

        function playBeep(type) {
            const context = new (window.AudioContext || window.webkitAudioContext)();
            const osc = context.createOscillator();
            const gain = context.createGain();
            osc.connect(gain);
            gain.connect(context.destination);
            if (type === 'success') {
                osc.type = 'sine'; osc.frequency.setValueAtTime(880, context.currentTime);
                gain.gain.setValueAtTime(0.2, context.currentTime); osc.start(context.currentTime);
                osc.frequency.setValueAtTime(1046.50, context.currentTime + 0.1); osc.stop(context.currentTime + 0.25);
            } else {
                osc.type = 'square'; osc.frequency.setValueAtTime(200, context.currentTime);
                gain.gain.setValueAtTime(0.1, context.currentTime); osc.start(context.currentTime); osc.stop(context.currentTime + 0.3);
            }
        }

        let isFetching = false;
        function cekKodeUnik(kode) {
            if(isFetching) return;
            isFetching = true;
            if(html5QrcodeScanner && html5QrcodeScanner.getState() === 2) html5QrcodeScanner.pause(true);
            fetch("/petugas/api/caritiket", {
                method: "POST", headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                body: JSON.stringify({ kode_unik: kode })
            }).then(r => r.json()).then(data => {
                isFetching = false;
                if(data.success) showResult(data); else showError(data.message);
            }).catch(e => {
                isFetching = false; showError("Network Error.");
            });
        }

        let html5QrcodeScanner;
        document.addEventListener('DOMContentLoaded', function() {
            html5QrcodeScanner = new Html5Qrcode("reader");
            html5QrcodeScanner.start({ facingMode: "environment" }, { fps: 10, qrbox: { width: 250, height: 250 } }, function(decodedText) {
                document.getElementById('manual-code').value = decodedText;
                cekKodeUnik(decodedText);
            }).catch(err => {
                document.getElementById('reader').innerHTML = '<span class="text-xs text-red-500 font-bold">KAMERA DITOLAK/RUSAK</span>';
                document.getElementById('scan-status').innerHTML = '<span class="text-[10px] font-bold text-red-500">OFFLINE</span>';
            });
            document.getElementById('btn-manual').addEventListener('click', function() {
                const manualCode = document.getElementById('manual-code').value.trim();
                if(manualCode !== '') cekKodeUnik(manualCode);
            });
            document.getElementById('manual-code').addEventListener('keypress', function (e) {
                if (e.key === 'Enter') document.getElementById('btn-manual').click();
            });
        });
    </script>
</div>
@endsection
