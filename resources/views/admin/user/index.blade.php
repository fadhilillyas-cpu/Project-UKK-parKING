@extends('layouts.app')
@section('title', 'Data Pengguna')
@section('content')
<div class="px-8 py-6 h-full flex flex-col">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3 text-slate-500 dark:text-gray-400 text-sm">
            <span>Basis Data</span>
            <span>/</span>
            <span class="text-slate-800 dark:text-white font-medium">Pengelola Akun</span>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-brand text-white font-bold px-4 py-2 rounded-lg text-sm hover:bg-brand-dark transition shadow-[0_0_15px_rgba(37,99,235,0.2)]">
            + Tambah Personel
        </button>
    </div>
    
    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-3 rounded-xl mb-6 text-sm font-medium flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-dark-panel p-6 rounded-2xl border border-slate-200 dark:border-dark-lighter flex-1">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-[15px] font-semibold text-slate-700 dark:text-gray-200">Daftar Autentikasi Pengguna</h3>
            <span class="text-gray-500"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path></svg></span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] text-gray-500 uppercase border-b border-slate-200 dark:border-[#2a2a2a]">
                        <th class="pb-3 font-semibold w-1/3">Profil Kredensial</th>
                        <th class="pb-3 font-semibold">Label ID</th>
                        <th class="pb-3 font-semibold text-center">Tingkat Akses</th>
                        <th class="pb-3 font-semibold text-center">Status</th>
                        <th class="pb-3 font-semibold text-right">Manajemen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr class="border-b border-slate-200 dark:border-[#2a2a2a]/50 hover:bg-slate-50 dark:hover:bg-[#1a1a1c] transition-colors">
                            <td class="py-4 flex gap-3 items-center">
                                <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-dark-lighter flex justify-center items-center text-xs font-bold text-slate-600 dark:text-gray-300">
                                    {{ substr($u->nama_lengkap, 0, 1) }}
                                </div>
                                <div>
                                    <span class="text-sm font-semibold text-slate-800 dark:text-white block">{{ $u->nama_lengkap }}</span>
                                    <span class="text-[10px] text-gray-500">Tercatat di sistem</span>
                                </div>
                            </td>
                            <td class="py-4 text-xs text-slate-500 dark:text-gray-400 font-mono">{{ $u->username }}</td>
                            <td class="py-4 text-center">
                                <span class="inline-block px-2 py-1 {{ $u->role === 'admin' ? 'bg-blue-500/10 text-blue-400' : ($u->role === 'petugas' ? 'bg-amber-500/10 text-amber-400' : 'bg-purple-500/10 text-purple-400') }} text-[10px] font-bold rounded-md uppercase">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-4 text-center">
                                <span class="inline-block flex items-center justify-center gap-1.5 text-[10px] font-semibold {{ $u->status_aktif ? 'text-brand' : 'text-gray-500' }}">
                                    <div class="w-2 h-2 rounded-full {{ $u->status_aktif ? 'bg-brand' : 'bg-gray-500' }}"></div>
                                    {{ $u->status_aktif ? 'LIVE' : 'BANNED' }}
                                </span>
                            </td>
                            <td class="py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button onclick="document.getElementById('editModal{{ $u->id_user }}').classList.remove('hidden')" class="bg-slate-100 dark:bg-dark-lighter hover:bg-slate-100 dark:hover:bg-[#333] text-slate-600 dark:text-gray-300 p-2 rounded-lg transition-colors border border-transparent hover:border-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    @if($u->id_user !== auth()->user()->id_user)
                                    <form action="{{ route('admin.user.destroy', $u->id_user) }}" method="POST" onsubmit="return confirm('Seluruh data autentikasi miliknya akan dicabut. Lanjutkan?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-500/10 hover:bg-red-500/20 text-red-500 p-2 rounded-lg transition-colors border border-red-500/30">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div id="editModal{{ $u->id_user }}" class="hidden fixed inset-0 bg-black/50 dark:bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                            <div class="bg-white dark:bg-dark-panel border border-slate-200 dark:border-dark-lighter rounded-2xl p-6 w-full max-w-md shadow-2xl">
                                <h3 class="text-[15px] font-bold text-slate-800 dark:text-white mb-6">Penyesuaian Kredensial</h3>
                                <form action="{{ route('admin.user.update', $u->id_user) }}" method="POST" class="space-y-4 text-left">
                                    @csrf @method('PUT')
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Identitas Pegawai</label>
                                        <input type="text" name="nama_lengkap" value="{{ $u->nama_lengkap }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition-colors" required>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">ID Login</label>
                                        <input type="text" name="username" value="{{ $u->username }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white font-mono focus:outline-none focus:border-brand transition-colors" required>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Passphrase <span class="lowercase text-gray-500 font-normal">(Isi jika mau menimpa)</span></label>
                                        <input type="password" name="password" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition-colors">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Level Otoritas</label>
                                        <select name="role" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand">
                                            <option value="admin" {{ $u->role === 'admin' ? 'selected' : '' }}>Administrator (Akses Penuh)</option>
                                            <option value="petugas" {{ $u->role === 'petugas' ? 'selected' : '' }}>Petugas Gerbang (Operasional)</option>
                                            <option value="pemilik" {{ $u->role === 'pemilik' ? 'selected' : '' }}>Manajemen / Stakeholder</option>
                                        </select>
                                    </div>
                                    <div class="flex items-center gap-3 mt-4 mb-2 p-3 bg-slate-50 dark:bg-[#161616] border border-slate-200 dark:border-[#2a2a2a] rounded-lg">
                                        <input type="checkbox" name="status_aktif" id="status_{{ $u->id_user }}" {{ $u->status_aktif ? 'checked' : '' }} class="rounded border-slate-200 dark:border-[#333] text-brand focus:ring-brand w-4 h-4 cursor-pointer">
                                        <label for="status_{{ $u->id_user }}" class="text-xs text-slate-700 dark:text-gray-200 cursor-pointer w-full font-medium">Beri izin masuk sistem</label>
                                    </div>
                                    <div class="flex gap-3 pt-4 border-t border-slate-200 dark:border-[#2a2a2a] mt-4">
                                        <button type="button" onclick="document.getElementById('editModal{{ $u->id_user }}').classList.add('hidden')" class="flex-1 bg-slate-100 dark:bg-dark-lighter hover:bg-slate-100 dark:hover:bg-[#333] text-slate-800 dark:text-white py-3 rounded-lg text-sm font-bold transition">Kembali</button>
                                        <button type="submit" class="flex-1 bg-brand hover:bg-brand-dark text-white py-3 rounded-lg text-sm font-bold transition">Terapkan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-xs text-gray-500">Sistem belum merekam entitas apapun.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black/50 dark:bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-dark-panel border border-slate-200 dark:border-dark-lighter rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="text-[15px] font-bold text-slate-800 dark:text-white mb-6">Perekrutan Akun Sistem</h3>
        <form action="{{ route('admin.user.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Gunakan ID Username</label>
                <input type="text" name="username" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Kata Sandi</label>
                <input type="password" name="password" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Divisi Pekerjaan (Role)</label>
                <select name="role" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition" required>
                    <option value="admin">Administrator IT</option>
                    <option value="petugas">Penjaga Gerbang Tiket</option>
                    <option value="pemilik">Monitor Finansial</option>
                </select>
            </div>
            <div class="flex gap-3 pt-4 border-t border-slate-200 dark:border-[#2a2a2a] mt-4">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 bg-slate-100 dark:bg-dark-lighter hover:bg-slate-100 dark:hover:bg-[#333] text-slate-800 dark:text-white py-3 rounded-lg text-sm font-bold transition">Urungkan</button>
                <button type="submit" class="flex-1 bg-brand hover:bg-brand-dark text-white py-3 rounded-lg text-sm font-bold transition shadow-[0_4px_15px_rgba(37,99,235,0.3)] hover:shadow-[0_6px_20px_rgba(37,99,235,0.4)]">Terbitkan Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection
