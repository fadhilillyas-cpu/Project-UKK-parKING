@extends('layouts.app')
@section('title', 'Data Kendaraan')
@section('content')
<div class="px-8 py-6 h-full flex flex-col">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3 text-slate-500 dark:text-gray-400 text-sm">
            <span>Operasional</span>
            <span>/</span>
            <span class="text-slate-800 dark:text-white font-medium">Buku Kendaraan</span>
        </div>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="bg-brand text-white font-bold px-4 py-2 rounded-lg text-sm hover:bg-brand-dark transition shadow-[0_0_15px_rgba(37,99,235,0.2)]">
            + Daftarkan Unit Manual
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
            <h3 class="text-[15px] font-semibold text-slate-700 dark:text-gray-200">Log Unit Terdaftar (Tiket Aktif)</h3>
            <span class="text-gray-500"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path></svg></span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] text-gray-500 uppercase border-b border-slate-200 dark:border-[#2a2a2a]">
                        <th class="pb-3 font-semibold">Identifikasi Kode (Tiket)</th>
                        <th class="pb-3 font-semibold text-center">Spesifikasi Kendaraan</th>
                        <th class="pb-3 font-semibold">Deskripsi / Pemilik</th>
                        <th class="pb-3 font-semibold text-right">Manajemen</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kendaraans as $k)
                        <tr class="border-b border-slate-200 dark:border-[#2a2a2a]/50 hover:bg-slate-50 dark:hover:bg-[#1a1a1c] transition-colors">
                            <td class="py-4">
                                <span class="bg-slate-50 dark:bg-[#121212] px-2 py-1 rounded font-mono text-brand text-xs font-bold uppercase tracking-wider border border-slate-200 dark:border-[#333]">{{ $k->kode_unik }}</span>
                            </td>
                            <td class="py-4 text-center">
                                <span class="inline-block px-3 py-1 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#2a2a2a] text-slate-600 dark:text-gray-300 text-[10px] font-bold rounded-lg uppercase">
                                    {{ $k->jenis_kendaraan }}
                                </span>
                            </td>
                            <td class="py-4">
                                <div class="text-sm text-slate-800 dark:text-white font-medium">{{ $k->pemilik }}</div>
                                <div class="text-[10px] text-gray-500 uppercase">{{ $k->warna }}</div>
                            </td>
                            <td class="py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <button onclick="document.getElementById('editKendaraan{{ $k->id_kendaraan }}').classList.remove('hidden')" class="bg-slate-100 dark:bg-dark-lighter hover:bg-slate-100 dark:hover:bg-[#333] text-slate-600 dark:text-gray-300 p-2 rounded-lg transition-colors border border-transparent hover:border-gray-500">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    </button>
                                    <form action="{{ route('admin.kendaraan.destroy', $k->id_kendaraan) }}" method="POST" onsubmit="return confirm('Unit dihapus artinya kode tiket tersebut akan mengambang dan transaksi dapat error. Yakin hapus unit fisik ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="bg-red-500/10 hover:bg-red-500/20 text-red-500 p-2 rounded-lg transition-colors border border-red-500/30">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div id="editKendaraan{{ $k->id_kendaraan }}" class="hidden fixed inset-0 bg-black/50 dark:bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
                            <div class="bg-white dark:bg-dark-panel border border-slate-200 dark:border-dark-lighter rounded-2xl p-6 w-full max-w-md shadow-2xl">
                                <h3 class="text-[15px] font-bold text-slate-800 dark:text-white mb-6">Koreksi Penulisan Data Unit</h3>
                                <form action="{{ route('admin.kendaraan.update', $k->id_kendaraan) }}" method="POST" class="space-y-4 text-left">
                                    @csrf @method('PUT')
                                    <div>
                                        <label class="block text-[11px] font-bold text-gray-500 mb-2 uppercase tracking-wider">Identifikasi Kode Tiket <span class="lowercase font-normal">(Terkunci oleh sistem)</span></label>
                                        <input type="text" value="{{ $k->kode_unik }}" class="w-full px-4 py-3 bg-slate-100 dark:bg-[#0d0d0d] border border-slate-200 dark:border-[#2a2a2a] rounded-lg text-sm text-gray-600 font-mono focus:outline-none cursor-not-allowed" disabled>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Kategori</label>
                                            <select name="jenis_kendaraan" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand">
                                                <option value="motor" {{ $k->jenis_kendaraan === 'motor' ? 'selected' : '' }}>Motor</option>
                                                <option value="mobil" {{ $k->jenis_kendaraan === 'mobil' ? 'selected' : '' }}>Mobil</option>
                                                <option value="lainnya" {{ $k->jenis_kendaraan === 'lainnya' ? 'selected' : '' }}>Lainnya / Ekstra</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Dominasi Warna</label>
                                            <input type="text" name="warna" value="{{ $k->warna }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition-colors" required>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wider">Registrasi Atas Nama Pengemudi</label>
                                        <input type="text" name="pemilik" value="{{ $k->pemilik }}" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition-colors" required>
                                    </div>
                                    <div class="flex gap-3 pt-4 border-t border-slate-200 dark:border-[#2a2a2a] mt-4">
                                        <button type="button" onclick="document.getElementById('editKendaraan{{ $k->id_kendaraan }}').classList.add('hidden')" class="flex-1 bg-slate-100 dark:bg-dark-lighter hover:bg-slate-100 dark:hover:bg-[#333] text-slate-800 dark:text-white py-3 rounded-lg text-sm font-bold transition">Kembali</button>
                                        <button type="submit" class="flex-1 bg-brand hover:bg-brand-dark text-white py-3 rounded-lg text-sm font-bold transition">Re-Entry Sinkronisasi</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="4" class="py-10 text-center text-xs text-gray-500">Basis data kosong. Silakan masuk menu "Petugas" untuk memindai kedatangan fisik.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div id="modalTambah" class="hidden fixed inset-0 bg-black/50 dark:bg-black/70 backdrop-blur-sm z-50 flex items-center justify-center p-4">
    <div class="bg-white dark:bg-dark-panel border border-slate-200 dark:border-dark-lighter rounded-2xl p-6 w-full max-w-md shadow-2xl">
        <h3 class="text-[15px] font-bold text-slate-800 dark:text-white mb-6">Penambahan Unit Non-Otomatis (Pencadangan Berkas)</h3>
        <p class="text-[10px] text-gray-500 mb-4 -mt-3">Biasanya tiket dibuat oleh sistem gerbang, namun form ini disediakan untuk pencatatan di luar operasi normal. Kode Unik akan dialokasikan oleh Generator Internal.</p>
        <form action="{{ route('admin.kendaraan.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Tipe Geometri Kendaraan</label>
                <select name="jenis_kendaraan" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition" required>
                    <option value="motor">Sepeda Motor 2 Roda</option>
                    <option value="mobil">Mobil & Roda 4</option>
                    <option value="lainnya">Kendaraan Berat / Khusus</option>
                </select>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Karakteristik (Warna Eksterior Utama)</label>
                <input type="text" name="warna" placeholder="Cth: Silver Metalik" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 dark:text-gray-400 mb-2 uppercase tracking-wide">Identitas Penanggung Jawab Kunci / Pemilik</label>
                <input type="text" name="pemilik" placeholder="Kosongkan dengan 'Anonim' jika tak diketahui" class="w-full px-4 py-3 bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] rounded-lg text-sm text-slate-800 dark:text-white focus:outline-none focus:border-brand transition" required>
            </div>
            <div class="flex gap-3 pt-4 border-t border-slate-200 dark:border-[#2a2a2a] mt-4">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 bg-slate-100 dark:bg-dark-lighter hover:bg-slate-100 dark:hover:bg-[#333] text-slate-800 dark:text-white py-3 rounded-lg text-sm font-bold transition">Tutup Dialog</button>
                <button type="submit" class="flex-1 bg-brand hover:bg-brand-dark text-white py-3 rounded-lg text-sm font-bold transition shadow-[0_4px_15px_rgba(37,99,235,0.3)] hover:shadow-[0_6px_20px_rgba(37,99,235,0.4)]">Terbitkan</button>
            </div>
        </form>
    </div>
</div>
@endsection
