@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('content')
<div class="px-8 py-6 h-full flex flex-col">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div class="flex items-center gap-3 text-slate-500 dark:text-gray-400 text-sm">
            <span>Sistem Backend</span>
            <span>/</span>
            <span class="text-slate-800 dark:text-white font-medium">Rekaman Telekomunikasi Internal</span>
        </div>
        <div id="live-indicator" class="flex items-center gap-2">
            <span class="relative flex h-2 w-2"><span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-500 opacity-75"></span><span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span></span>
            <span class="text-[10px] font-semibold text-emerald-500 uppercase tracking-widest">Listening...</span>
        </div>
    </div>
    
    <div class="bg-white dark:bg-dark-panel p-6 rounded-2xl border border-slate-200 dark:border-dark-lighter flex-1 flex flex-col">
        <div class="overflow-x-auto flex-1">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] text-gray-500 uppercase border-b border-slate-200 dark:border-[#2a2a2a]">
                        <th class="pb-3 font-semibold w-1/5">Siklus Detak (Time)</th>
                        <th class="pb-3 font-semibold w-1/4">Tutor ID Sistem</th>
                        <th class="pb-3 font-semibold w-auto">Pelaporan Audit</th>
                        <th class="pb-3 font-semibold text-center w-1/6">Node Identitas Jaringan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr class="border-b border-slate-200 dark:border-[#2a2a2a]/50 hover:bg-slate-50 dark:hover:bg-[#1a1a1c] transition-colors">
                            <td class="py-4">
                                <span class="text-xs font-bold text-slate-800 dark:text-white block">{{ $log->waktu->format('d M y') }}</span>
                                <span class="text-[10px] font-mono text-brand">{{ $log->waktu->format('H:i:s.v') }}</span>
                            </td>
                            <td class="py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-8 w-8 rounded-lg bg-slate-50 dark:bg-[#121212] border border-slate-200 dark:border-[#333] text-slate-600 dark:text-gray-300 flex items-center justify-center font-bold text-xs uppercase">
                                        {{ $log->user ? substr($log->user->nama_lengkap, 0, 1) : '!' }}
                                    </div>
                                    <div>
                                        <p class="text-slate-800 dark:text-white font-bold text-sm">{{ $log->user->nama_lengkap ?? '[TERHAPUS DARI MATRIX]' }}</p>
                                        <p class="text-[10px] text-gray-500 uppercase">{{ $log->user->role ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 text-xs font-medium text-slate-500 dark:text-gray-400">
                                {{ $log->aktivitas }}
                            </td>
                            <td class="py-4 text-center">
                                <span class="bg-slate-50 dark:bg-[#121212] text-gray-500 py-1 px-3 rounded-full text-[10px] uppercase font-mono border border-slate-200 dark:border-[#2a2a2a] shadow-inner tracking-widest">{{ $log->ip_address ?? '0.0.0.0' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="py-10 text-center text-xs text-gray-500">Log sistem kosmik mendadak dibersihkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-6 border-t border-slate-200 dark:border-[#2a2a2a] mt-2 flex justify-end">
                <style>
                    nav[role="navigation"] { background: transparent; }
                    .page-item.active .page-link { background-color: #2563eb; border-color: #2563eb; color: black; font-weight: bold; }
                    .page-link { background-color: #121212; border-color: #333; color: white; border-radius: 6px; margin: 0 2px;}
                    .page-link:hover { background-color: #1a1a1c; color:#ccff00;}
                </style>
                {{ $logs->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
</div>
@endsection
