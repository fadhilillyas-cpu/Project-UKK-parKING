@extends('layouts.app')
@section('title', 'Kendaraan Masuk')
@section('content')
<div class="px-8 py-6 h-full flex flex-col">
    <!-- Clean Minimalist Header -->
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-xs uppercase tracking-widest text-gray-500 font-bold mb-1">Stasiun Portal A</h2>
            <h1 class="text-3xl text-slate-800 dark:text-white font-black">Gate Kedatangan Baru</h1>
        </div>
        <div id="camera-status" class="flex items-center gap-2">
            <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span></span>
            <span class="text-[10px] font-semibold text-emerald-500 uppercase tracking-widest">Koneksi Stream Sukses</span>
        </div>
    </div>

    @if(session('error'))
        <div class="bg-red-500/10 border border-red-500/20 text-red-500 px-4 py-3 rounded-xl mb-6 text-sm font-medium flex items-center gap-2 shadow-sm">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left Column: Camera and form (minimalist) -->
        <div class="lg:col-span-4 flex flex-col gap-6">
            
            <div class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter overflow-hidden relative shadow-lg dark:shadow-lg dark:shadow-[0_0_20px_rgba(0,0,0,0.5)]">
                <!-- Inner Camera Canvas -->
                <div class="relative bg-slate-900 aspect-[4/3] flex items-center justify-center overflow-hidden border-b border-slate-200 dark:border-dark-lighter group">
                    <video id="video-feed" autoplay playsinline class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity"></video>
                    <canvas id="photo-canvas" class="hidden"></canvas>
                    <img id="photo-preview" class="hidden w-full h-full object-cover absolute inset-0 z-10 opacity-50" />
                    <div id="crosshair" class="absolute inset-0 pointer-events-none z-20 flex mix-blend-color-dodge items-center justify-center">
                        <div class="w-48 h-16 border-2 border-brand/50 border-dashed rounded relative"></div>
                    </div>
                </div>

                <div class="p-5 flex flex-col gap-2">
                    <button type="button" id="btn-capture" class="w-full bg-brand hover:bg-brand-dark text-white font-bold py-3.5 rounded-xl transition-all flex items-center justify-center gap-2 group">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                        Eksekusi Snap & OCR AI
                    </button>
                    <button type="button" id="btn-retake" class="hidden w-full bg-slate-50 dark:bg-[#121212] hover:bg-slate-50 dark:hover:bg-[#1a1a1c] border border-slate-200 dark:border-[#333] text-slate-600 dark:text-gray-300 py-3.5 rounded-xl text-sm font-bold transition-colors">
                        Penghancuran Data (Retake)
                    </button>
                </div>
                
                <div id="ocr-status" class="hidden absolute inset-0 bg-slate-50 dark:bg-[#161618]/90 backdrop-blur-md z-30 flex flex-col items-center justify-center text-slate-800 dark:text-white p-6 text-center border border-brand/30">
                    <div class="w-10 h-10 border-4 border-brand/30 border-t-brand rounded-full animate-spin mb-4"></div>
                    <h4 class="font-mono text-xs font-bold uppercase tracking-widest text-brand">Sinkronisasi Tesseract Engine..</h4>
                </div>
            </div>

            <!-- Formulir Data Fisik -->
            <div class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter p-6 flex flex-col gap-6">
                <form action="{{ route('petugas.masuk.proses') }}" method="POST" id="form-masuk" class="flex flex-col gap-5">
                    @csrf
                    <input type="hidden" name="foto_kendaraan" id="foto_kendaraan_input" required>
                    
                    <div class="relative">
                        <div class="flex justify-between items-center mb-1">
                            <label class="text-[10px] uppercase font-bold text-slate-500 dark:text-gray-400">Interpretasi Objek Fisik (Plat)</label>
                            <span id="plat-badge" class="hidden uppercase tracking-widest text-[8px] bg-brand/10 text-brand px-2 py-0.5 rounded border border-brand/20">Auto AI</span>
                        </div>
                        <input type="text" name="plat_nomor" id="plat_nomor" class="w-full px-4 py-4 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] focus:border-brand rounded-xl text-slate-800 dark:text-white font-mono font-bold text-2xl uppercase shadow-inner text-center tracking-widest focus:outline-none" placeholder="___-____-___" required>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <label class="flex flex-col items-center gap-2 p-3 border border-slate-200 dark:border-[#333] bg-slate-50 dark:bg-[#121212] rounded-xl cursor-pointer hover:border-gray-500 transition-colors group">
                            <input type="radio" name="jenis_kendaraan" value="motor" class="hidden w-0" checked>
                            <svg class="w-6 h-6 text-gray-500 group-hover:text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 17a2 2 0 100-4 2 2 0 000 4zM5 17a2 2 0 100-4 2 2 0 000 4zM15 9l-4 4-4-4"></path></svg>
                            <span class="text-[10px] font-bold text-slate-500 dark:text-gray-400 uppercase tracking-widest group-[&:has(input:checked)]:text-brand">Motor</span>
                        </label>
                        <label class="flex flex-col items-center gap-2 p-3 border border-slate-200 dark:border-[#333] bg-slate-50 dark:bg-[#121212] rounded-xl cursor-pointer hover:border-gray-500 transition-colors group">
                            <input type="radio" name="jenis_kendaraan" value="mobil" class="hidden w-0">
                            <svg class="w-6 h-6 text-gray-500 group-hover:text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h8a2 2 0 012 2v4H6V9a2 2 0 012-2z"></path><circle cx="6" cy="16" r="2" fill="currentColor"></circle><circle cx="18" cy="16" r="2" fill="currentColor"></circle></svg>
                            <span class="text-[10px] font-bold text-slate-500 dark:text-gray-400 uppercase tracking-widest group-[&:has(input:checked)]:text-brand">Mobil Sedan</span>
                        </label>
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Alokasi Lahan Tujuan</label>
                        <select name="id_area" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl text-slate-800 dark:text-white font-medium text-sm focus:outline-none focus:border-brand transition appearance-none" required>
                            @forelse($areas as $area)
                                <option value="{{ $area->id_area }}">{{ $area->nama_area }} (SISA {{ $area->kapasitas - $area->terisi }} SLOT KOSONG)</option>
                            @empty
                                <option disabled>ALERT: DENAH KOSONG TOTAL!</option>
                            @endforelse
                        </select>
                    </div>

                    <!-- Invisible inputs for tipe_tiket just default to digital to avoid clutter -->
                    <input type="hidden" name="tipe_tiket" value="digital">

                    <button type="submit" id="btn-submit" class="mt-2 w-full bg-brand text-white font-black hover:opacity-80 py-4 rounded-xl transition-all shadow-[0_0_15px_rgba(37,99,235,0.3)] disabled:opacity-30 disabled:shadow-none flex items-center justify-center gap-2" disabled>
                        TULIS KODE TIKET & BUKA PORTAL
                    </button>
                    <p class="text-[8px] uppercase tracking-widest text-center text-gray-500 font-bold">Harap Snap Foto untuk aktivasi tombol</p>
                </form>
            </div>
        </div>

        <!-- Right Side - Log Kendaraan Modern minimal table -->
        <div class="lg:col-span-8 flex flex-col">
            <div class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter h-full flex flex-col">
                <div class="p-6 border-b border-slate-200 dark:border-[#2a2a2a] flex justify-between items-center">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-800 dark:text-white">Log Pengendalian Tiket Sementara</h3>
                        <p class="text-[10px] text-gray-500 uppercase mt-0.5 tracking-wider">{{ $transaksiMasuk->count() }} Data Aktif (Menggantung pada Sistem CCTV)</p>
                    </div>
                    <span class="text-gray-500"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path></svg></span>
                </div>
                <div class="overflow-x-auto flex-1">
                    <table class="w-full text-left border-collapse border-spacing-0">
                        <thead>
                            <tr class="text-[9px] uppercase tracking-widest text-gray-500 bg-slate-50 dark:bg-[#161616]">
                                <th class="p-4 border-b border-slate-200 dark:border-[#2a2a2a] pl-6 font-bold w-1/4">Digital Hash (Tiket)</th>
                                <th class="p-4 border-b border-slate-200 dark:border-[#2a2a2a] font-bold w-1/4">Plat Terinterpretasi</th>
                                <th class="p-4 border-b border-slate-200 dark:border-[#2a2a2a] font-bold w-1/6">Sub-Kelas</th>
                                <th class="p-4 border-b border-slate-200 dark:border-[#2a2a2a] font-bold">Bukti Foto Lensa</th>
                                <th class="p-4 border-b border-slate-200 dark:border-[#2a2a2a] text-right font-bold pr-6">Capture Pukul</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksiMasuk as $t)
                                <tr class="hover:bg-slate-50 dark:hover:bg-[#1a1a1c] transition-colors group">
                                    <td class="p-4 border-b border-slate-200 dark:border-[#2a2a2a]/30 pl-6">
                                        <span class="font-mono text-brand bg-brand/10 px-2 py-0.5 rounded text-xs font-bold">{{ $t->kendaraan->kode_unik }}</span>
                                    </td>
                                    <td class="p-4 border-b border-slate-200 dark:border-[#2a2a2a]/30">
                                        <span class="text-slate-800 dark:text-white text-xs font-bold">{{ $t->kendaraan->plat_nomor }}</span>
                                    </td>
                                    <td class="p-4 border-b border-slate-200 dark:border-[#2a2a2a]/30 text-xs text-slate-500 dark:text-gray-400 capitalize">
                                        {{ $t->kendaraan->jenis_kendaraan }}
                                    </td>
                                    <td class="p-4 border-b border-slate-200 dark:border-[#2a2a2a]/30">
                                        @if($t->kendaraan->foto_kendaraan)
                                            <div class="w-14 h-9 rounded bg-slate-50 dark:bg-[#121212] overflow-hidden border border-slate-200 dark:border-[#333] flex justify-center items-center shadow-inner group-hover:border-brand/50">
                                                <img src="{{ $t->kendaraan->foto_kendaraan }}" class="w-full h-full object-cover">
                                            </div>
                                        @else
                                            <span class="text-[10px] text-red-500 uppercase font-mono">Corrupted</span>
                                        @endif
                                    </td>
                                    <td class="p-4 border-b border-slate-200 dark:border-[#2a2a2a]/30 text-right pr-6">
                                        <span class="text-xs font-mono text-slate-600 dark:text-gray-300 font-bold">{{ $t->waktu_masuk->format('H:i') }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-20 text-center flex-col justify-center items-center">
                                        <p class="text-gray-500 text-xs font-mono">- MATRIX MENGAMBANG, HALAMAN KOSONG -</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Tesseract JS logic sama cuman hapus class class yg tdk perlu -->
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('video-feed');
            const canvas = document.getElementById('photo-canvas');
            const photoPreview = document.getElementById('photo-preview');
            const btnCapture = document.getElementById('btn-capture');
            const btnRetake = document.getElementById('btn-retake');
            const crosshair = document.getElementById('crosshair');
            const fotoInput = document.getElementById('foto_kendaraan_input');
            const platInput = document.getElementById('plat_nomor');
            const btnSubmit = document.getElementById('btn-submit');
            const ocrStatus = document.getElementById('ocr-status');
            const platBadge = document.getElementById('plat-badge');
            
            let stream = null;

            async function startCamera() {
                try {
                    stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } });
                    video.srcObject = stream;
                } catch (err) {
                    btnSubmit.disabled = false;
                    platInput.placeholder = "KAMERA RUSAK, ISI MANUAL";
                }
            }
            startCamera();

            btnCapture.addEventListener('click', async function() {
                if(!stream) return;
                const context = canvas.getContext('2d');
                canvas.width = video.videoWidth;
                canvas.height = video.videoHeight;
                context.drawImage(video, 0, 0, canvas.width, canvas.height);
                const photoData = canvas.toDataURL('image/jpeg', 0.8);
                
                photoPreview.src = photoData;
                photoPreview.classList.remove('hidden');
                crosshair.classList.add('hidden');
                btnCapture.classList.add('hidden');
                btnRetake.classList.remove('hidden');
                ocrStatus.classList.remove('hidden');
                
                fotoInput.value = photoData;
                btnSubmit.disabled = false;

                try {
                    const worker = await Tesseract.createWorker('eng');
                    const { data: { text } } = await worker.recognize(photoData);
                    await worker.terminate();
                    ocrStatus.classList.add('hidden');
                    
                    let cleanText = text.replace(/[^a-zA-Z0-9\s]/g, '').trim().toUpperCase();
                    let words = cleanText.split('\n');
                    let suspectPlate = words.reduce((a, b) => a.length > b.length ? a : b, "");
                    
                    if(suspectPlate && suspectPlate.length >= 3) {
                        platInput.value = suspectPlate;
                        platBadge.classList.remove('hidden');
                    } else {
                        platInput.focus();
                        platBadge.classList.add('hidden');
                    }
                } catch (e) {
                    ocrStatus.classList.add('hidden');
                    platInput.focus();
                }
            });

            btnRetake.addEventListener('click', function() {
                photoPreview.classList.add('hidden');
                photoPreview.src = '';
                crosshair.classList.remove('hidden');
                btnCapture.classList.remove('hidden');
                btnRetake.classList.add('hidden');
                fotoInput.value = '';
                platInput.value = '';
                platBadge.classList.add('hidden');
                btnSubmit.disabled = true;
            });
            
            document.getElementById('form-masuk').addEventListener('submit', function() {
                platInput.value = platInput.value.replace(/[^a-zA-Z0-9\s]/g, '').toUpperCase().trim();
                btnSubmit.innerText = 'Transmisi Data...';
            });
            
            // Highlight check custom radio
            document.querySelectorAll('input[type="radio"]').forEach(radio => {
                radio.addEventListener('change', function(e) {
                    document.querySelectorAll('input[type="radio"]').forEach(r => {
                        r.parentElement.classList.remove('border-brand');
                    });
                    if(e.target.checked) e.target.parentElement.classList.add('border-brand');
                });
            });
        });
    </script>
</div>
@endsection
