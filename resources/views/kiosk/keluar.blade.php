<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Service Keluar - parKING</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        @keyframes pulse-ring { 0% { transform: scale(0.8); opacity: 1; } 100% { transform: scale(2); opacity: 0; } }
        .pulse-ring { animation: pulse-ring 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite; }
        @keyframes checkmark { 0% { transform: scale(0); } 50% { transform: scale(1.2); } 100% { transform: scale(1); } }
        .animate-checkmark { animation: checkmark 0.5s ease-out forwards; }
    </style>
    <script>
        tailwind.config = { theme: { extend: { colors: { brand: { DEFAULT: '#2563eb', dark: '#1d4ed8' } } } } }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col selection:bg-brand selection:text-white">

    <!-- Top Bar -->
    <header class="bg-white border-b border-slate-200 px-8 py-4 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-brand/10 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            </div>
            <div>
                <h1 class="text-lg font-black tracking-tight">{{ $gerbang->nama_gerbang }}</h1>
                <p class="text-[10px] text-brand uppercase tracking-widest font-bold">Gate {{ ucfirst($gerbang->jenis_kendaraan) }}</p>
            </div>
        </div>
        <div class="text-right">
            <p class="text-2xl font-black text-slate-800" id="live-clock">--:--</p>
            <p class="text-[10px] text-slate-400 uppercase tracking-widest font-bold" id="live-date">--</p>
        </div>
    </header>

    <!-- Lockdown Overlay -->
    @if($lockdown)
    <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black/90 backdrop-blur-md">
        <div class="text-center">
            <div class="w-32 h-32 bg-red-600 rounded-full flex items-center justify-center mx-auto mb-6 animate-pulse shadow-[0_0_50px_rgba(220,38,38,0.6)]">
                <svg class="w-16 h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h1 class="text-5xl font-black text-white tracking-widest mb-4">SISTEM LOCKDOWN</h1>
            <p class="text-xl text-red-300 font-medium">Layanan parkir dihentikan sementara. Semua gerbang telah ditutup.</p>
        </div>
    </div>
    @endif

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center p-8 relative">
        <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-2 gap-8">

            <!-- Scanner Panel -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-lg">
                <div class="p-3">
                    <div id="reader" class="rounded-xl overflow-hidden aspect-square bg-slate-100 flex items-center justify-center">
                        <span class="text-xs text-slate-400 font-medium">Memuat kamera...</span>
                    </div>
                </div>
                <div class="p-4 border-t border-slate-200 bg-slate-50">
                    <div class="flex gap-2">
                        <input type="text" id="manual-code" class="flex-1 px-4 py-3.5 bg-white border-2 border-slate-200 focus:border-brand rounded-xl text-slate-800 focus:outline-none font-mono font-bold uppercase tracking-widest text-center text-lg" placeholder="KODE TIKET">
                        <button id="btn-manual" class="bg-brand hover:bg-brand-dark text-white font-bold px-6 py-3.5 rounded-xl transition text-sm">CARI</button>
                    </div>
                </div>
            </div>

            <!-- Result Panel -->
            <div class="flex flex-col gap-6">
                <!-- Empty State -->
                <div id="empty-state" class="bg-white rounded-2xl border border-slate-200 p-8 shadow-lg flex-1 flex flex-col items-center justify-center text-center">
                    <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mb-6 border border-slate-200">
                        <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-600 mb-1">Scan Tiket Anda</h3>
                    <p class="text-sm text-slate-400">Arahkan QR Code ke kamera atau ketik kode manual</p>
                </div>

                <!-- Result State -->
                <div id="result-state" class="hidden bg-white rounded-2xl border border-slate-200 shadow-lg flex-1 flex flex-col overflow-hidden">
                    <div class="p-6 border-b border-slate-200 bg-slate-50 flex justify-between items-center">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Tiket Ditemukan</p>
                            <h2 class="text-2xl font-black mt-1 font-mono tracking-wider text-brand" id="res-kode">PRK-000</h2>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">Durasi</p>
                            <p class="text-xl font-black mt-1 text-slate-800" id="res-durasi">0 Jam</p>
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div class="space-y-3">
                            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                                <span class="text-sm text-slate-500">Plat Nomor</span>
                                <span class="text-sm font-bold text-slate-800" id="res-plat">-</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                                <span class="text-sm text-slate-500">Jenis</span>
                                <span class="text-sm font-bold text-slate-800 uppercase" id="res-jenis">-</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                                <span class="text-sm text-slate-500">Masuk</span>
                                <span class="text-sm font-bold text-slate-800" id="res-masuk">-</span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-slate-100">
                                <span class="text-sm text-slate-500">Area</span>
                                <span class="text-sm font-bold text-brand" id="res-area">-</span>
                            </div>
                        </div>

                        <!-- Total -->
                        <div class="bg-brand p-6 rounded-2xl flex items-center justify-between text-white mt-6 shadow-lg shadow-brand/25">
                            <div>
                                <p class="text-xs font-bold uppercase tracking-widest opacity-70">Total Biaya</p>
                                <p class="text-3xl font-black tracking-tight" id="res-biaya">Rp 0</p>
                            </div>
                            <div class="bg-white/20 p-3 rounded-xl">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                        </div>

                        <button id="btn-bayar" class="w-full mt-4 bg-emerald-500 hover:bg-emerald-600 text-white font-black py-5 rounded-xl transition-all text-lg shadow-lg shadow-emerald-500/25 flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            BAYAR & BUKA PORTAL
                        </button>
                    </div>
                </div>

                <!-- Success State -->
                <div id="success-state" class="hidden bg-white rounded-2xl border border-slate-200 shadow-lg flex-1 flex flex-col items-center justify-center text-center p-8">
                    <div class="w-24 h-24 bg-emerald-100 rounded-full flex items-center justify-center mb-6 animate-checkmark">
                        <svg class="w-12 h-12 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <h3 class="text-2xl font-black text-slate-800 mb-2">Pembayaran Berhasil</h3>
                    <p class="text-sm text-slate-500 mb-2">Portal terbuka. Silakan keluar dengan hati-hati.</p>
                    <p class="text-xl font-black text-brand" id="paid-amount">-</p>
                    <p class="text-xs text-slate-400 mt-6">Halaman akan kembali dalam <span id="countdown">5</span> detik...</p>
                </div>

                <!-- Error State -->
                <div id="error-state" class="hidden bg-white rounded-2xl border border-slate-200 shadow-lg p-6">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </div>
                        <h3 class="text-lg font-bold text-slate-800">Tidak Ditemukan</h3>
                    </div>
                    <p class="text-sm text-slate-500 mb-4" id="error-msg">-</p>
                    <button onclick="resetState()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-6 py-3 rounded-xl transition text-sm w-full">Coba Lagi</button>
                </div>
            </div>
        </div>
    </main>

    <!-- Emergency Button -->
    <button id="btn-darurat" class="fixed bottom-6 right-6 bg-red-500 hover:bg-red-600 text-white font-black px-6 py-4 rounded-2xl shadow-lg shadow-red-500/30 transition-all flex items-center gap-3 z-50">
        <div class="relative">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            <div class="absolute -top-1 -right-1 w-3 h-3 bg-white rounded-full pulse-ring"></div>
        </div>
        <span class="text-sm uppercase tracking-wider">Panggil Petugas</span>
    </button>

    <!-- Emergency Modal -->
    <div id="modal-darurat" class="hidden fixed inset-0 bg-black/50 z-[60] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 w-full max-w-sm shadow-2xl">
            <h3 class="text-lg font-black text-slate-800 mb-2">Panggil Petugas</h3>
            <p class="text-sm text-slate-500 mb-4">Petugas akan segera menghampiri lokasi Anda.</p>
            <textarea id="darurat-pesan" rows="2" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-red-400 transition mb-4" placeholder="Jelaskan kendala (opsional)..."></textarea>
            <div class="flex gap-3">
                <button onclick="document.getElementById('modal-darurat').classList.add('hidden')" class="flex-1 bg-slate-100 text-slate-700 font-bold py-3 rounded-xl text-sm">Batal</button>
                <button id="btn-kirim-darurat" class="flex-1 bg-red-500 text-white font-bold py-3 rounded-xl text-sm">Kirim</button>
            </div>
        </div>
    </div>

