<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Tiket Parkir - {{ $transaksi->kendaraan->kode_unik }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#10B981',
                            dark: '#059669',
                            light: '#34D399',
                        }
                    },
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    <style>
        body { background-color: #f1f5f9; }
        .ticket-cutout { position: relative; }
        .ticket-cutout::before, .ticket-cutout::after { content: ''; position: absolute; width: 30px; height: 30px; background-color: #f1f5f9; border-radius: 50%; top: -15px; }
        .ticket-cutout::before { left: -15px; }
        .ticket-cutout::after { right: -15px; }
        
        .barcode-container { background: white; padding: 10px; border-radius: 12px; display: inline-block; }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4">

    <!-- E-Tiket Container -->
    <div id="capture-area" class="w-full max-w-sm mx-auto bg-white rounded-3xl shadow-2xl overflow-hidden relative border border-slate-100">
        <!-- Header -->
        <div class="bg-brand text-white p-6 text-center relative overflow-hidden">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-white opacity-10 rounded-full"></div>
            <div class="absolute -left-4 -bottom-4 w-16 h-16 bg-white opacity-10 rounded-full"></div>
            <h1 class="text-3xl font-bold tracking-tight mb-1 relative z-10">par<span class="text-emerald-200">KING</span></h1>
            <p class="text-emerald-100 text-xs font-medium tracking-widest uppercase relative z-10">E-Tiket Kendaraan</p>
            
            <div class="mt-4 inline-block bg-white/20 backdrop-blur-sm px-4 py-1.5 rounded-full relative z-10 border border-white/30">
                <span class="font-mono text-xl font-bold tracking-widest">{{ $transaksi->kendaraan->kode_unik }}</span>
            </div>
        </div>

        <!-- QR Code Area -->
        <div class="ticket-cutout border-t-2 border-dashed border-slate-200 bg-white pt-8 pb-6 px-6 text-center">
            <h2 class="text-slate-500 text-[10px] uppercase tracking-widest font-bold mb-4">TUNJUKAN KODE INI SAAT KELUAR</h2>
            
            <div class="barcode-container shadow-md border border-slate-100 mb-2">
                <img id="qrcode-img" src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($transaksi->kendaraan->kode_unik) }}&color=0f172a" alt="QR Code" crossorigin="anonymous">
            </div>
            
            <p class="text-xs text-slate-400 mt-2">Atau sebutkan plat nomor Anda di gerbang keluar</p>
        </div>

        <!-- Ticket Details -->
        <div class="bg-slate-50/50 p-6 border-t border-slate-100">
            <div class="space-y-4">
                <!-- Row -->
                <div class="flex justify-between items-center">
                    <span class="text-xs text-slate-500 font-medium">Plat Nomor</span>
                    <span class="font-bold text-slate-800 bg-slate-200/50 px-3 py-1 rounded-md text-sm border border-slate-300 uppercase">
                        {{ $transaksi->kendaraan->plat_nomor }}
                    </span>
                </div>
                <!-- Row -->
                <div class="flex justify-between items-center">
                    <span class="text-xs text-slate-500 font-medium">Jenis Kendaraan</span>
                    <span class="font-bold text-slate-800 text-sm capitalize flex items-center gap-1.5">
                        @if($transaksi->kendaraan->jenis_kendaraan == 'motor')
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 17a2 2 0 100-4 2 2 0 000 4zM5 17a2 2 0 100-4 2 2 0 000 4zM15 9l-4 4-4-4"></path></svg>
                        @elseif($transaksi->kendaraan->jenis_kendaraan == 'mobil')
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h8a2 2 0 012 2v4H6V9a2 2 0 012-2z"></path><circle cx="6" cy="16" r="2" fill="currentColor"></circle><circle cx="18" cy="16" r="2" fill="currentColor"></circle></svg>
                        @else
                            🚙
                        @endif
                        {{ $transaksi->kendaraan->jenis_kendaraan }}
                    </span>
                </div>
                <!-- Row -->
                <div class="flex justify-between items-center">
                    <span class="text-xs text-slate-500 font-medium">Waktu Masuk</span>
                    <span class="font-bold text-slate-800 text-sm">{{ $transaksi->waktu_masuk->format('d M Y, H:i') }}</span>
                </div>
                <!-- Row -->
                <div class="flex justify-between items-center">
                    <span class="text-xs text-slate-500 font-medium">Area Parkir</span>
                    <span class="font-bold text-emerald-600 text-sm">{{ $transaksi->area->nama_area }}</span>
                </div>
                <!-- Row -->
                <div class="flex justify-between items-center">
                    <span class="text-xs text-slate-500 font-medium">Tarif Dasar</span>
                    <span class="font-bold text-slate-800 text-sm">Rp {{ number_format($transaksi->tarif->tarif_per_jam) }}/jam</span>
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t border-slate-200 text-center">
                <p class="text-[10px] text-slate-400">Harap simpan/screenshot tiket ini dengan baik.<br/>Segala kehilangan barang bukan tanggung jawab pengelola.</p>
            </div>
        </div>
    </div>

    <!-- Actions Area -->
    <div class="w-full max-w-sm mx-auto mt-6 flex flex-col gap-3">
        <button id="btn-download" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl transition-all flex justify-center items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Unduh/Screenshot Tiket
        </button>
        <p class="text-[11px] text-slate-500 text-center flex items-center justify-center gap-1">
            <svg class="w-3.5 h-3.5 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            Valid dan Resmi oleh parKING System
        </p>
    </div>

    <!-- Notification Toast -->
    <div id="toast" class="fixed bottom-4 left-1/2 transform -translate-x-1/2 bg-slate-900 text-white px-6 py-3 rounded-full text-sm font-medium shadow-2xl opacity-0 transition-opacity duration-300 pointer-events-none flex items-center gap-2 z-50">
        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        <span>Tiket berhasil diunduh!</span>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // QR Code is generated via img tag above instead of library to ensure html2canvas can capture it properly

            // Handle Download Button
            const btnDownload = document.getElementById('btn-download');
            const captureArea = document.getElementById('capture-area');
            const toast = document.getElementById('toast');

            btnDownload.addEventListener('click', async function() {
                // Tweak styles slightly for better image output
                const originalShadow = captureArea.style.boxShadow;
                captureArea.style.boxShadow = 'none';
                
                try {
                    // Set loading state
                    const originalBtnContent = btnDownload.innerHTML;
                    btnDownload.innerHTML = `<svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...`;
                    btnDownload.disabled = true;

                    // Capture HTML as canvas
                    const canvas = await html2canvas(captureArea, {
                        scale: 2, // Higher resolution
                        backgroundColor: null,
                        useCORS: true,
                        logging: false
                    });

                    // Restore styles
                    captureArea.style.boxShadow = originalShadow;

                    // Create Download Link
                    const image = canvas.toDataURL("image/png");
                    const link = document.createElement('a');
                    link.download = `Tiket-Parkir-{{ $transaksi->kendaraan->kode_unik }}.png`;
                    link.href = image;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);

                    // Show success
                    showToast();
                } catch (error) {
                    console.error("Failed to capture image", error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Gagal mengunduh tiket. Silakan screenshot layar ini manual.',
                        confirmButtonColor: '#2563eb'
                    });
                } finally {
                    btnDownload.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg> Unduh/Screenshot Tiket`;
                    btnDownload.disabled = false;
                }
            });

            function showToast() {
                toast.classList.remove('opacity-0');
                toast.classList.add('opacity-100');
                setTimeout(() => {
                    toast.classList.remove('opacity-100');
                    toast.classList.add('opacity-0');
                }, 3000);
            }
        });
    </script>
</body>
</html>
