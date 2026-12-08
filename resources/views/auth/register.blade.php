<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — Smart Hotspot K3</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        {{-- Kolom Kiri: Form Login --}}
        <div class="flex items-center justify-center p-6 sm:p-10 bg-white">
            <div class="w-full max-w-md space-y-6">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-sm">
                        K3
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Smart Hotspot System</p>
                        <h1 class="text-xl font-bold text-slate-900">Masuk ke Panel Admin</h1>
                    </div>
                </div>

                <p class="text-sm text-slate-500">
                    Kelola akun hotspot, pantau sesi aktif, dan atur durasi akses pengguna secara terpusat.
                </p>

                @if (session('status'))
                    <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-xs font-medium text-blue-800">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                            Email Admin
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="admin@k3.local"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                        >
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wide text-slate-600 mb-1.5">
                            Password
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-600/20"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-slate-300 text-blue-600 focus:ring-blue-600/20"
                            >
                            <span>Ingat sesi saya</span>
                        </label>
                        <span class="text-xs text-slate-400">Kelompok 3 • RPL &amp; TKJ</span>
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm py-2.5 px-4 transition shadow-sm cursor-pointer"
                    >
                        Masuk Dashboard
                    </button>
                </form>
            </div>
        </div>

        {{-- Kolom Kanan: Ringkasan Sistem --}}
        <div class="hidden lg:flex flex-col justify-between bg-gradient-to-br from-blue-600 via-blue-700 to-slate-900 p-12 text-white">
            <div class="inline-flex items-center gap-2 self-start rounded-full bg-white/10 border border-white/15 px-3.5 py-1.5 text-xs font-medium text-blue-100">
                <span class="h-2 w-2 rounded-full bg-sky-300"></span>
                MikroTik RouterOS API • Laravel Admin
            </div>

            <div class="space-y-5 max-w-lg">
                <h2 class="text-3xl font-bold leading-tight tracking-tight">
                    Manajemen Hotspot Lebih Terkontrol &amp; Terukur
                </h2>
                <p class="text-sm text-blue-100/90 leading-relaxed">
                    Dirancang untuk mempermudah pengelolaan akun pengguna hotspot, pemantauan perangkat yang sedang terhubung, serta pengaturan batas waktu akses (`limit-uptime`) secara praktis.
                </p>

                <div class="grid grid-cols-2 gap-3 pt-2">
                    <div class="rounded-xl bg-white/10 border border-white/10 p-4">
                        <p class="text-xs text-blue-200">Monitoring</p>
                        <p class="text-sm font-semibold mt-0.5">Active Users Real-Time</p>
                    </div>
                    <div class="rounded-xl bg-white/10 border border-white/10 p-4">
                        <p class="text-xs text-blue-200">Kontrol Akses</p>
                        <p class="text-sm font-semibold mt-0.5">User CRUD &amp; Limit Uptime</p>
                    </div>
                </div>
            </div>

            <div class="text-xs text-blue-200/80">
                Smart Hotspot Management System — Kelompok 3
            </div>
        </div>
    </div>
</body>
</html>
