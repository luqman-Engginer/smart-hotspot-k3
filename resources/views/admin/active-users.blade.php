@extends('layouts.app')

@section('content')
@php
    $activeUsersList = collect($activeUsers ?? []);
    $isRouterOnline = (bool) ($routerConnected ?? true);
@endphp

<div x-data="{ searchSession: '' }" class="space-y-6">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-blue-600">
                02 • MONITORING REAL-TIME
            </p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                Active Users
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pantau perangkat yang terhubung dan putuskan sesi apabila diperlukan.
            </p>
        </div>

        <button
            type="button"
            @click="window.location.reload()"
            class="self-start sm:self-auto inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs transition cursor-pointer"
        >
            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>Segarkan</span>
        </button>
    </div>

    {{-- 3 Kartu Ringkasan Atas Sesuai Figma --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/90 px-5 py-4 flex items-center justify-between shadow-2xs">
            <span class="text-xs font-medium text-slate-600">Total sesi aktif</span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-0.5 font-mono text-xs font-bold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                {{ $activeUsersList->count() }}
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 px-5 py-4 flex items-center justify-between shadow-2xs">
            <span class="text-xs font-medium text-slate-600">Router</span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-3 py-0.5 text-xs font-semibold text-emerald-700">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                {{ $isRouterOnline ? 'Terhubung' : 'Standby' }}
            </span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 px-5 py-4 flex items-center justify-between shadow-2xs">
            <span class="text-xs font-medium text-slate-600">Mode jaringan</span>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-3 py-0.5 font-mono text-xs font-semibold text-blue-700">
                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                hAP lite
            </span>
        </div>
    </div>

    {{-- Tabel Daftar Sesi Aktif --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Daftar sesi aktif</h2>
                <p class="text-xs text-slate-500 mt-0.5">Perangkat yang sedang terhubung ke hotspot.</p>
            </div>

            <div class="relative w-full sm:w-72">
                <input
                    type="text"
                    x-model="searchSession"
                    placeholder="Cari user, IP, atau MAC..."
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 focus:bg-white px-3.5 py-2 text-xs text-slate-800 placeholder-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/15"
                >
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">User</th>
                        <th class="py-3 px-4">IP Address</th>
                        <th class="py-3 px-4">MAC Address</th>
                        <th class="py-3 px-4">Uptime</th>
                        <th class="py-3 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($activeUsersList as $session)
                        @php
                            $sessionId = data_get($session, '.id', data_get($session, 'id', $loop->index));
                            $uName = data_get($session, 'user', data_get($session, 'name', '-'));
                            $uIp = data_get($session, 'address', data_get($session, 'ip', '-'));
                            $uMac = data_get($session, 'mac-address', data_get($session, 'mac', '-'));
                            $uTime = data_get($session, 'uptime', '-');
                        @endphp
                        <tr
                            x-show="!searchSession || '{{ strtolower($uName . ' ' . $uIp . ' ' . $uMac) }}'.includes(searchSession.toLowerCase())"
                            class="hover:bg-slate-50/80 transition"
                        >
                            <td class="py-3.5 px-5 font-semibold text-slate-900">
                                <div class="flex items-center gap-2.5">
                                    <span class="h-6 w-6 rounded-lg bg-blue-50 text-blue-600 font-mono text-[10px] font-bold flex items-center justify-center">
                                        MT
                                    </span>
                                    <span>{{ $uName }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">{{ $uIp }}</td>
                            <td class="py-3.5 px-4 font-mono text-slate-600">{{ $uMac }}</td>
                            <td class="py-3.5 px-4 font-mono text-slate-700">{{ $uTime }}</td>
                            <td class="py-3.5 px-5 text-right">
                                <form
                                    method="POST"
                                    action="{{ route('admin.active.kick', $sessionId) }}"
                                    onsubmit="return confirm('Putuskan sesi aktif untuk user {{ $uName }}?')"
                                    class="inline"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="inline-flex items-center rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white px-3 py-1.5 text-[11px] font-semibold transition cursor-pointer"
                                    >
                                        Kick sesi
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-5 text-center text-xs text-slate-500">
                                Tidak ada sesi aktif yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 bg-slate-50/70 border-t border-slate-100 text-[11px] text-slate-500">
            Menampilkan {{ $activeUsersList->count() }} sesi aktif
        </div>
    </div>
</div>
@endsection
