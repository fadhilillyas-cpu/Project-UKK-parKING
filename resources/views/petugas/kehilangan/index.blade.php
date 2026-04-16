@extends('layouts.app')
@section('title', 'SOP Kehilangan Tiket')
@section('content')
<div class="px-8 py-6 h-full flex flex-col">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3 text-slate-500 dark:text-gray-400 text-sm">
            <span>Operasional</span>
            <span>/</span>
            <span class="text-slate-800 dark:text-white font-medium">SOP Kehilangan Tiket</span>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 px-4 py-4 rounded-xl mb-6 text-sm font-medium flex items-center gap-2 shadow-lg shadow-emerald-500/10">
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

    @if($errors->any())
        <div class="bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 px-4 py-4 rounded-xl mb-6 text-sm font-medium flex-col gap-2">
            <div class="flex items-center gap-2 mb-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-bold">Gagal memproses formulir:</span>
            </div>
            <ul class="list-disc list-inside ml-7 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 flex-1">
        
        <!-- Search Panel -->
        <div class="lg:col-span-1 flex flex-col gap-6">
            <div class="bg-white dark:bg-dark-panel p-6 rounded-2xl border border-slate-200 dark:border-dark-lighter shadow-sm">
                <h3 class="text-[14px] font-bold text-slate-800 dark:text-white mb-2">1. Validasi Kendaraan</h3>
                <p class="text-xs text-slate-500 dark:text-gray-400 mb-4">Cari kendaraan berdasarkan plat nomor yang dilaporkan hilang karcis.</p>
                
                <div class="flex gap-2">
                    <input type="text" id="search-plat" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl text-sm text-center font-black tracking-widest text-slate-800 dark:text-white uppercase focus:outline-none focus:border-brand transition" placeholder="B 1234 XYZ">
                    <button id="btn-search" class="bg-brand hover:bg-brand-dark text-white px-4 py-3 rounded-xl font-bold transition shadow-[0_4px_10px_rgba(37,99,235,0.3)]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </button>
                </div>
            </div>

            <!-- Search Results List -->
            <div id="search-results" class="bg-white dark:bg-dark-panel p-4 rounded-2xl border border-slate-200 dark:border-dark-lighter shadow-sm flex-1 hidden flex-col gap-3 overflow-y-auto">
                <p class="text-xs font-bold text-slate-400 dark:text-gray-500 uppercase tracking-widest px-2">Hasil Pencarian</p>
                <div id="result-items" class="space-y-3"></div>
            </div>
            
            <div id="search-empty" class="bg-white dark:bg-dark-panel p-6 rounded-2xl border border-slate-200 dark:border-dark-lighter shadow-sm flex-1 flex flex-col items-center justify-center text-center">
                <svg class="w-12 h-12 text-slate-200 dark:text-[#333] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 21h7a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v11m0 5l4.879-4.879m0 0a3 3 0 104.243-4.242 3 3 0 00-4.243 4.242z"></path></svg>
                <p class="text-xs text-slate-500 dark:text-gray-500">Hasil pencarian akan tampil di sini</p>
            </div>
        </div>

        <!-- SOP Form Panel -->
        <div class="lg:col-span-2 relative">
            <div id="sop-overlay" class="absolute inset-0 bg-white/60 dark:bg-black/60 backdrop-blur-[2px] z-50 flex items-center justify-center rounded-2xl">
                <div class="bg-white dark:bg-dark-panel px-6 py-4 rounded-xl border border-slate-200 dark:border-[#333] shadow-lg flex items-center gap-3">
                    <svg class="w-6 h-6 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    <span class="text-sm font-bold text-slate-700 dark:text-gray-300">Pilih kendaraan dari hasil pencarian di panel kiri.</span>
                </div>
            </div>

            <form id="form-sop" method="POST" class="bg-white dark:bg-dark-panel rounded-2xl border border-slate-200 dark:border-dark-lighter shadow-sm flex flex-col h-full overflow-hidden">
                @csrf
                <div class="p-6 border-b border-slate-200 dark:border-[#2a2a2a] bg-slate-50 dark:bg-[#121212]">
                    <div class="flex items-center gap-3 mb-2">
                        <span class="bg-red-500 text-white text-[10px] font-black uppercase tracking-widest px-2 py-1 rounded">Denda Rp 50.000 + Tarif Parkir</span>
                    </div>
                    <h2 class="text-xl font-black text-slate-800 dark:text-white">2. Prosedur Klaim Kendaraan</h2>
                    <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">Lengkapi data STNK dan KTP sesuai aturan kehilangan tiket.</p>
                </div>

                <div class="p-6 flex-1 overflow-y-auto space-y-6">
                    <!-- Selected Vehicle Data -->
                    <div class="bg-slate-50 dark:bg-[#1a1a1c] rounded-xl p-4 border border-slate-200 dark:border-[#333] flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-slate-400 dark:text-gray-500 tracking-widest mb-1">Kendaraan Terpilih</p>
                            <h3 class="text-xl font-black text-slate-800 dark:text-white tracking-widest" id="sel-plat">-</h3>
                            <p class="text-xs text-slate-600 dark:text-gray-400 font-medium mt-1">Waktu Masuk: <span id="sel-masuk">-</span></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] uppercase font-bold text-slate-400 dark:text-gray-500 tracking-widest mb-1">Total Biaya (Inc. Denda)</p>
                            <h3 class="text-2xl font-black text-brand" id="sel-biaya">Rp 0</h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Nama Pelapor Klaim</label>
                                <input type="text" name="nama_pelapor" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand" required placeholder="Sesuai KTP">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">No. Identitas (KTP/SIM)</label>
                                <input type="text" name="no_identitas" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand font-mono" required placeholder="NIK KTP">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">No. STNK Kendaraan</label>
                                <input type="text" name="no_stnk" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand font-mono" required placeholder="No Registrasi BPKB/STNK">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Keterangan Tambahan (Opsional)</label>
                                <textarea name="keterangan" rows="2" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand" placeholder="-"></textarea>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Foto Bukti STNK</label>
                                <div class="bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl relative overflow-hidden aspect-video flex items-center justify-center group cursor-pointer" onclick="capturePhoto('stnk')">
                                    <video id="vid-stnk" autoplay playsinline class="hidden w-full h-full object-cover absolute inset-0"></video>
                                    <img id="img-stnk" class="hidden w-full h-full object-cover absolute inset-0 z-10" />
                                    <div class="z-20 text-center pointer-events-none" id="ph-stnk">
                                        <svg class="w-8 h-8 text-slate-400 mx-auto mb-2 group-hover:text-brand transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                        <span class="text-xs font-bold text-slate-500">Ketuk untuk Foto Kamera</span>
                                    </div>
                                    <input type="hidden" name="foto_stnk" id="val-stnk" required>
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Foto Bukti KTP Pelapor</label>
                                <div class="bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-xl relative overflow-hidden aspect-video flex items-center justify-center group cursor-pointer" onclick="capturePhoto('ktp')">
                                    <video id="vid-ktp" autoplay playsinline class="hidden w-full h-full object-cover absolute inset-0"></video>
                                    <img id="img-ktp" class="hidden w-full h-full object-cover absolute inset-0 z-10" />
                                    <div class="z-20 text-center pointer-events-none" id="ph-ktp">
                                        <svg class="w-8 h-8 text-slate-400 mx-auto mb-2 group-hover:text-brand transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path></svg>
                                        <span class="text-xs font-bold text-slate-500">Ketuk untuk Foto Kamera</span>
                                    </div>
                                    <input type="hidden" name="foto_ktp" id="val-ktp" required>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 border-t border-slate-200 dark:border-[#2a2a2a] bg-slate-50 dark:bg-[#121212] flex justify-end gap-3">
                    <button type="button" onclick="resetForm()" class="bg-slate-200 dark:bg-[#333] hover:bg-slate-300 dark:hover:bg-[#444] text-slate-700 dark:text-gray-300 font-bold px-6 py-3 rounded-xl text-sm transition">Batal</button>
                    <button type="submit" class="bg-brand hover:bg-brand-dark text-white font-bold px-8 py-3 rounded-xl text-sm transition shadow-[0_4px_15px_rgba(37,99,235,0.3)] shadow-[0_4px_15px_rgba(37,99,235,0.3)] hover:shadow-[0_6px_20px_rgba(37,99,235,0.4)] flex items-center gap-2">
                        PROSES KLAIM & BUKA GATE (5 DETIK)
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Camera -->
<div id="modal-kamera" class="hidden fixed inset-0 bg-black/80 z-[100] flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-black border border-[#333] rounded-2xl w-full max-w-2xl overflow-hidden shadow-2xl relative">
        <video id="modal-video" autoplay playsinline class="w-full aspect-[4/3] object-cover"></video>
        <button type="button" id="btn-shoot" class="absolute bottom-6 left-1/2 -translate-x-1/2 w-16 h-16 bg-white rounded-full border-4 border-slate-300 hover:scale-105 transition-transform flex items-center justify-center shadow-[0_0_20px_rgba(255,255,255,0.5)]"></button>
        <button type="button" onclick="closeCamera()" class="absolute top-4 right-4 w-10 h-10 bg-black/50 text-white rounded-full flex items-center justify-center hover:bg-red-500 transition-colors">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>
    <canvas id="hidden-canvas" class="hidden"></canvas>
</div>

<script>
let currentStream = null;
let currentTarget = null;
const csrf = '{{ csrf_token() }}';

document.getElementById('btn-search').addEventListener('click', () => {
    const plat = document.getElementById('search-plat').value.trim();
    if (!plat) return;

    document.getElementById('search-empty').classList.add('hidden');
    const resBox = document.getElementById('search-results');
    resBox.classList.remove('hidden');
    document.getElementById('result-items').innerHTML = '<div class="text-center py-4 text-xs text-slate-500">Mencari kendaraan...</div>';

    fetch('{{ route("petugas.api.cari.plat") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrf
        },
        body: JSON.stringify({ plat_nomor: plat })
    }).then(r => r.json()).then(data => {
        if (!data.success) {
            document.getElementById('result-items').innerHTML = `<div class="bg-red-50 dark:bg-red-500/10 text-red-500 text-xs p-3 rounded-lg text-center font-bold">${data.message}</div>`;
            return;
        }

        let html = '';
        data.items.forEach(item => {
            html += `
            <div class="bg-slate-50 dark:bg-[#1a1a1c] border border-slate-200 dark:border-[#333] rounded-xl p-3 cursor-pointer hover:border-brand transition group" onclick="selectVehicle('${item.id}', '${item.plat_nomor}', '${item.waktu_masuk}', ${item.estimasi})">
                <div class="flex items-center gap-3">
                    <img src="${item.foto}" class="w-16 h-12 object-cover rounded shadow-sm bg-slate-200" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=\\'http://www.w3.org/2000/svg\\' fill=\\'%23ccc\\' viewBox=\\'0 0 24 24\\'><path d=\\'M21 19V5c0-1.1-.9-2-2-2H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2zM8.5 13.5l2.5 3.01L14.5 12l4.5 6H5l3.5-4.5z\\'/></svg>'">
                    <div class="flex-1">
                        <h4 class="text-sm font-black text-slate-800 dark:text-white tracking-widest group-hover:text-brand transition-colors">${item.plat_nomor}</h4>
                        <p class="text-[10px] text-slate-500 mt-0.5">Masuk: ${item.waktu_masuk}</p>
                    </div>
                </div>
            </div>`;
        });
        document.getElementById('result-items').innerHTML = html;
    });
});