<script>
let currentTransaksiId = null;
const csrf = document.querySelector('meta[name=csrf-token]').content;

// Clock
function updateClock() {
    const now = new Date();
    document.getElementById('live-clock').textContent = now.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});
    document.getElementById('live-date').textContent = now.toLocaleDateString('id-ID', {weekday:'long', day:'numeric', month:'long', year:'numeric'});
}
updateClock(); setInterval(updateClock, 1000);

function resetState() {
    document.getElementById('empty-state').classList.remove('hidden');
    document.getElementById('result-state').classList.add('hidden');
    document.getElementById('error-state').classList.add('hidden');
    document.getElementById('success-state').classList.add('hidden');
    document.getElementById('manual-code').value = '';
    currentTransaksiId = null;
}

function showResult(data) {
    document.getElementById('empty-state').classList.add('hidden');
    document.getElementById('error-state').classList.add('hidden');
    document.getElementById('result-state').classList.remove('hidden');
    document.getElementById('res-kode').textContent = data.kode_unik;
    document.getElementById('res-plat').textContent = data.plat_nomor;
    document.getElementById('res-jenis').textContent = data.jenis;
    document.getElementById('res-masuk').textContent = data.waktu_masuk;
    document.getElementById('res-durasi').textContent = data.durasi;
    document.getElementById('res-area').textContent = data.area;
    document.getElementById('res-biaya').textContent = data.estimasi;
    currentTransaksiId = data.transaksi_id;
}

