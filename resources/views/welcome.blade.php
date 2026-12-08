<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Smart Hotspot K3 — HotspotOS Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            line-height: 1.55;
        }

        .lp-header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .lp-container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .lp-header-inner {
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .lp-brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #0f172a;
        }

        .lp-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 13px;
            font-weight: 700;
            display: grid;
            place-items: center;
        }

        .lp-brand-title {
            display: block;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.2;
        }

        .lp-brand-sub {
            display: block;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            color: #1d4ed8;
            line-height: 1.3;
        }

        .lp-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 600;
        }

        .lp-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #2563eb;
        }

        .lp-hero {
            padding: 44px 0 36px;
        }

        .lp-hero-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 28px;
            align-items: center;
        }

        .lp-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            border-radius: 999px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #1e3a8a;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 600;
        }

        .lp-h1 {
            margin: 16px 0 12px;
            font-size: 38px;
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .lp-lead {
            margin: 0;
            font-size: 14.5px;
            color: #475569;
            max-width: 580px;
        }

        .lp-lead code {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12.5px;
            color: #1d4ed8;
            background: #dbeafe;
            padding: 2px 6px;
            border-radius: 6px;
        }

        .lp-console {
            background: linear-gradient(160deg, #061024 0%, #091b3d 60%, #050d1c 100%);
            color: #ffffff;
            border: 1px solid #1e293b;
            border-radius: 20px;
            padding: 22px;
            box-shadow: 0 16px 32px -18px rgba(15, 23, 42, 0.45);
        }

        .lp-console-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
        }

        .lp-ready {
            color: #6ee7b7;
            background: rgba(6, 78, 59, 0.65);
            border: 1px solid rgba(52, 211, 153, 0.3);
            padding: 3px 9px;
            border-radius: 999px;
            font-weight: 600;
        }

        .lp-tabs {
            display: flex;
            gap: 6px;
            margin-top: 14px;
            flex-wrap: wrap;
        }

        .lp-tab {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(148, 163, 184, 0.2);
            color: #cbd5e1;
            border-radius: 9px;
            padding: 6px 11px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
        }

        .lp-tab.active {
            background: #2563eb;
            border-color: #3b82f6;
            color: #ffffff;
        }

        .lp-console-panel {
            margin-top: 14px;
            background: rgba(15, 23, 42, 0.75);
            border: 1px solid rgba(148, 163, 184, 0.15);
            border-radius: 14px;
            padding: 16px;
        }

        .lp-section {
            padding: 20px 0 44px;
        }

        .lp-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 4px 16px -10px rgba(15, 23, 42, 0.08);
        }

        .lp-section-tag {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #1d4ed8;
        }

        .lp-h2 {
            margin: 6px 0 6px;
            font-size: 22px;
            font-weight: 700;
            color: #0f172a;
        }

        .lp-muted {
            margin: 0;
            font-size: 13px;
            color: #64748b;
        }

        .lp-feature-grid {
            margin-top: 18px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }

        .lp-feature-item {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            text-align: left;
            cursor: pointer;
            transition: border-color 0.15s, background 0.15s;
        }

        .lp-feature-item:hover {
            border-color: #93c5fd;
            background: #eff6ff;
        }

        .lp-feature-item.selected {
            border-color: #2563eb;
            background: #eff6ff;
        }

        .lp-detail-box {
            margin-top: 14px;
            background: #f8fafc;
            border: 1px solid #bfdbfe;
            border-radius: 14px;
            padding: 16px;
            font-size: 13px;
            color: #1e293b;
        }

        .lp-two-col {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 18px;
            margin-top: 18px;
        }

        .lp-calc-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-top: 14px;
        }

        .lp-input, .lp-select {
            width: 100%;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 13px;
        }

        .lp-preview-chip {
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: 12px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 12.5px;
        }

        .lp-team-list {
            margin-top: 14px;
            display: grid;
            gap: 10px;
        }

        .lp-team-row {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 13px;
        }

        .lp-footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 18px 0;
            margin-top: auto;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            color: #64748b;
        }

        .lp-footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 900px) {
            .lp-hero-grid,
            .lp-feature-grid,
            .lp-two-col {
                grid-template-columns: 1fr;
            }
            .lp-h1 {
                font-size: 30px;
            }
        }
    </style>