function selectVehicle(id, plat, waktu, estimasi) {
    document.getElementById('sop-overlay').classList.add('hidden');
    document.getElementById('sel-plat').textContent = plat;
    document.getElementById('sel-masuk').textContent = waktu;
    document.getElementById('sel-biaya').textContent = 'Rp ' + estimasi.toLocaleString('id-ID');
    
    document.getElementById('form-sop').action = `/petugas/kehilangan/${id}`;
}

function resetForm() {
    document.getElementById('sop-overlay').classList.remove('hidden');
    document.getElementById('form-sop').reset();
    ['stnk', 'ktp'].forEach(t => {
        document.getElementById(`img-${t}`).classList.add('hidden');
        document.getElementById(`img-${t}`).src = '';
        document.getElementById(`ph-${t}`).classList.remove('hidden');
        document.getElementById(`val-${t}`).value = '';
    });
}

// Camera Functionality
const modalVid = document.getElementById('modal-video');
const canvas = document.getElementById('hidden-canvas');

function capturePhoto(target) {
    currentTarget = target;
    document.getElementById('modal-kamera').classList.remove('hidden');
    
    navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
        .then(stream => {
            currentStream = stream;
            modalVid.srcObject = stream;
        })
        .catch(err => {
            Swal.fire({
                icon: 'error',
                title: 'Kamera Gagal',
                text: 'Akses kamera ditolak atau tidak tersedia.',
                confirmButtonColor: '#2563eb'
            });
            closeCamera();
        });
}

function closeCamera() {
    document.getElementById('modal-kamera').classList.add('hidden');
    if (currentStream) {
        currentStream.getTracks().forEach(track => track.stop());
    }
}

document.getElementById('btn-shoot').addEventListener('click', () => {
    canvas.width = modalVid.videoWidth;
    canvas.height = modalVid.videoHeight;
    canvas.getContext('2d').drawImage(modalVid, 0, 0);
    const dataUrl = canvas.toDataURL('image/jpeg', 0.8);
    
    document.getElementById(`val-${currentTarget}`).value = dataUrl;
    document.getElementById(`img-${currentTarget}`).src = dataUrl;
    document.getElementById(`img-${currentTarget}`).classList.remove('hidden');
    document.getElementById(`ph-${currentTarget}`).classList.add('hidden');
    
    closeCamera();
});
</script>
@endsection
