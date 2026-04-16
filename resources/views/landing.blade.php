<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>parKING - Smart Parking Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            DEFAULT: '#10B981', // Emerald 500
                            dark: '#047857',
                            light: '#D1FAE5',
                        },
                        dark: {
                            DEFAULT: '#0F172A', // Slate 900
                            lighter: '#1E293B',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'blob': 'blob 7s infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-20px)' },
                        },
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-panel {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
    </style>
</head>
<body class="bg-dark text-slate-300 font-sans antialiased overflow-x-hidden selection:bg-brand selection:text-white">

    <!-- Background Ornaments -->
    <div class="fixed inset-0 w-full h-full overflow-hidden -z-10 pointer-events-none">
        <div class="absolute top-[-10%] left-[-10%] w-[500px] h-[500px] bg-brand rounded-full mix-blend-screen filter blur-[120px] opacity-20 animate-blob"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[600px] h-[600px] bg-blue-600 rounded-full mix-blend-screen filter blur-[150px] opacity-20 animate-blob animation-delay-2000" style="animation-delay: 2s;"></div>
        <div class="absolute top-[40%] left-[30%] w-[400px] h-[400px] bg-purple-600 rounded-full mix-blend-screen filter blur-[150px] opacity-20 animate-blob animation-delay-4000" style="animation-delay: 4s;"></div>
    </div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 transition-all duration-300 glass-panel border-b border-white/5 py-4">
        <div class="container mx-auto px-6 lg:px-12 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-brand text-white p-2 rounded-xl shadow-lg shadow-brand/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                </div>
                <span class="text-xl md:text-2xl font-bold text-white tracking-tight">par<span class="text-brand">KING</span></span>
            </div>
            <div class="hidden md:flex gap-8 items-center text-sm font-medium">
                <a href="#beranda" class="hover:text-brand transition-colors">Beranda</a>
                <a href="#fitur" class="hover:text-brand transition-colors">Fitur</a>
                <a href="#informasi" class="hover:text-brand transition-colors">Informasi</a>
                <a href="{{ route('login') }}" class="px-6 py-2.5 bg-white text-dark hover:bg-brand hover:text-white rounded-full font-semibold transition-all shadow-lg hover:shadow-brand/25 flex items-center gap-2 group">
                    <span>Login Sistem</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
            <div class="md:hidden">
                 <a href="{{ route('login') }}" class="px-4 py-2 bg-brand text-white rounded-full font-semibold transition-all text-sm">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="relative pt-32 pb-20 lg:pt-48 lg:pb-32 2xl:pt-56">
        <div class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="flex flex-col lg:flex-row items-center gap-16">
                <div class="w-full lg:w-1/2 space-y-8">
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel text-brand text-sm font-semibold border-brand/20">
                        <span class="relative flex h-3 w-3">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-3 w-3 bg-brand"></span>
                        </span>
                        Sistem Parkir Generasi Berikutnya
                    </div>
                    <h1 class="text-5xl lg:text-7xl font-extrabold text-white leading-[1.1] tracking-tight">
                        Otomatisasi <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand to-emerald-300">Parkir Pintar</span><br>
                        & Terintegrasi
                    </h1>
                    <p class="text-lg lg:text-xl text-slate-400 max-w-xl leading-relaxed">
                        Tingkatkan efisiensi dan keamanan area parkir Anda dengan teknologi kamera mutakhir, sistem barcode dinamis, dan pencetakan struk instan.
                    </p>
                    <div class="flex flex-wrap gap-4 pt-4">
                        <a href="#fitur" class="px-8 py-4 bg-brand hover:bg-brand-dark text-white rounded-full font-bold transition-all shadow-[0_0_20px_rgba(16,185,129,0.3)] hover:shadow-[0_0_30px_rgba(16,185,129,0.5)]">
                            Jelajahi Fitur
                        </a>
                        <a href="#informasi" class="px-8 py-4 glass-panel hover:bg-white/10 text-white rounded-full font-bold transition-all">
                            Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                
                <!-- Hero Image or Graphic -->
                <div class="w-full lg:w-1/2 relative lg:h-[600px] flex justify-center items-center mt-10 lg:mt-0">
                   <div class="relative w-full max-w-md lg:max-w-lg aspect-square bg-gradient-to-tr from-brand/20 to-blue-500/20 rounded-full flex items-center justify-center animate-float">
                        <div class="absolute inset-4 glass-panel rounded-full border-white/5"></div>
                        <div class="relative z-10 glass-panel p-6 lg:p-8 rounded-3xl shadow-2xl border-white/10 backdrop-blur-xl rotate-3 hover:rotate-0 transition-transform duration-500">
                            <!-- Mockup UI Ticket -->
                            <div class="bg-white rounded-xl p-6 shadow-xl w-64 rotate-[-6deg] hover:rotate-0 transition-transform duration-300">
                                <div class="flex justify-between items-center border-b-2 border-dashed border-slate-200 pb-4 mb-4">
                                    <div class="text-slate-900 font-bold text-lg">E-Tiket</div>
                                    <div class="bg-brand/10 text-brand px-2 py-1 rounded text-xs font-bold">Mobil</div>
                                </div>
                                <div class="bg-slate-100 rounded-lg h-32 flex items-center justify-center mb-4 overflow-hidden relative">
                                    <!-- QR Code Image -->
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=PARKING-SMART" alt="QR" class="w-24 h-24 mix-blend-multiply opacity-80" />
                                </div>
                                <div class="text-center">
                                    <div class="text-slate-400 text-xs">Nomor Kendaraan</div>
                                    <div class="text-slate-900 font-bold text-xl tracking-wider">B 1234 XYZ</div>
                                </div>
                            </div>
                        </div>
                   </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="py-24 bg-dark-lighter/50 relative border-y border-white/5">
        <div class="container mx-auto px-6 lg:px-12 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-16 space-y-4">
                <h2 class="text-brand font-bold tracking-widest text-sm uppercase">Keunggulan Sistem</h2>
                <h3 class="text-3xl md:text-5xl font-bold text-white">Fitur Pintar par<span class="text-brand">KING</span></h3>
                <p class="text-slate-400 text-lg">Sistem kami dilengkapi dengan teknologi terkini untuk memastikan operasional yang cepat, aman, dan tanpa hambatan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Feature 1 -->
                <div class="glass-panel p-8 rounded-3xl feature-card transition-all duration-300 group">
                    <div class="w-14 h-14 bg-brand/20 text-brand rounded-2xl flex items-center justify-center mb-6 group-hover:bg-brand group-hover:text-white transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Integrasi Kamera</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Pencatatan foto kendaraan secara otomatis saat masuk dan keluar untuk keamanan tingkat tinggi dan verifikasi instan.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glass-panel p-8 rounded-3xl feature-card transition-all duration-300 group">
                    <div class="w-14 h-14 bg-blue-500/20 text-blue-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-500 group-hover:text-white transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">QR Code Tiket</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Pengenalan tiket fisik maupun E-Tiket berbasis QR Code publik untuk proses check-in / check-out yang sangat cepat.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass-panel p-8 rounded-3xl feature-card transition-all duration-300 group">
                    <div class="w-14 h-14 bg-purple-500/20 text-purple-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-purple-500 group-hover:text-white transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Otomatisasi Harga</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Kalkulasi biaya parkir real-time berdasarkan durasi dan jenis kendaraan dengan tarif yang telah dikonfigurasi otomatis.</p>
                </div>

                <!-- Feature 4 -->
                <div class="glass-panel p-8 rounded-3xl feature-card transition-all duration-300 group">
                    <div class="w-14 h-14 bg-orange-500/20 text-orange-500 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-orange-500 group-hover:text-white transition-colors">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-white mb-3">Multi Role Access</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Pengelolaan yang terorganisir dengan akses terpisah antara Admin (Master Data), Petugas (Pos/Gate), dan Pemilik (Laporan).</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Information Section -->
    <section id="informasi" class="py-24 relative">
        <div class="container mx-auto px-6 lg:px-12 relative z-10 flex flex-col lg:flex-row items-center gap-16">
            <div class="w-full lg:w-1/2">
                <img src="https://images.unsplash.com/photo-1573010729731-0df8cbaeed5a?auto=format&fit=crop&q=80&w=800&h=600" alt="Parking System Dashboard" class="rounded-[2.5rem] shadow-[0_20px_50px_rgba(0,0,0,0.5)] border border-white/10 opacity-90 transition-all duration-700 hover:scale-[1.02]">
            </div>
            <div class="w-full lg:w-1/2 space-y-8">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel text-blue-400 text-xs font-bold uppercase tracking-wider border-blue-500/20">
                    Sistem Terpusat
                </div>
                <h2 class="text-3xl md:text-5xl font-bold text-white leading-tight">Transparansi Data & <br><span class="text-brand">Akuntabilitas Penuh</span></h2>
                <p class="text-slate-400 text-lg leading-relaxed">
                    parKING dirancang secara komprehensif tidak hanya untuk mempercepat transaksi di pintu gerbang, namun juga memberikan kendali manajerial yang presisi. Pantau laporan harian secara akurat kapan saja dan dimana saja.
                </p>
                <div class="grid grid-cols-2 gap-6 pt-4">
                    <div class="glass-panel p-6 rounded-2xl border-l-[3px] border-l-brand">
                        <div class="text-3xl font-black text-white mb-1">99<span class="text-brand">%</span></div>
                        <div class="text-slate-400 text-sm font-medium">Uptime & Keandalan</div>
                    </div>
                    <div class="glass-panel p-6 rounded-2xl border-l-[3px] border-l-blue-500">
                        <div class="text-3xl font-black text-white mb-1">< 2<span class="text-blue-500">detik</span></div>
                        <div class="text-slate-400 text-sm font-medium">Waktu Transaksi Masuk/Keluar</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call To Action -->
    <section class="py-20 relative">
        <div class="container mx-auto px-6 lg:px-12">
            <div class="bg-gradient-to-r from-brand/20 to-dark-lighter border border-brand/20 rounded-[3rem] p-12 lg:p-20 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')] opacity-5 mix-blend-overlay"></div>
                <h2 class="text-3xl md:text-5xl font-bold text-white mb-6 relative z-10">Mulai Mengelola Area Parkir Anda</h2>
                <p class="text-slate-300 text-lg mb-10 max-w-2xl mx-auto relative z-10">Masuk ke sistem dashboard kami dan rasakan kemudahan pengelolaan operasional berbasis digital yang efisien dan cepat.</p>
                <a href="{{ route('login') }}" class="inline-flex px-10 py-4 bg-white text-dark hover:bg-brand hover:text-white rounded-full font-bold transition-all shadow-lg hover:shadow-brand/40 text-lg items-center gap-3 group relative z-10">
                    Masuk ke Sistem parKING
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/5 py-10 text-center glass-panel mt-10">
        <div class="container mx-auto px-6">
            <div class="flex flex-col items-center gap-4">
                <div class="flex items-center gap-2">
                    <div class="bg-brand text-white p-1.5 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                    </div>
                    <span class="text-xl font-bold text-white tracking-tight">par<span class="text-brand">KING</span></span>
                </div>
                <p class="text-slate-500 text-sm font-medium">
                    &copy; {{ date('Y') }} Sistem Manajemen Parkir parKING. Hak Cipta Dilindungi. <br>
                    Dikembangkan untuk mempermudah operasional perparkiran modern.
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
