<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>parKING | Smart Parking System</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            900: '#1e3a8a',
                            950: '#172554',
                        }
                    },
                    animation: {
                        'blob': 'blob 7s infinite',
                        'fade-in-up': 'fadeInUp 1s ease-out',
                    },
                    keyframes: {
                        blob: {
                            '0%': { transform: 'translate(0px, 0px) scale(1)' },
                            '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
                            '66%': { transform: 'translate(-20px, 20px) scale(0.9)' },
                            '100%': { transform: 'translate(0px, 0px) scale(1)' },
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .glass-nav {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.3);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased overflow-x-hidden selection:bg-brand-500 selection:text-white">

    <!-- Flash Message -->
    @if(session('error'))
        <div id="flash-error" class="fixed top-24 left-1/2 transform -translate-x-1/2 bg-red-600 text-white px-6 py-3 rounded-full text-sm font-bold shadow-2xl z-[100] flex items-center gap-3 animate-fade-in-up">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
        <script>
            setTimeout(() => {
                document.getElementById('flash-error').style.display = 'none';
            }, 4000);
        </script>
    @endif


    <!-- Background Blobs -->
    <div class="fixed inset-0 min-h-screen w-full pointer-events-none overflow-hidden -z-10">
        <div class="absolute top-0 -left-4 w-72 h-72 bg-brand-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-72 h-72 bg-cyan-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-4000"></div>
    </div>

    <!-- Navigation -->
    <nav class="fixed w-full z-50 glass-nav transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- Logo -->
                <div class="flex items-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-brand-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-brand-500/30 text-white font-bold text-xl">
                        P
                    </div>
                    <div>
                        <span class="text-xl font-bold tracking-tight text-slate-900">par<span class="text-brand-600">KING</span></span>
                        <div class="text-[10px] text-slate-500 font-medium tracking-widest mt-[-4px] uppercase">parking.com</div>
                    </div>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#features" class="text-sm font-medium text-slate-600 hover:text-brand-600 transition">Features</a>
                    <a href="#how-it-works" class="text-sm font-medium text-slate-600 hover:text-brand-600 transition">Solutions</a>
                    
                    <div class="h-5 w-px bg-slate-300"></div>

                    @auth
                        @if(auth()->user()->role === 'gate')
                            <a href="{{ auth()->user()->gerbang && auth()->user()->gerbang->tipe === 'masuk' ? route('kiosk.masuk') : route('kiosk.keluar') }}" class="inline-flex items-center justify-center px-6 py-2.5 text-sm font-bold text-white bg-slate-900 rounded-full hover:bg-slate-800 transition shadow-lg hover:shadow-xl hover:-translate-y-0.5 duration-300">
                                Layar Kiosk
                            </a>
                        @else
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-6 py-2.5 text-sm font-bold text-white bg-slate-900 rounded-full hover:bg-slate-800 transition shadow-lg hover:shadow-xl hover:-translate-y-0.5 duration-300">
                                Masuk Dashboard
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-6 py-2.5 text-sm font-bold text-white bg-gradient-to-r from-brand-600 to-indigo-600 rounded-full hover:from-brand-500 hover:to-indigo-500 transition shadow-lg shadow-brand-500/30 hover:shadow-brand-500/50 hover:-translate-y-0.5 duration-300">
                            Portal Login
                        </a>
                    @endauth
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-bold text-brand-600">Dashboard &rarr;</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-bold text-brand-600">Login &rarr;</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative pt-32 pb-20 sm:pt-40 sm:pb-24 lg:pb-32 overflow-hidden">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative">
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 items-center">
                
                <!-- Hero Text -->
                <div class="lg:col-span-6 text-center lg:text-left z-10 animate-fade-in-up">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-brand-50 border border-brand-100 text-brand-600 text-xs font-semibold uppercase tracking-wide mb-8 shadow-sm">
                        <span class="flex h-2 w-2 relative">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
                        </span>
                        Sistem Parkir Generasi Berikutnya
                    </div>
                    <h1 class="text-5xl sm:text-6xl lg:text-7xl font-bold tracking-tight text-slate-900 mb-6 drop-shadow-sm leading-tight">
                        Transformasi Digital <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-indigo-600">Area Parkir</span>
                    </h1>
                    <p class="mt-6 text-lg sm:text-xl text-slate-600 mb-10 max-w-2xl mx-auto lg:mx-0 font-light leading-relaxed">
                        Tinggalkan sistem karcis manual. parKING di <span class="font-semibold text-slate-800">parking.com</span> menawarkan ekosistem automasi Kiosk, pemantauan CCTV (OCR), analitik cerdas dashboard, & Security Lockdown System.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                        @auth
                        @if(auth()->user()->role === 'gate')
                            <a href="{{ auth()->user()->gerbang && auth()->user()->gerbang->tipe === 'masuk' ? route('kiosk.masuk') : route('kiosk.keluar') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-slate-900 rounded-full hover:bg-slate-800 transition shadow-xl hover:-translate-y-1 duration-300 gap-2">
                                Akses Layar Kiosk
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </a>
                        @else
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-slate-900 rounded-full hover:bg-slate-800 transition shadow-xl hover:-translate-y-1 duration-300 gap-2">
                                Akses Dashboard
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                            </a>
                        @endif
                        
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-slate-600 bg-white border border-slate-200 rounded-full hover:bg-slate-50 transition shadow-md hover:-translate-y-1 duration-300 gap-2 w-full sm:w-auto">
                                Logout / Ganti Akun
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-white bg-gradient-to-r from-brand-600 to-indigo-600 rounded-full hover:from-brand-500 hover:to-indigo-500 transition shadow-xl shadow-brand-500/25 hover:shadow-brand-500/40 hover:-translate-y-1 duration-300 gap-2">
                            Mulai Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="#features" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-slate-700 bg-white border border-slate-200 rounded-full hover:bg-slate-50 transition shadow-sm hover:shadow hover:-translate-y-1 duration-300 gap-2 mt-3 sm:mt-0">
                            Lihat Fitur
                        </a>
                        @endauth
                    </div>
                </div>

                <!-- Hero Image/Graphic -->
                <div class="lg:col-span-6 mt-16 lg:mt-0 relative hidden md:block">
                    <!-- Dashboard Mockup Frame -->
                    <div class="relative mx-auto w-full max-w-lg rounded-[2rem] bg-white p-2 shadow-2xl shadow-slate-200/50 border border-slate-100 rotate-[-2deg] hover:rotate-0 transition-transform duration-700">
                        <div class="rounded-[1.5rem] overflow-hidden bg-slate-50 border border-slate-100 relative shadow-inner">
                            <!-- Mockup Header -->
                            <div class="bg-white px-4 py-3 border-b border-slate-100 flex items-center gap-2">
                                <div class="flex gap-1.5">
                                    <div class="w-3 h-3 rounded-full bg-rose-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-amber-400"></div>
                                    <div class="w-3 h-3 rounded-full bg-emerald-400"></div>
                                </div>
                                <div class="mx-auto w-1/2 h-4 bg-slate-100 rounded-full"></div>
                            </div>
                            
                            <!-- Mockup Body (Abstract Dashboard) -->
                            <div class="p-6">
                                <div class="flex justify-between items-center mb-6">
                                    <div class="w-1/3 h-5 bg-slate-200 rounded-md"></div>
                                    <div class="w-8 h-8 bg-brand-100 rounded-full flex items-center justify-center text-brand-600 font-bold text-xs">A</div>
                                </div>
                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
                                        <div class="w-8 h-8 rounded bg-brand-100 mb-3"></div>
                                        <div class="w-1/2 h-3 bg-slate-200 rounded mb-2"></div>
                                        <div class="w-3/4 h-5 bg-slate-800 rounded"></div>
                                    </div>
                                    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100">
                                        <div class="w-8 h-8 rounded bg-emerald-100 mb-3"></div>
                                        <div class="w-1/2 h-3 bg-slate-200 rounded mb-2"></div>
                                        <div class="w-3/4 h-5 bg-slate-800 rounded"></div>
                                    </div>
                                </div>
                                <!-- Mockup Chart -->
                                <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-100 h-32 flex items-end gap-2 pt-8">
                                    <div class="w-full bg-brand-200 rounded-t-md h-1/3 hover:bg-brand-400 transition"></div>
                                    <div class="w-full bg-brand-300 rounded-t-md h-2/3 hover:bg-brand-500 transition"></div>
                                    <div class="w-full bg-brand-500 rounded-t-md h-full hover:bg-brand-600 transition"></div>
                                    <div class="w-full bg-brand-400 rounded-t-md h-4/5 hover:bg-brand-600 transition"></div>
                                    <div class="w-full bg-brand-200 rounded-t-md h-1/2 hover:bg-brand-400 transition"></div>
                                    <div class="w-full bg-brand-600 rounded-t-md h-2/3 hover:bg-brand-700 transition"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating elements -->
                        <div class="absolute -right-6 -bottom-6 w-32 h-32 bg-white rounded-2xl shadow-xl border border-slate-100 p-4 flex flex-col justify-center items-center animate-bounce duration-[3000ms]">
                            <svg class="w-10 h-10 text-emerald-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span class="text-sm font-bold text-slate-800">Gate Open</span>
                            <span class="text-[10px] text-slate-500 uppercase">Auto Sync</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <div id="features" class="py-24 bg-white relative">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <h2 class="text-base font-semibold text-brand-600 uppercase tracking-wider">Ekosistem parking.com</h2>
                <p class="mt-2 text-3xl leading-8 font-extrabold tracking-tight text-slate-900 sm:text-4xl text-balance">
                    Semua yang Anda butuhkan untuk mengelola Area Parkir
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
                <!-- Feature 1 -->
                <div class="relative bg-slate-50 rounded-3xl p-8 border border-slate-100 overflow-hidden group hover:shadow-xl hover:shadow-brand-500/5 transition-all duration-300 hover:-translate-y-1">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-brand-500/10 rounded-bl-full -z-10 transition-transform group-hover:scale-110"></div>
                    <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-md shadow-brand-500/10 border border-slate-100 mb-6 text-brand-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Kiosk Self-Service</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Gerbang otomatis menggunakan panel mandiri. Pengguna cetak karcis / pindai QR Code tanpa perlu interaksi manusia. Diatur khusus untuk tipe Motor dan Mobil.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="relative bg-slate-50 rounded-3xl p-8 border border-slate-100 overflow-hidden group hover:shadow-xl hover:shadow-brand-500/5 transition-all duration-300 hover:-translate-y-1">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-500/10 rounded-bl-full -z-10 transition-transform group-hover:scale-110"></div>
                    <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-md shadow-indigo-500/10 border border-slate-100 mb-6 text-indigo-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Global Lockdown Protocol</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Dalam kondisi pencurian, hanya dengan satu klik dari Ruang Kendali, seluruh portal parkir akan dikunci mati dan UI Kiosk akan memberikan peringatan merah.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="relative bg-slate-50 rounded-3xl p-8 border border-slate-100 overflow-hidden group hover:shadow-xl hover:shadow-brand-500/5 transition-all duration-300 hover:-translate-y-1">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-bl-full -z-10 transition-transform group-hover:scale-110"></div>
                    <div class="w-14 h-14 bg-white rounded-2xl flex items-center justify-center shadow-md shadow-emerald-500/10 border border-slate-100 mb-6 text-emerald-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Live Analitik & SOP</h3>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Pantau okupansi lapangan, arus pendapatan instan, sisa kuota parkiran, hingga pengajuan SOP Kehilangan Tiket dengan pencatatan denda otomatis secara Real-time!
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="py-20 relative">
        <div class="max-w-5xl mx-auto px-6 lg:px-8">
            <div class="bg-slate-900 rounded-[2.5rem] overflow-hidden relative shadow-2xl">
                <!-- Decorative Elements -->
                <div class="absolute top-0 right-0 -mr-20 -mt-20 w-80 h-80 bg-gradient-to-br from-brand-500 to-indigo-600 rounded-full opacity-50 blur-3xl mix-blend-screen"></div>
                <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 bg-gradient-to-tr from-emerald-500 to-cyan-500 rounded-full opacity-50 blur-3xl mix-blend-screen"></div>
                
                <div class="relative p-12 lg:p-20 text-center z-10">
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">Siap menyambut efisiensi?</h2>
                    <p class="text-slate-300 text-lg mb-10 max-w-2xl mx-auto font-light">Bergabung di ekosistem <span class="font-semibold text-white">parking.com</span>. Kontrol pendapatan, batasi rekayasa manual, tingkatkan keamanan aset kendaraan pengunjung Anda.</p>
                    
                    @auth
                        @if(auth()->user()->role === 'gate')
                            <a href="{{ auth()->user()->gerbang && auth()->user()->gerbang->tipe === 'masuk' ? route('kiosk.masuk') : route('kiosk.keluar') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-slate-900 bg-white rounded-full hover:bg-slate-50 transition shadow-xl hover:-translate-y-1 duration-300">
                                Buka Self-Service Kiosk
                            </a>
                        @else
                            <a href="{{ url('/dashboard') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-slate-900 bg-white rounded-full hover:bg-slate-50 transition shadow-xl hover:-translate-y-1 duration-300">
                                Buka Control Panel Anda
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-bold text-slate-900 bg-white rounded-full hover:bg-slate-50 transition shadow-xl hover:-translate-y-1 duration-300">
                            Akses Sistem Sekarang
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-100 py-12 mt-12">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 text-center flex flex-col items-center">
            <div class="w-8 h-8 rounded-lg bg-slate-900 flex items-center justify-center shadow-md text-white font-bold text-sm mb-4">
                P
            </div>
            <p class="text-slate-500 text-sm font-medium">Bawaan Ekosistem &copy; {{ date('Y') }} <span class="text-brand-600 font-bold">parking.com</span> Systems.</p>
            <p class="text-slate-400 text-xs mt-2">Laravel Framework v{{ Illuminate\Foundation\Application::VERSION }}</p>
        </div>
    </footer>
</body>
</html>
