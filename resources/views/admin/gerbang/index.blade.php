@extends('layouts.app')
@section('title', 'Manajemen Gerbang & Kiosk')
@section('content')
<div class="px-8 py-6 h-full flex flex-col">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3 text-slate-500 dark:text-gray-400 text-sm">
            <span>Admin</span>
            <span>/</span>
            <span class="text-slate-800 dark:text-white font-medium">Manajemen Gerbang</span>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-brand text-white font-bold px-4 py-2 rounded-lg text-sm hover:bg-brand-dark transition shadow-[0_0_15px_rgba(37,99,235,0.2)]">
            + Tambah Gerbang (Auto Buat Akun)
        </button>
    </div>
    
    @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 px-4 py-4 rounded-xl mb-6 text-sm font-medium flex items-center justify-between gap-2 shadow-lg">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span class="font-mono">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <div class="bg-white dark:bg-dark-panel p-6 rounded-2xl border border-slate-200 dark:border-dark-lighter flex-1">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-[15px] font-semibold text-slate-700 dark:text-gray-200">Daftar Sistem Gerbang Kiosk</h3>
            <span class="text-[10px] uppercase font-bold tracking-widest text-brand bg-brand/10 px-2 py-1 rounded">Login Kiosk = Akun Gate</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] text-gray-500 uppercase border-b border-slate-200 dark:border-[#2a2a2a]">
                        <th class="pb-3 font-semibold pl-4">Identitas Gerbang</th>
                        <th class="pb-3 font-semibold">Tipe & Jenis</th>
                        <th class="pb-3 font-semibold">Lokasi Terhubung</th>
                        <th class="pb-3 font-semibold">Kredensial Akun (Login)</th>
                        <th class="pb-3 font-semibold text-right pr-4">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gerbangs as $gerbang)
                        <tr class="border-b border-slate-200 dark:border-[#2a2a2a]/50 hover:bg-slate-50 dark:hover:bg-[#1a1a1c] transition-colors group">
                            <td class="py-4 pl-4">
                                <span class="text-sm font-bold text-slate-800 dark:text-white block">{{ $gerbang->nama_gerbang }}</span>
                                <span class="text-[10px] text-gray-500 font-mono">ID: {{ $gerbang->id_gerbang }} | Status: {{ strtoupper($gerbang->status) }}</span>
                            </td>
                            <td class="py-4">
                                <div class="flex items-center gap-2">
                                    <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-widest {{ $gerbang->tipe === 'masuk' ? 'bg-blue-500/10 text-blue-500' : 'bg-orange-500/10 text-orange-500' }}">
                                        {{ $gerbang->tipe }}
                                    </span>
                                    <span class="px-2 py-1 bg-slate-100 dark:bg-[#2a2a2a] text-slate-600 dark:text-gray-300 rounded text-[10px] font-bold uppercase tracking-widest">
                                        {{ $gerbang->jenis_kendaraan }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-4">
                                <span class="text-sm font-semibold text-slate-800 dark:text-gray-200">{{ $gerbang->area->nama_area }}</span>
                            </td>
                            <td class="py-4">
                                @if($gerbang->user)
                                    <div class="flex flex-col gap-1">
                                        <span class="text-xs font-mono text-brand font-bold">{{ $gerbang->user->username }}</span>
                                        <span class="text-[10px] text-red-500 uppercase font-bold tracking-widest">Password Terenkripsi</span>
                                    </div>
                                @else
                                    <span class="text-xs text-red-500 font-bold uppercase tracking-widest bg-red-500/10 px-2 py-1 rounded">Akun Korup/Hilang</span>
                                @endif
                            </td>
                            <td class="py-4 text-right pr-4">
                                <div class="flex justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button onclick="document.getElementById('editGerbang{{ $gerbang->id_gerbang }}').classList.remove('hidden')" class="bg-slate-100 dark:bg-dark-lighter hover:bg-slate-100 dark:hover:bg-[#333] text-slate-600 dark:text-gray-300 p-2 rounded-lg transition-colors border border-transparent hover:border-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.gerbang.destroy', $gerbang->id_gerbang) }}" method="POST" onsubmit="return confirm('Menghapus gerbang juga akan MENGHAPUS AKUN GATE terkait secara permanen! Yakin?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-500/10 hover:bg-red-500 hover:text-white text-red-500 p-2 rounded-lg transition-colors border border-red-500/30">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div id="editGerbang{{ $gerbang->id_gerbang }}" class="hidden fixed inset-0 bg-black/50 dark:bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                            <div class="bg-white dark:bg-dark-panel border border-slate-200 dark:border-dark-lighter rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden flex flex-col">
                                <div class="p-6 border-b border-slate-200 dark:border-[#2a2a2a] bg-slate-50 dark:bg-[#121212]">
                                    <h3 class="text-[15px] font-bold text-slate-800 dark:text-white">Edit Konstruksi Gerbang</h3>
                                </div>
                                <div class="p-6">
                                    <form action="{{ route('admin.gerbang.update', $gerbang->id_gerbang) }}" method="POST" class="space-y-4">
                                        @csrf @method('PUT')
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Plang Nama Gerbang</label>
                                            <input type="text" name="nama_gerbang" value="{{ $gerbang->nama_gerbang }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand" required>
                                        </div>
                                        <div class="grid grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Tipe Operasional</label>
                                                <select name="tipe" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand">
                                                    <option value="masuk" {{ $gerbang->tipe == 'masuk' ? 'selected' : '' }}>Gerbang Masuk</option>
                                                    <option value="keluar" {{ $gerbang->tipe == 'keluar' ? 'selected' : '' }}>Gerbang Keluar</option>
                                                </select>
                                            </div>
                                            <div>
                                                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Batasan Kendaraan</label>
                                                <select name="jenis_kendaraan" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand">
                                                    <option value="motor" {{ $gerbang->jenis_kendaraan == 'motor' ? 'selected' : '' }}>Motor (Roda 2)</option>
                                                    <option value="mobil" {{ $gerbang->jenis_kendaraan == 'mobil' ? 'selected' : '' }}>Mobil (Roda 4)</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Alokasi Lahan</label>
                                            <select name="id_area" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand">
                                                @foreach($areas as $area)
                                                    <option value="{{ $area->id_area }}" {{ $gerbang->id_area == $area->id_area ? 'selected' : '' }}>{{ $area->nama_area }} (ID: {{ $area->id_area }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="flex gap-3 pt-6 mt-2 border-t border-slate-200 dark:border-[#2a2a2a]">
                                            <button type="button" onclick="document.getElementById('editGerbang{{ $gerbang->id_gerbang }}').classList.add('hidden')" class="flex-1 bg-slate-100 dark:bg-dark-lighter hover:bg-slate-200 dark:hover:bg-[#333] text-slate-800 dark:text-white py-3 rounded-lg text-sm font-bold transition">Kembali</button>
                                            <button type="submit" class="flex-1 bg-brand hover:bg-brand-dark text-white py-3 rounded-lg text-sm font-bold transition">Terapkan Data</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-xs text-gray-500">Tidak ada sistem gerbang yang dikonfigurasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black/50 dark:bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-dark-panel border border-slate-200 dark:border-dark-lighter rounded-2xl w-full max-w-lg shadow-2xl overflow-hidden flex flex-col">
        <div class="p-6 border-b border-slate-200 dark:border-[#2a2a2a] bg-slate-50 dark:bg-[#121212]">
            <h3 class="flex items-center gap-2 text-[15px] font-bold text-slate-800 dark:text-white">
                <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Instalasi Gerbang Baru
            </h3>
            <p class="text-[10px] text-gray-500 uppercase tracking-widest mt-1">Sistem otomatis meregistrasi akun login untuk mesin ini</p>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.gerbang.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Plang Nama Gerbang</label>
                    <input type="text" name="nama_gerbang" placeholder="Cth: Gate Masuk Utara 1" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Tipe Operasional</label>
                        <select name="tipe" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand" required>
                            <option value="masuk">Gate Masuk</option>
                            <option value="keluar">Gate Keluar</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Batasan Kendaraan</label>
                        <select name="jenis_kendaraan" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand" required>
                            <option value="motor">Motor (Roda 2)</option>
                            <option value="mobil">Mobil (Roda 4)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Tautan Distribusi Area</label>
                    <select name="id_area" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand" required>
                        @foreach($areas as $area)
                            <option value="{{ $area->id_area }}">{{ $area->nama_area }} (Kapasitas: {{ $area->kapasitas }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3 pt-6 mt-2 border-t border-slate-200 dark:border-[#2a2a2a]">
                    <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 bg-slate-100 dark:bg-dark-lighter hover:bg-slate-200 dark:hover:bg-[#333] text-slate-800 dark:text-white py-3 rounded-lg text-sm font-bold transition">Urungkan</button>
                    <button type="submit" class="flex-1 bg-brand hover:bg-brand-dark text-white py-3 rounded-lg text-sm font-bold transition shadow-[0_4px_15px_rgba(37,99,235,0.3)] hover:shadow-[0_6px_20px_rgba(37,99,235,0.4)] flex items-center justify-center gap-2">
                        Install Controller
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
