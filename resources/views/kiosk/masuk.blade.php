<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self-Service Masuk - parKING</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        @keyframes pulse-ring { 0% { transform: scale(0.8); opacity: 1; } 100% { transform: scale(2); opacity: 0; } }
        .pulse-ring { animation: pulse-ring 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite; }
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

            <!-- Camera Panel -->
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-lg flex flex-col">
                <div class="bg-slate-900 aspect-[4/3] relative overflow-hidden">
                    <video id="video-feed" autoplay playsinline class="w-full h-full object-cover"></video>
                    <canvas id="photo-canvas" class="hidden"></canvas>
                    <img id="photo-preview" class="hidden w-full h-full object-cover absolute inset-0 z-10" />
                    <!-- Crosshair overlay -->
                    <div class="absolute inset-0 pointer-events-none z-20 flex items-center justify-center">
                        <div class="w-56 h-16 border-2 border-brand/60 border-dashed rounded-lg"></div>
                    </div>
                    <!-- Status overlay -->
                    <div id="ocr-status" class="absolute bottom-4 left-4 right-4 z-30 hidden">
                        <div class="bg-brand text-white text-xs font-bold px-4 py-2 rounded-lg text-center animate-pulse">
                            Membaca plat nomor...
                        </div>
                    </div>
                </div>
                
                <!-- Camera Instructions & Action (Replaced empty space) -->
                <div class="flex-1 p-5 lg:p-6 bg-slate-50 flex flex-col justify-center border-t border-slate-200">
                    <div class="text-center mb-5">
                        <h3 class="text-slate-800 font-bold mb-2">Instruksi Kamera</h3>
                        <p class="text-sm text-slate-500">Posisikan plat nomor kendaraan Anda tepat di dalam area seleksi garis putus-putus pada layar.</p>
                    </div>
                    
                    <div class="flex gap-3 mt-auto">
                        <button id="btn-capture" class="flex-1 bg-brand hover:bg-brand-dark text-white font-bold py-4 rounded-xl transition shadow shadow-brand/30">
                            BUKA KAMERA & BACA PLAT
                        </button>
                        <button id="btn-retake" class="hidden flex-1 bg-white hover:bg-slate-100 text-slate-700 font-bold py-4 rounded-xl transition border-2 border-slate-200">
                            ULANG FOTO
                        </button>
                    </div>
                </div>
            </div>

            <!-- Form Panel -->
            <div class="flex flex-col gap-6">
                @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    {{ session('error') }}
                </div>
                @endif

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-lg flex-1">
                    <h2 class="text-xl font-black text-slate-800 mb-1">Selamat Datang</h2>
                    <p class="text-sm text-slate-500 mb-6">Ambil tiket parkir Anda secara otomatis</p>

                    <form id="form-masuk" action="{{ route('kiosk.masuk.proses') }}" method="POST">
                        @csrf
                        <input type="hidden" name="foto_kendaraan" id="foto_kendaraan" value="-">

                        <!-- Single Vehicle Info (No Select) -->
                        <div class="mb-5">
                            <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Peruntukan Gerbang</label>
                            <div class="bg-brand border border-brand-dark rounded-xl p-4 text-center">
                                @if($gerbang->jenis_kendaraan === 'motor')
                                    <svg class="w-8 h-8 text-white mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                                    <span class="text-sm font-bold text-white tracking-widest">GELANGGANG MOTOR (RODA 2)</span>
                                @else
                                    <svg class="w-8 h-8 text-white mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                    <span class="text-sm font-bold text-white tracking-widest">GELANGGANG MOBIL (RODA 4)</span>
                                @endif
                            </div>
                        </div>

                        <!-- Plat Nomor -->
                        <div class="mb-6">
                            <label class="block text-xs font-bold text-slate-500 mb-2 uppercase tracking-wider">Plat Nomor</label>
                            <input type="text" name="plat_nomor" id="plat_nomor" required
                                class="w-full px-4 py-4 bg-slate-50 border-2 border-slate-200 focus:border-brand rounded-xl text-slate-800 text-center text-2xl font-black tracking-[0.3em] uppercase focus:outline-none focus:ring-2 focus:ring-brand/20 transition"
                                placeholder="B 1234 XYZ">
                        </div>

                        <!-- Submit -->
                        <button type="submit" id="btn-submit" class="w-full bg-brand hover:bg-brand-dark text-white font-black py-5 rounded-xl transition-all text-lg shadow-lg shadow-brand/25 hover:shadow-xl flex items-center justify-center gap-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
                            AMBIL TIKET
                        </button>
                    </form>
                </div>

                <!-- Tarif Info -->
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Tarif Berlaku</p>
                    <div class="flex gap-4">
                        <div class="flex-1 bg-slate-50 rounded-xl p-3 text-center border border-slate-100">
                            <p class="text-xs text-slate-500 font-bold uppercase">{{ $tarif->jenis_kendaraan }}</p>
                            <p class="text-lg font-black text-brand">Rp {{ number_format($tarif->tarif_per_jam) }}</p>
                            <p class="text-[10px] text-slate-400">/jam</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Emergency Button (Fixed) -->
    <button id="btn-darurat" class="fixed bottom-6 right-6 bg-red-500 hover:bg-red-600 text-white font-black px-6 py-4 rounded-2xl shadow-lg shadow-red-500/30 transition-all flex items-center gap-3 z-50 group">
        <div class="relative">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
            <div class="absolute -top-1 -right-1 w-3 h-3 bg-white rounded-full pulse-ring"></div>
        </div>
        <span class="text-sm uppercase tracking-wider">Panggil Petugas</span>
    </button>

    <!-- Emergency Modal -->
    <div id="modal-darurat" class="hidden fixed inset-0 bg-black/50 z-[60] flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 w-full max-w-sm shadow-2xl">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-lg font-black text-slate-800">Panggil Petugas</h3>
            </div>
            <p class="text-sm text-slate-500 mb-4">Petugas akan segera menghampiri lokasi Anda.</p>
            <textarea id="darurat-pesan" rows="2" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 focus:border-red-400 rounded-xl text-sm focus:outline-none transition mb-4" placeholder="Jelaskan kendala (opsional)..."></textarea>
            <div class="flex gap-3">
                <button onclick="document.getElementById('modal-darurat').classList.add('hidden')" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3 rounded-xl text-sm transition">Batal</button>
                <button id="btn-kirim-darurat" class="flex-1 bg-red-500 hover:bg-red-600 text-white font-bold py-3 rounded-xl text-sm transition">Kirim Darurat</button>
            </div>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Live Clock
    function updateClock() {
        const now = new Date();
        document.getElementById('live-clock').textContent = now.toLocaleTimeString('id-ID', {hour:'2-digit', minute:'2-digit'});
        document.getElementById('live-date').textContent = now.toLocaleDateString('id-ID', {weekday:'long', day:'numeric', month:'long', year:'numeric'});
    }
    updateClock();
    setInterval(updateClock, 1000);

    // Camera
    const video = document.getElementById('video-feed');
    const canvas = document.getElementById('photo-canvas');
    const preview = document.getElementById('photo-preview');
    const btnCapture = document.getElementById('btn-capture');
    const btnRetake = document.getElementById('btn-retake');
    const ocrStatus = document.getElementById('ocr-status');

    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment', width: 1280, height: 720 } })
        .then(s => { video.srcObject = s; })
        .catch(() => { console.log('Kamera tidak tersedia'); });

    btnCapture.addEventListener('click', function() {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
        
        preview.src = dataUrl;
        preview.classList.remove('hidden');
        document.getElementById('foto_kendaraan').value = dataUrl;
        
        btnCapture.classList.add('hidden');
        btnRetake.classList.remove('hidden');
        ocrStatus.classList.remove('hidden');

        // OCR with Tesseract
        Tesseract.recognize(dataUrl, 'eng', {})
            .then(({ data: { text } }) => {
                let cleaned = text.replace(/[^A-Za-z0-9\s]/g, '').trim().toUpperCase();
                cleaned = cleaned.replace(/\s+/g, ' ');
                if (cleaned.length >= 4) {
                    document.getElementById('plat_nomor').value = cleaned.substring(0, 15);
                }
                ocrStatus.classList.add('hidden');
            })
            .catch(() => { ocrStatus.classList.add('hidden'); });
    });

    btnRetake.addEventListener('click', function() {
        preview.classList.add('hidden');
        preview.src = '';
        btnCapture.classList.remove('hidden');
        btnRetake.classList.add('hidden');
        document.getElementById('foto_kendaraan').value = '-';
    });

    // Emergency Button
    document.getElementById('btn-darurat').addEventListener('click', function() {
        document.getElementById('modal-darurat').classList.remove('hidden');
    });

    document.getElementById('btn-kirim-darurat').addEventListener('click', function() {
        const pesan = document.getElementById('darurat-pesan').value;
        fetch('{{ route("kiosk.darurat") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
            body: JSON.stringify({ lokasi: '{{ $gerbang->nama_gerbang }}', pesan: pesan })
        })
        .then(r => r.json())
        .then(data => {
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