function showError(msg) {
    document.getElementById('empty-state').classList.add('hidden');
    document.getElementById('result-state').classList.add('hidden');
    document.getElementById('error-state').classList.remove('hidden');
    document.getElementById('error-msg').textContent = msg;
}

function searchTicket(kode) {
    fetch('{{ route("kiosk.api.cari") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        body: JSON.stringify({ kode_unik: kode })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) { showResult(data); } 
        else { showError(data.message); }
    })
    .catch(() => showError('Gagal menghubungi server.'));
}

// QR Scanner
document.addEventListener('DOMContentLoaded', function() {
    try {
        const html5QrCode = new Html5Qrcode("reader");
        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 250, height: 250 } },
            (decoded) => { html5QrCode.pause(); searchTicket(decoded); }
        ).catch(() => {});
    } catch(e) {}

    // Manual search
    document.getElementById('btn-manual').addEventListener('click', function() {
        const kode = document.getElementById('manual-code').value.trim();
        if (kode) searchTicket(kode);
    });

    // Pay button
    document.getElementById('btn-bayar').addEventListener('click', function() {
        if (!currentTransaksiId) return;
        this.disabled = true;
        this.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg> Memproses...';

        fetch('/kiosk/keluar/' + currentTransaksiId, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                document.getElementById('result-state').classList.add('hidden');
                document.getElementById('success-state').classList.remove('hidden');
                document.getElementById('paid-amount').textContent = data.biaya;
                let cd = 5;
                const interval = setInterval(() => {
                    cd--;
                    document.getElementById('countdown').textContent = cd;
                    if (cd <= 0) { clearInterval(interval); resetState(); }
                }, 1000);
            } else {
                showError(data.message);
            }
        });
    });

    // Emergency
    document.getElementById('btn-darurat').addEventListener('click', () => document.getElementById('modal-darurat').classList.remove('hidden'));
    document.getElementById('btn-kirim-darurat').addEventListener('click', function() {
        fetch('{{ route("kiosk.darurat") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ lokasi: '{{ $gerbang->nama_gerbang }}', pesan: document.getElementById('darurat-pesan').value })
        }).then(r => r.json()).then(data => {
            document.getElementById('modal-darurat').classList.add('hidden');
            
            Swal.fire({
                icon: data.success ? 'success' : 'error',
                title: data.success ? 'Terkirim!' : 'Gagal',
                text: data.message,
                confirmButtonColor: '#2563eb',
                background: '#ffffff',
                color: '#1e293b'
            });
            
            document.getElementById('darurat-pesan').value = '';
        });
    });
});
</script>
</body>
</html>
