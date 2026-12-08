@extends('layouts.app')

@section('content')
@php
    $isRouterOnline = (bool) ($routerConnected ?? true);
    $totalHotspotUsers = $totalUsers ?? 0;
    $activeSessionsCount = $activeUsersCount ?? 0;
    $activeUsersList = collect($activeUsers ?? [])->map(function ($session) {
        $uName = (string) data_get($session, 'user', data_get($session, 'name', '-'));
        $uIp = (string) data_get($session, 'address', data_get($session, 'ip', '-'));
        $uMac = (string) data_get($session, 'mac-address', data_get($session, 'mac', '-'));
        $uTime = (string) data_get($session, 'uptime', '-');

        return [
            'user' => $uName,
            'ip' => $uIp,
            'mac' => $uMac,
            'uptime' => $uTime,
            'search_key' => strtolower($uName . ' ' . $uIp . ' ' . $uMac),
        ];
    });
@endphp

<div x-data="{ searchSession: '' }" class="space-y-6">
    {{-- Header Halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
        <div>
            <p class="font-mono text-[11px] font-bold uppercase tracking-wider text-blue-600">
                01 • RINGKASAN SISTEM
            </p>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900 mt-0.5">
                Dashboard Admin
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Pantau status perangkat MikroTik dan sesi aktif dari satu tempat.
            </p>
        </div>

        <button
            type="button"
            @click="window.location.reload()"
            class="self-start sm:self-auto inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-800 cursor-pointer"
        >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>Sinkronkan</span>
        </button>
    </div>

    {{-- Banner Utama MikroTik hAP lite --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#0B152C] via-[#102347] to-[#0D1B36] border border-slate-800 p-6 sm:p-7 text-white shadow-sm">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="space-y-3 max-w-xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/15 border border-emerald-400/30 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-emerald-300">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ $isRouterOnline ? 'API SOCKET READY' : 'STANDBY MODE' }}
                    </span>
                    <span class="font-mono text-[11px] text-sky-300/90">
                        Laravel + RouterOS API
                    </span>
                </div>

                <div>
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight">
                        MikroTik hAP lite
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-300 mt-1">
                        Model <span class="font-mono text-sky-300">RB941-2nD-TC</span> • Kendali hotspot terpadu dan manajemen batas waktu akses (<span class="font-mono text-sky-300">limit-uptime</span>).
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5 pt-1">
                    <a
                        href="{{ route('admin.active') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-slate-700 px-4 py-2 text-xs font-semibold text-white transition"
                    >
                        <span>Lihat Active Users &rarr;</span>
                    </a>
                    <a
                        href="{{ route('admin.users') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 hover:bg-blue-500 px-4 py-2 text-xs font-semibold text-white transition shadow-xs"
                    >
                        <span>+ Tambah User</span>
                    </a>
                </div>
            </div>

            {{-- Ilustrasi Router hAP lite --}}
            <div class="hidden sm:flex items-center justify-center rounded-2xl bg-slate-900/60 border border-sky-400/20 px-6 py-4 shrink-0">
                <svg class="w-44 h-24" viewBox="0 0 200 110" fill="none">
                    <g stroke="#38bdf8" stroke-opacity="0.45" stroke-width="1.8" stroke-linecap="round">
                        <path d="M72 28 C 88 14, 112 14, 128 28"/>
                        <path d="M58 17 C 82 -2, 118 -2, 142 17"/>
                    </g>
                    <line x1="56" y1="48" x2="44" y2="26" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round"/>
                    <line x1="144" y1="48" x2="156" y2="26" stroke="#38bdf8" stroke-width="2.2" stroke-linecap="round"/>
                    <rect x="20" y="48" width="160" height="44" rx="10" fill="#0B152C" stroke="#38bdf8" stroke-width="1.8"/>
                    <circle cx="40" cy="70" r="4" fill="#38bdf8"/>
                    <circle cx="54" cy="70" r="4" fill="#34d399"/>
                    <circle cx="68" cy="70" r="4" fill="#60a5fa"/>
                    <rect x="96" y="62" width="14" height="16" rx="2" stroke="#38bdf8" stroke-width="1.4"/>
                    <rect x="116" y="62" width="14" height="16" rx="2" stroke="#38bdf8" stroke-width="1.4"/>
                    <rect x="136" y="62" width="14" height="16" rx="2" stroke="#38bdf8" stroke-width="1.4"/>
                    <rect x="156" y="62" width="14" height="16" rx="2" stroke="#38bdf8" stroke-width="1.4"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- 4 Stat Card --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Total Hotspot User</span>
                <span class="h-8 w-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2.5">{{ $totalHotspotUsers }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Akun terdaftar</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Active Sessions</span>
                <span class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2.5">{{ $activeSessionsCount }}</p>
            <p class="text-[11px] text-slate-400 mt-1">Perangkat terhubung</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Status Router</span>
                <span class="h-8 w-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M5 12a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2M5 12a2 2 0 00-2 2v4a2 2 0 002 2h14a2 2 0 002-2v-4a2 2 0 00-2-2" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2.5">
                {{ $isRouterOnline ? 'Online' : 'Standby' }}
            </p>
            <p class="text-[11px] text-slate-400 mt-1">RouterOS API tersambung</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Limit Uptime</span>
                <span class="h-8 w-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-2xl font-bold text-slate-900 mt-2.5">2 jam</p>
            <p class="text-[11px] text-slate-400 mt-1">Durasi default sesi</p>
        </div>
    </div>

    {{-- Tabel Sesi Aktif Terkini --}}
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-slate-900">Sesi aktif terkini</h2>
                <p class="text-xs text-slate-500 mt-0.5">Ringkasan user hotspot yang sedang terhubung.</p>
            </div>

            <div class="relative w-full sm:w-64">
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
                        <th class="py-3 px-5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @if ($activeUsersList->isNotEmpty())
                        @foreach ($activeUsersList as $session)
                            <tr
                                x-show="!searchSession || @js($session['search_key']).includes(searchSession.toLowerCase())"
                                class="hover:bg-slate-50/80 transition"
                            >
                                <td class="py-3.5 px-5 font-semibold text-slate-900">
                                    <div class="flex items-center gap-2.5">
                                        <span class="h-6 w-6 rounded-lg bg-blue-50 text-blue-600 font-mono text-[10px] font-bold flex items-center justify-center">
                                            MT
                                        </span>
                                        <span>{{ $session['user'] }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-mono text-slate-600">{{ $session['ip'] }}</td>
                                <td class="py-3.5 px-4 font-mono text-slate-600">{{ $session['mac'] }}</td>
                                <td class="py-3.5 px-4 font-mono text-slate-700">{{ $session['uptime'] }}</td>
                                <td class="py-3.5 px-5 text-right">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Aktif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="5" class="py-8 px-5 text-center text-xs text-slate-500">
                                Belum ada sesi aktif saat ini. Data akan muncul otomatis saat perangkat klien terhubung ke hotspot.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <div class="px-5 py-3 bg-slate-50/70 border-t border-slate-100 flex items-center justify-end">
            <a href="{{ route('admin.active') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-800">
                Lihat semua sesi aktif &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