</head>
<body class="antialiased flex flex-col">
    <header class="lp-header">
        <div class="lp-container lp-header-inner">
            <a href="{{ url('/') }}" class="lp-brand">
                <span class="lp-logo">MT</span>
                <span>
                    <span class="lp-brand-title">Smart Hotspot K3</span>
                    <span class="lp-brand-sub">Kelompok 3 • TKJ &amp; RPL</span>
                </span>
            </a>

            <span class="lp-badge">
                <span class="lp-dot"></span>
                <span>hAP lite • RB941-2nD-TC</span>
            </span>
        </div>
    </header>

    <main class="flex-1">
        {{-- Hero & Panel Interaktif --}}
        <section class="lp-hero">
            <div class="lp-container lp-hero-grid">
                <div>
                    <div class="lp-pill">
                        <span class="lp-dot"></span>
                        <span>Laravel + RouterOS API + MySQL</span>
                    </div>

                    <h1 class="lp-h1">
                        Kendali Hotspot &amp; Durasi Akses yang Rapi dan Terukur.
                    </h1>

                    <p class="lp-lead">
                        Sistem manajemen hotspot hasil kolaborasi <strong class="text-slate-900">TKJ &amp; RPL Kelompok 3</strong> untuk mengatur akun pengguna, memantau sesi aktif, menetapkan <code class="font-mono">limit-uptime</code>, dan menjaga alur jaringan tetap tertib.
                    </p>
                </div>

                {{-- Panel Tab Interaktif --}}
                <div
                    x-data="{
                        tab: 'router',
                        items: {
                            router: {
                                label: 'PERANGKAT GATEWAY',
                                title: 'MikroTik hAP lite (RB941-2nD-TC)',
                                desc: 'Menangani autentikasi hotspot klien, pembagian sesi aktif, serta penerapan batas durasi koneksi langsung pada RouterOS.',
                                metaLeft: 'API SOCKET READY',
                                metaRight: 'smart_hotspot_k3'
                            },
                            sessions: {
                                label: 'MONITORING SESI',
                                title: 'Active Sessions & Kontrol Koneksi',
                                desc: 'Memantau perangkat klien yang sedang terhubung (IP address, MAC address, dan uptime) serta memutus sesi bila diperlukan.',
                                metaLeft: 'REAL-TIME VIEW',
                                metaRight: 'SESSION GUARD'
                            },
                            uptime: {
                                label: 'KEBIJAKAN DURASI',
                                title: 'Manajemen Limit Uptime',
                                desc: 'Menentukan batas waktu akses per akun pengguna dalam satuan menit, jam, atau hari agar durasi pemakaian terkendali.',
                                metaLeft: 'DURATION POLICY',
                                metaRight: 'limit-uptime'
                            }
                        }
                    }"
                    class="lp-console"
                >
                    <div class="lp-console-top">
                        <span class="text-sky-300 font-semibold">INTERACTIVE SYSTEM OVERVIEW</span>
                        <span class="lp-ready">READY</span>
                    </div>

                    <div class="lp-tabs">
                        <button
                            type="button"
                            @click="tab = 'router'"
                            :class="tab === 'router' ? 'lp-tab active' : 'lp-tab'"
                        >
                            Router
                        </button>
                        <button
                            type="button"
                            @click="tab = 'sessions'"
                            :class="tab === 'sessions' ? 'lp-tab active' : 'lp-tab'"
                        >
                            Active Users
                        </button>
                        <button
                            type="button"
                            @click="tab = 'uptime'"
                            :class="tab === 'uptime' ? 'lp-tab active' : 'lp-tab'"
                        >
                            Limit Uptime
                        </button>
                    </div>

                    <div class="lp-console-panel">
                        <div class="font-mono text-[10px] font-bold tracking-wider text-sky-300" x-text="items[tab].label"></div>
                        <div class="text-base font-bold text-white mt-1" x-text="items[tab].title"></div>
                        <p class="text-xs text-slate-300 mt-1.5 mb-0" x-text="items[tab].desc"></p>

                        <div class="mt-4 pt-3 border-t border-slate-700/80 flex items-center justify-between font-mono text-[11px] text-slate-300">
                            <span x-text="items[tab].metaLeft"></span>
                            <span class="text-sky-300 font-semibold" x-text="items[tab].metaRight"></span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Fitur Interaktif --}}
        <section class="lp-section">
            <div class="lp-container">
                <div
                    x-data="{
                        selected: 'monitor',
                        details: {
                            monitor: 'Menampilkan daftar klien yang sedang online beserta IP address, MAC address, dan lama waktu terhubung (uptime).',
                            crud: 'Mendukung penambahan, pembaruan, pengaktifan/penonaktifan, dan penghapusan akun pengguna hotspot secara terstruktur.',
                            portal: 'Menyediakan tampilan login dan informasi status sesi bagi pengguna jaringan hotspot.'
                        }
                    }"
                    class="lp-card"
                >
                    <div class="lp-section-tag">Komponen Sistem (Klik Kartu)</div>
                    <h2 class="lp-h2">Fungsi Utama Smart Hotspot K3</h2>
                    <p class="lp-muted">Pilih salah satu modul di bawah untuk melihat ringkasan perannya.</p>

                    <div class="lp-feature-grid">
                        <button
                            type="button"
                            @click="selected = 'monitor'"
                            :class="selected === 'monitor' ? 'lp-feature-item selected' : 'lp-feature-item'"
                        >
                            <div class="font-mono text-[10px] font-bold text-blue-700">01 / MONITORING</div>
                            <div class="text-sm font-bold text-slate-900 mt-1">Active Sessions</div>
                            <div class="text-xs text-slate-600 mt-0.5">Pantau IP, MAC &amp; uptime</div>
                        </button>

                        <button
                            type="button"
                            @click="selected = 'crud'"
                            :class="selected === 'crud' ? 'lp-feature-item selected' : 'lp-feature-item'"
                        >
                            <div class="font-mono text-[10px] font-bold text-blue-700">02 / AKUN USER</div>
                            <div class="text-sm font-bold text-slate-900 mt-1">Manajemen User</div>
                            <div class="text-xs text-slate-600 mt-0.5">CRUD &amp; status aktif user</div>
                        </button>

                        <button
                            type="button"
                            @click="selected = 'portal'"
                            :class="selected === 'portal' ? 'lp-feature-item selected' : 'lp-feature-item'"
                        >
                            <div class="font-mono text-[10px] font-bold text-blue-700">03 / KLIEN</div>
                            <div class="text-sm font-bold text-slate-900 mt-1">Captive Portal</div>
                            <div class="text-xs text-slate-600 mt-0.5">Halaman login &amp; status</div>
                        </button>
                    </div>

                    <div class="lp-detail-box" x-text="details[selected]"></div>
                </div>

                {{-- Kalkulator Simulasi Limit Uptime & Tim K3 --}}
                <div class="lp-two-col">
                    <div
                        x-data="{
                            durasi: 2,
                            satuan: 'h',
                            get kodeFormat() {
                                const n = Math.max(1, parseInt(this.durasi || 1, 10));
                                return `${n}${this.satuan}`;
                            },
                            get keterangan() {
                                const n = Math.max(1, parseInt(this.durasi || 1, 10));
                                if (this.satuan === 'm') return `${n} menit durasi akses`;
                                if (this.satuan === 'd') return `${n} hari durasi akses`;
                                return `${n} jam durasi akses`;
                            }
                        }"
                        class="lp-card"
                    >
                        <div class="lp-section-tag">Simulasi Interaktif</div>
                        <h2 class="lp-h2">Format Limit Uptime</h2>
                        <p class="lp-muted">Uji nilai dan satuan durasi untuk melihat format parameter RouterOS.</p>

                        <div class="lp-calc-row">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nilai Durasi</label>
                                <input type="number" min="1" x-model="durasi" class="lp-input">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Satuan</label>
                                <select x-model="satuan" class="lp-select">
                                    <option value="m">Menit (m)</option>
                                    <option value="h">Jam (h)</option>
                                    <option value="d">Hari (d)</option>
                                </select>
                            </div>
                        </div>

                        <div class="lp-preview-chip">
                            <span class="text-slate-700" x-text="keterangan"></span>
                            <span class="font-mono font-bold text-blue-800" x-text="`limit-uptime=${kodeFormat}`"></span>
                        </div>
                    </div>

                    <div class="lp-card">
                        <div class="lp-section-tag">Tim Pengembang</div>
                        <h2 class="lp-h2">Kelompok 3 • TKJ &amp; RPL</h2>
                        <p class="lp-muted">Kolaborasi pengelolaan jaringan dan aplikasi web.</p>

                        <div class="lp-team-list">
                            <div class="lp-team-row">
                                <strong class="text-slate-900">Luqman</strong>
                                <span class="font-mono text-xs font-semibold text-blue-700">RPL</span>
                            </div>
                            <div class="lp-team-row">
                                <strong class="text-slate-900">Royyan</strong>
                                <span class="font-mono text-xs font-semibold text-blue-700">TKJ</span>
                            </div>
                            <div class="lp-team-row">
                                <strong class="text-slate-900">Affan</strong>
                                <span class="font-mono text-xs font-semibold text-blue-700">TKJ</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="lp-footer">
        <div class="lp-container lp-footer-inner">
            <span>Smart Hotspot K3 • Kelompok 3</span>
            <span>MikroTik hAP lite • Laravel</span>
        </div>
    </footer>
</body>
</html>
