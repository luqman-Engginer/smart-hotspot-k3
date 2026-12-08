<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'HotspotOS — Kelompok 3') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-900">
    <div x-data="{ sidebarOpen: false, profileOpen: false }" class="min-h-screen flex bg-slate-100">
        {{-- Overlay Mobile Sidebar --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            x-transition.opacity
            class="fixed inset-0 z-30 bg-slate-950/60 lg:hidden"
        ></div>

        {{-- Sidebar Kiri Gelap Sesuai Desain Figma --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-40 w-64 bg-[#0B1221] text-slate-200 border-r border-slate-800/80 flex flex-col justify-between transition-transform duration-200 ease-out"
        >
            <div>
                {{-- Header Brand HotspotOS --}}
                <div class="h-16 px-5 flex items-center justify-between border-b border-slate-800/80">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <div class="h-9 w-9 rounded-xl bg-blue-600 text-white font-mono font-bold text-xs flex items-center justify-center shadow-sm">
                            MT
                        </div>
                        <div class="leading-tight">
                            <span class="block text-sm font-bold tracking-tight text-white">HotspotOS</span>
                            <span class="block text-[11px] text-slate-400">Kelompok 3 • TKJ &amp; RPL</span>
                        </div>
                    </a>

                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white cursor-pointer"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- Label Menu --}}
                <div class="px-5 pt-5 pb-2">
                    <p class="font-mono text-[10px] font-semibold uppercase tracking-widest text-slate-500">
                        HOTSPOT CONTROLLER
                    </p>
                </div>

                {{-- Navigasi Utama --}}
                <nav class="px-3 space-y-1.5">
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}"
                    >
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <span>Dashboard</span>
                        </span>
                        @if(request()->routeIs('admin.dashboard'))
                            <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                        @endif
                    </a>

                    <a
                        href="{{ route('admin.active') }}"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.active') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}"
                    >
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0" />
                            </svg>
                            <span>Active Users</span>
                        </span>
                    </a>

                    <a
                        href="{{ route('admin.users') }}"
                        class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-xs font-semibold transition {{ request()->routeIs('admin.users') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}"
                    >
                        <span class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>User &amp; Limit Uptime</span>
                        </span>
                    </a>
                </nav>
            </div>

            {{-- Footer Card Status Router & DB di Bawah Sidebar --}}
            <div class="p-3.5 space-y-2.5">
                <div class="rounded-xl bg-slate-900/95 border border-slate-800 p-3.5 space-y-1.5">
                    <div class="flex items-center justify-between text-[11px]">
                        <span class="inline-flex items-center gap-1.5 font-mono font-semibold text-emerald-400">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                            API SOCKET READY
                        </span>
                    </div>
                    <p class="text-xs font-bold text-white">MikroTik hAP lite</p>
                    <p class="font-mono text-[11px] text-slate-400">RB941-2nD-TC • 192.168.88.1</p>
                </div>

                <div class="px-1 flex items-center justify-between font-mono text-[10px] text-slate-500">
                    <span>DB: smart_hotspot_k3</span>
                </div>
            </div>
        </aside>

        {{-- Area Kanan: Topbar & Konten Utama --}}
        <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
            {{-- Topbar Terang Sesuai Figma --}}
            <header class="h-16 bg-white border-b border-slate-200/90 sticky top-0 z-20 px-4 sm:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden rounded-xl border border-slate-200 bg-slate-50 p-2 text-slate-700 hover:bg-slate-100 cursor-pointer"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    {{-- Breadcrumb --}}
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-slate-400 font-medium">Hotspot Admin</span>
                        <span class="text-slate-300">/</span>
                        <span class="font-bold text-slate-800">
                            @if(request()->routeIs('admin.dashboard'))
                                Dashboard
                            @elseif(request()->routeIs('admin.active'))
                                Active Users
                            @else
                                User &amp; Limit Uptime
                            @endif
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-blue-50 border border-blue-200 px-3 py-1 font-mono text-[11px] font-semibold text-blue-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                        MODE: LOCAL LAB
                    </span>

                    @auth
                        <div class="relative" @click.outside="profileOpen = false">
                            <button
                                type="button"
                                @click="profileOpen = !profileOpen"
                                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white hover:bg-slate-50 pl-1.5 pr-3 py-1 text-xs font-semibold text-slate-800 transition cursor-pointer"
                            >
                                <span class="h-6 w-6 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-[11px]">
                                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                                </span>
                                <span class="hidden md:inline">{{ Auth::user()->name ?? 'Administrator' }}</span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <div
                                x-show="profileOpen"
                                x-cloak
                                x-transition
                                class="absolute right-0 mt-2 w-52 rounded-xl border border-slate-200 bg-white shadow-lg py-1.5 z-30"
                            >
                                <div class="px-3.5 py-2 border-b border-slate-100">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="font-mono text-[11px] text-slate-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="w-full text-left px-3.5 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer"
                                    >
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endauth
                </div>
            </header>

            {{-- Konten Utama --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-cloak class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-800">
                        <span>{{ session('success') }}</span>
                        <button type="button" @click="show = false" class="text-emerald-600 hover:text-emerald-900 font-bold cursor-pointer">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div x-data="{ show: true }" x-show="show" x-cloak class="mb-5 flex items-center justify-between gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-800">
                        <span>{{ session('error') }}</span>
                        <button type="button" @click="show = false" class="text-rose-600 hover:text-rose-900 font-bold cursor-pointer">&times;</button>
                    </div>
                @endif

                @yield('content', $slot ?? '')
            </main>
        </div>
    </div>
</body>
</html>
