<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - parKING</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex bg-white font-sans antialiased">
    <!-- Entry Animation Styles -->
    <style>
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: fadeIn 0.6s ease-out forwards; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
    </style>

    <!-- Left Section (Desktop Only) -->
    <div class="hidden lg:flex lg:w-[42%] bg-[#2563eb] relative p-12 flex-col justify-between animate-fade-in">
        <!-- Decor Dots Top -->
        <div class="absolute top-8 left-8 grid grid-cols-4 gap-3 opacity-20">
            @for($i=0; $i<16; $i++) <div class="w-1.5 h-1.5 bg-white rounded-full"></div> @endfor
        </div>
        
        <!-- Logo -->
        <div class="relative z-10 flex items-center gap-3 text-white">
            <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-xl flex items-center justify-center border border-white/20">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            </div>
            <span class="text-3xl font-black tracking-tighter">parKING.</span>
        </div>

        <!-- Illustration Mockup -->
        <div class="relative z-10 flex justify-center items-center py-6">
            <div class="w-full max-w-[480px] bg-white rounded-[2.5rem] p-3 shadow-2xl rotate-[-2deg] transform-gpu hover:rotate-0 transition-transform duration-700 ease-out border-8 border-slate-50">
                <img src="{{ asset('img/login_bg.png') }}" class="rounded-[1.8rem] w-full shadow-inner" alt="Dashboard Mockup">
            </div>
            
            <!-- Floating Operational Card -->
            <div class="absolute -bottom-4 right-0 bg-white p-5 rounded-2xl shadow-2xl rotate-[3deg] hidden xl:block border border-slate-100 scale-90">
                 <div class="flex items-center gap-4">
                     <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center text-emerald-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                     </div>
                     <div>
                        <p class="text-[10px] text-slate-400 font-extrabold uppercase tracking-[0.15em] mb-0.5">Status Sistem</p>
                        <p class="text-base font-black text-slate-800 uppercase tracking-tighter">Operasional</p>
                     </div>
                 </div>
            </div>
        </div>

        <!-- Headline & Subtext -->
        <div class="relative z-10">
            <h1 class="text-5xl font-black text-white mb-6 leading-[1.1] tracking-tight">Cepat, Mudah <br/> dan Akurat.</h1>
            <p class="text-blue-100/70 text-base leading-relaxed max-w-sm font-medium">
                Optimalkan operasional parkir Anda dengan sistem manajemen cerdas yang mendukung efisiensi gerbang dan transparansi pendapatan.
            </p>
            
            <!-- Pagination Visual -->
            <div class="flex gap-2.5 mt-8">
                <div class="w-10 h-2 bg-white rounded-full"></div>
                <div class="w-2 h-2 bg-white/30 rounded-full"></div>
                <div class="w-2 h-2 bg-white/30 rounded-full"></div>
            </div>
        </div>

        <!-- Decor Dots Bottom -->
        <div class="absolute bottom-8 right-8 grid grid-cols-4 gap-3 opacity-20">
            @for($i=0; $i<16; $i++) <div class="w-1.5 h-1.5 bg-white rounded-full"></div> @endfor
        </div>
    </div>

    <!-- Right Section (Login Form) -->
    <div class="w-full lg:w-[58%] flex items-center justify-center p-8 bg-white overflow-y-auto">
        <div class="w-full max-w-sm opacity-0 animate-fade-in delay-100">
            <div class="text-center lg:text-left mb-12">
                <h2 class="text-5xl font-black text-[#0f172a] mb-3 tracking-tight">Masuk.</h2>
                <p class="text-slate-400 text-lg font-medium">Kelola sistem parkir Anda dengan bijak</p>
            </div>

            <!-- Error Messages -->
            @if($errors->has('loginError'))
                <div class="mb-8 p-5 bg-red-50 border border-red-100 rounded-2xl flex items-center gap-4 animate-shake">
                    <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center text-red-600 shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                    <p class="text-sm font-black text-red-700 leading-tight">{{ $errors->first('loginError') }}</p>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST" class="space-y-8">
                @csrf
                <div class="space-y-3">
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Nama Pengguna</label>
                    <div class="relative group">
                         <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-300 group-focus-within:text-[#2563eb] transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                        </div>
                        <input type="text" name="username" class="w-full pl-14 pr-6 py-5 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-[#2563eb] focus:outline-none transition-all duration-300 font-bold text-slate-700 placeholder:text-slate-300 placeholder:font-medium ring-0 focus:ring-4 focus:ring-blue-500/5 shadow-sm" placeholder="Masukkan nama pengguna" required value="{{ old('username') }}">
                    </div>
                </div>

                <div class="space-y-3">
                    <label class="block text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] ml-1">Kata Sandi</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-300 group-focus-within:text-[#2563eb] transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <input type="password" id="password" name="password" class="w-full pl-14 pr-14 py-5 bg-slate-50 border-2 border-slate-50 rounded-2xl focus:bg-white focus:border-[#2563eb] focus:outline-none transition-all duration-300 font-bold text-slate-700 placeholder:text-slate-300 placeholder:font-medium ring-0 focus:ring-4 focus:ring-blue-500/5 shadow-sm" placeholder="••••••••••••" required>
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-5 flex items-center text-slate-300 hover:text-[#2563eb] transition-colors">
                            <svg id="eye-icon" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between px-1">
                    <label class="flex items-center gap-3 cursor-pointer group">
                        <div class="relative flex items-center">
                            <input type="checkbox" class="peer appearance-none w-5 h-5 rounded-md border-2 border-slate-200 checked:bg-[#2563eb] checked:border-[#2563eb] transition-all duration-300 cursor-pointer">
                            <svg class="absolute w-3.5 h-3.5 text-white left-0.5 pointer-events-none hidden peer-checked:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-xs font-black text-slate-500 group-hover:text-slate-700 transition-colors uppercase tracking-widest">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-[#2563eb] hover:bg-blue-700 text-white font-black py-5 rounded-2xl transition-all duration-300 shadow-xl shadow-blue-500/20 active:scale-[0.98] text-lg tracking-tight hover:shadow-2xl hover:shadow-blue-500/30">
                    Masuk ke Dashboard
                </button>
            </form>

            <!-- Footer -->
            <div class="mt-24 pt-10 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 text-[10px] font-black text-slate-300 uppercase tracking-[0.25em]">
                <div class="flex gap-8">
                    <span class="cursor-default hover:text-slate-400 transition-colors">Protokol Privasi</span>
                    <span class="cursor-default hover:text-slate-400 transition-colors">Akses Aman</span>
                </div>
                <span>&copy; {{ date('Y') }} parKING SYSTEM</span>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const pwd = document.getElementById('password');
            const icon = document.getElementById('eye-icon');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />';
            } else {
                pwd.type = 'password';
                icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        }
    </script>
</body>
</html>