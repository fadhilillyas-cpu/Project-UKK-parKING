<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'parKING') - Sistem Terpadu</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
        ::-webkit-scrollbar { width: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
        .dark ::-webkit-scrollbar-thumb { background: #333; }
        .dark ::-webkit-scrollbar-thumb:hover { background: #555; }
    </style>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#2563eb',
                            dark: '#1d4ed8',
                            light: '#dbeafe',
                        },
                        dark: {
                            base: '#111111',
                            panel: '#1a1a1a',
                            lighter: '#2a2a2a',
                        }
                    }
                }
            }
        }
    </script>
    <script>
        // Defaultnya LIGHT. Hanya jadi dark kalau user pernah eksplisit pilih dark.
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
        function toggleTheme() {
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }
    </script>
</head>
<body class="flex h-screen overflow-hidden antialiased bg-slate-50 dark:bg-dark-base text-slate-800 dark:text-gray-200 selection:bg-brand selection:text-white">

    <!-- Sidebar -->
    <aside class="w-[260px] bg-white dark:bg-dark-base flex flex-col transition-all duration-300 z-20 relative border-r border-slate-200 dark:border-dark-lighter">
        
        <!-- User Profile -->
        <div class="p-5 pb-2">
            <div class="flex items-center gap-3 p-3 rounded-2xl transition-all group">
                <div class="w-10 h-10 rounded-full bg-brand/10 dark:bg-brand/20 flex items-center justify-center font-bold text-brand text-sm border border-brand/20">
                    {{ substr(auth()->user()->nama_lengkap, 0, 1) }}
                </div>
                <div class="flex-1 text-left overflow-hidden">
                    <p class="text-sm font-bold text-slate-800 dark:text-white truncate">{{ auth()->user()->nama_lengkap }}</p>
                    <p class="text-[11px] text-slate-400 dark:text-gray-500 uppercase tracking-widest font-semibold mt-0.5">{{ auth()->user()->role }}</p>
                </div>
            </div>
        </div>

        <!-- Search + Theme Toggle -->
        <div class="px-5 py-2">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" class="w-full bg-slate-100 dark:bg-dark-lighter border border-slate-200 dark:border-dark-lighter rounded-xl pl-10 pr-10 py-2.5 text-sm text-slate-700 dark:text-gray-300 placeholder-slate-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-brand/30 focus:border-brand transition" placeholder="Cari menu...">
                <button onclick="toggleTheme()" type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 dark:text-gray-500 hover:text-brand transition-colors" title="Ganti Tema">
                    <svg class="h-4 w-4 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    <svg class="h-4 w-4 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path></svg>
                </button>
            </div>
        </div>

        <div class="px-5 mt-4 mb-2">
            <span class="text-[10px] font-bold text-slate-400 dark:text-gray-600 uppercase tracking-widest">DASHBOARDS</span>
        </div>

        <!-- Scrollable Nav -->
        <nav class="flex-1 overflow-y-auto px-3 space-y-4">
            
            <ul class="space-y-1">
                <li>
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-[13px] rounded-xl transition-all {{ request()->is('dashboard') ? 'bg-brand text-white font-bold shadow-md shadow-brand/20' : 'text-slate-600 dark:text-gray-400 hover:text-brand hover:bg-slate-100 dark:hover:bg-dark-lighter font-medium' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                        Overview
                    </a>
                </li>
            </ul>

            {{-- Menu Admin --}}
            @if(auth()->user()->role === 'admin')
            <div class="mt-4">
                <div class="px-2 mb-2">
                    <span class="text-[10px] font-bold text-slate-400 dark:text-gray-600 uppercase tracking-widest">DATABASE</span>
                </div>
                <ul class="space-y-1">
                    @php $adminMenus = [
                        ['route' => 'admin.user.index', 'pattern' => 'admin/user*', 'label' => 'Data Pengguna', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                        ['route' => 'admin.area.index', 'pattern' => 'admin/area*', 'label' => 'Area Parkir', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
                        ['route' => 'admin.gerbang.index', 'pattern' => 'admin/gerbang*', 'label' => 'Manajemen Gerbang', 'icon' => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z'],
                        ['route' => 'admin.kendaraan.index', 'pattern' => 'admin/kendaraan*', 'label' => 'Data Kendaraan', 'icon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
                        ['route' => 'admin.tarif.index', 'pattern' => 'admin/tarif*', 'label' => 'Tarif Parkir', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['route' => 'admin.log.index', 'pattern' => 'admin/log*', 'label' => 'Aktivitas Log', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
                    ]; @endphp
                    @foreach($adminMenus as $menu)
                    <li>
                        <a href="{{ route($menu['route']) }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] rounded-xl transition-all {{ request()->is($menu['pattern']) ? 'bg-brand text-white font-bold shadow-md shadow-brand/20' : 'text-slate-600 dark:text-gray-400 hover:text-brand hover:bg-slate-100 dark:hover:bg-dark-lighter font-medium' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $menu['icon'] }}"></path></svg>
                            {{ $menu['label'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Menu Petugas --}}
            @if(auth()->user()->role === 'petugas')
            <div class="mt-4">
                <div class="px-2 mb-2">
                    <span class="text-[10px] font-bold text-slate-400 dark:text-gray-600 uppercase tracking-widest">OPERASIONAL</span>
                </div>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('petugas.kontrol') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] rounded-xl transition-all {{ request()->is('petugas/kontrol*') ? 'bg-brand text-white font-bold shadow-md shadow-brand/20' : 'text-slate-600 dark:text-gray-400 hover:text-brand hover:bg-slate-100 dark:hover:bg-dark-lighter font-medium' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Kontrol Gerbang
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('petugas.kehilangan') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] rounded-xl transition-all {{ request()->is('petugas/kehilangan*') ? 'bg-red-500 text-white font-bold shadow-md shadow-red-500/20' : 'text-slate-600 dark:text-gray-400 hover:text-red-500 hover:bg-slate-100 dark:hover:bg-dark-lighter font-medium' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                            SOP Kehilangan Tiket
                        </a>
                    </li>
                </ul>
            </div>
            @endif

            {{-- Menu Pemilik --}}
            @if(auth()->user()->role === 'pemilik')
            <div class="mt-4">
                <div class="px-2 mb-2">
                    <span class="text-[10px] font-bold text-slate-400 dark:text-gray-600 uppercase tracking-widest">LAPORAN</span>
                </div>
                <ul class="space-y-1">
                    <li>
                        <a href="{{ route('pemilik.laporan') }}" class="flex items-center gap-3 px-4 py-2.5 text-[13px] rounded-xl transition-all {{ request()->is('pemilik/laporan*') ? 'bg-brand text-white font-bold shadow-md shadow-brand/20' : 'text-slate-600 dark:text-gray-400 hover:text-brand hover:bg-slate-100 dark:hover:bg-dark-lighter font-medium' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Rekap Finansial
                        </a>
                    </li>
                </ul>
            </div>
            @endif

        </nav>

        <div class="p-5 border-t border-slate-200 dark:border-dark-lighter">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                <span class="text-[10px] font-bold text-slate-400 dark:text-gray-500 tracking-wider uppercase">System Online</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-2 text-[12px] text-slate-500 dark:text-gray-400 hover:text-red-500 transition-colors font-medium">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Logout dari Sistem
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden relative bg-slate-50 dark:bg-dark-base">
        <!-- GLOBAL LOCKDOWN CHECK (Except Kiosk routes) -->
        @if(!request()->is('kiosk*'))
            @php $isLockdown = \App\Models\Lockdown::isLockdownActive(); @endphp
            @if($isLockdown)
                <div class="w-full bg-red-600 text-white p-3 shadow-lg shadow-red-500/50 flex justify-center items-center gap-3 animate-pulse relative z-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <span class="font-black tracking-widest text-sm uppercase">Peringatan: Mode Lockdown Aktif. Seluruh Gate Ditutup Secara Paksa.</span>
                </div>
            @endif
        @endif
        
        <main class="flex-1 overflow-x-hidden overflow-y-auto w-full">
            @yield('content')
        </main>
    </div>

</body>
</html>