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

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            line-height: 1.6;
        }

        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 22px;
        }

        /* Topbar */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #e2e8f0;
        }

        .topbar-inner {
            height: 66px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #0f172a;
        }

        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 11px;
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            color: #ffffff;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 13px;
            font-weight: 700;
            display: grid;
            place-items: center;
            box-shadow: 0 6px 14px -4px rgba(37, 99, 235, 0.45);
        }

        .brand-name {
            display: block;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: -0.01em;
            line-height: 1.2;
        }

        .brand-tag {
            display: block;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 600;
            color: #1d4ed8;
            line-height: 1.3;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
            transition: color 0.15s;
        }

        .nav-links a:hover {
            color: #1d4ed8;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .hw-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 700;
        }

        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: #2563eb;
        }

        .btn-login-top {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 700;
            transition: background 0.15s;
        }

        .btn-login-top:hover {
            background: #1d4ed8;
        }

        /* Hero Section */
        .hero {
            position: relative;
            background:
                radial-gradient(circle at 82% 18%, rgba(37, 99, 235, 0.11), transparent 46%),
                radial-gradient(circle at 12% 35%, rgba(14, 165, 233, 0.08), transparent 44%),
                linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border-bottom: 1px solid #e2e8f0;
            padding: 52px 0 56px;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.12fr 0.88fr;
            gap: 34px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11.5px;
            font-weight: 700;
        }

        .hero-title {
            margin: 18px 0 14px;
            font-size: 40px;
            font-weight: 800;
            line-height: 1.14;
            letter-spacing: -0.025em;
            color: #0f172a;
        }

        .hero-title span {
            color: #2563eb;
        }

        .hero-desc {
            margin: 0;
            font-size: 15px;
            color: #475569;
            max-width: 580px;
        }

        .hero-desc code {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12.5px;
            color: #1d4ed8;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 1px 6px;
            border-radius: 6px;
        }

        .hero-cta-row {
            margin-top: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            padding: 11px 20px;
            border-radius: 12px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13.5px;
            font-weight: 700;
            box-shadow: 0 8px 18px -8px rgba(37, 99, 235, 0.55);
            transition: background 0.15s;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 12px;
            background: #ffffff;
            color: #1e293b;
            border: 1px solid #cbd5e1;
            font-size: 13.5px;
            font-weight: 700;
            transition: background 0.15s, border-color 0.15s;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
            border-color: #94a3b8;
        }

        .hero-highlights {
            margin-top: 26px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            max-width: 580px;
        }

        .highlight-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 13px 14px;
            box-shadow: 0 2px 8px -4px rgba(15, 23, 42, 0.06);
        }

        .highlight-num {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 700;
            color: #2563eb;
        }

        .highlight-label {
            margin-top: 3px;
            font-size: 13px;
            font-weight: 700;
            color: #0f172a;
        }

        .highlight-sub {
            font-size: 11px;
            color: #64748b;
        }

        /* Interactive Console Preview Card */
        .console-card {
            position: relative;
            background:
                radial-gradient(circle at 80% 15%, rgba(37, 99, 235, 0.34), transparent 55%),
                linear-gradient(160deg, #061024 0%, #091a38 58%, #050d1c 100%);
            color: #ffffff;
            border: 1px solid #1e293b;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 24px 44px -22px rgba(6, 16, 36, 0.65);
            overflow: hidden;
        }

        .console-card::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(148, 163, 184, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.04) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        .console-card > * {
            position: relative;
            z-index: 1;
        }

        .console-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 14px;
            border-bottom: 1px solid rgba(148, 163, 184, 0.16);
        }

        .console-dots {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .console-dots span {
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: rgba(148, 163, 184, 0.35);
        }

        .console-dots span:first-child {
            background: #38bdf8;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(6, 78, 59, 0.75);
            border: 1px solid rgba(52, 211, 153, 0.3);
            color: #6ee7b7;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 10.5px;
            font-weight: 700;
        }

        .status-pill i {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: #34d399;
            display: inline-block;
        }

        .console-tabs {
            display: flex;
            gap: 6px;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        .tab-btn {
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.22);
            color: #cbd5e1;
            border-radius: 9px;
            padding: 6px 11px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s;
        }

        .tab-btn:hover {
            border-color: #60a5fa;
            color: #ffffff;
        }

        .tab-btn.active {
            background: #2563eb;
            border-color: #3b82f6;
            color: #ffffff;
        }

        .console-screen {
            margin-top: 14px;
            background: rgba(9, 18, 38, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 14px;
            padding: 18px;
        }

        .screen-kicker {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #60a5fa;
        }

        .screen-title {
            margin: 6px 0;
            font-size: 16px;
            font-weight: 700;
            color: #ffffff;
        }

        .screen-text {
            margin: 0;
            font-size: 12.5px;
            color: #cbd5e1;
            line-height: 1.6;
        }

        .screen-metrics {
            margin-top: 14px;
            padding-top: 12px;
            border-top: 1px solid rgba(148, 163, 184, 0.15);
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
        }

        .metric-mini {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 10px;
            padding: 9px 11px;
        }

        .metric-mini span {
            display: block;
            font-size: 9.5px;
            color: #94a3b8;
        }

        .metric-mini strong {
            display: block;
            margin-top: 2px;
            color: #7dd3fc;
            font-weight: 700;
        }

        /* Section Common */
        .section {
            padding: 52px 0;
        }

        .section-head {
            max-width: 680px;
            margin-bottom: 28px;
        }

        .section-kicker {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #2563eb;
        }

        .section-title {
            margin: 6px 0 8px;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .section-sub {
            margin: 0;
            font-size: 14px;
            color: #64748b;
        }

        /* Features Explorer */
        .features-layout {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 20px;
            align-items: start;
        }

        .feature-list {
            display: grid;
            gap: 12px;
        }

        .feature-card {
            width: 100%;
            text-align: left;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px 20px;
            cursor: pointer;
            transition: all 0.15s;
        }

        .feature-card:hover {
            border-color: #93c5fd;
            background: #f8fafc;
        }

        .feature-card.active {
            border-color: #2563eb;
            background: #eff6ff;
            box-shadow: 0 8px 20px -12px rgba(37, 99, 235, 0.35);
        }

        .feature-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .feature-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 700;
            color: #2563eb;
        }

        .feature-pill {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 10px;
            font-weight: 600;
            padding: 3px 8px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
        }

        .feature-card.active .feature-pill {
            background: #dbeafe;
            color: #1e40af;
        }

        .feature-name {
            margin: 6px 0 4px;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .feature-short {
            margin: 0;
            font-size: 12.5px;
            color: #64748b;
        }

        .feature-inspector {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 12px 28px -16px rgba(15, 23, 42, 0.14);
        }

        .inspector-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 8px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 700;
        }

        .inspector-title {
            margin: 12px 0 8px;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }

        .inspector-desc {
            margin: 0 0 16px;
            font-size: 13.5px;
            color: #475569;
        }

        .inspector-points {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 10px;
        }

        .inspector-points li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 12.5px;
            color: #1e293b;
        }

        .check-dot {
            width: 18px;
            height: 18px;
            border-radius: 999px;
            background: #2563eb;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            margin-top: 1px;
        }

        /* Workflow Strip */
        .workflow-band {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            border-bottom: 1px solid #e2e8f0;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .step-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
        }

        .step-num {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            font-weight: 700;
            display: grid;
            place-items: center;
        }

        .step-title {
            margin: 12px 0 6px;
            font-size: 14.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .step-desc {
            margin: 0;
            font-size: 12.5px;
            color: #64748b;
        }

        /* Interactive Simulator & Team */
        .bottom-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 20px;
        }

        .panel-white {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 6px 20px -14px rgba(15, 23, 42, 0.1);
        }

        .sim-inputs {
            margin-top: 16px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        .sim-label {
            display: block;
            font-size: 11.5px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }

        .sim-control {
            width: 100%;
            padding: 9px 12px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            font-size: 13px;
            font-weight: 600;
        }

        .sim-output {
            margin-top: 16px;
            border-radius: 14px;
            background: #0b1221;
            color: #e2e8f0;
            padding: 15px 16px;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            line-height: 1.65;
        }

        .sim-output .cmd-key {
            color: #7dd3fc;
        }

        .sim-output .cmd-val {
            color: #6ee7b7;
        }

        .team-stack {
            margin-top: 16px;
            display: grid;
            gap: 10px;
        }

        .member-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 13px 15px;
            border-radius: 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .member-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #dbeafe;
            color: #1d4ed8;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 12px;
            font-weight: 800;
            display: grid;
            place-items: center;
        }

        .member-name {
            font-size: 13.5px;
            font-weight: 700;
            color: #0f172a;
        }

        .member-role {
            font-size: 11.5px;
            color: #64748b;
        }

        .role-tag {
            padding: 4px 10px;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1d4ed8;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 700;
        }

        /* Footer */
        .footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 20px 0;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11.5px;
            color: #64748b;
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        @media (max-width: 960px) {
            .hero-grid,
            .features-layout,
            .bottom-grid {
                grid-template-columns: 1fr;
            }
            .steps-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
            .nav-links,
            .hw-chip {
                display: none;
            }
            .hero-title {
                font-size: 31px;
            }
        }

        @media (max-width: 600px) {
            .hero-highlights,
            .steps-grid,
            .sim-inputs {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    {{-- Topbar --}}
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-mark">MT</span>
                <span>
                    <span class="brand-name">Smart Hotspot K3</span>
                    <span class="brand-tag">HotspotOS • TKJ &amp; RPL</span>
                </span>
            </a>

            <nav class="nav-links">
                <a href="#fitur">Fitur Website</a>
                <a href="#alur">Alur Kerja</a>
                <a href="#simulasi">Simulasi &amp; Tim</a>
            </nav>

            <div class="topbar-actions">
                <span class="hw-chip">
                    <span class="pulse-dot"></span>
                    <span>RB941-2nD-TC</span>
                </span>

                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-login-top">
                        <span>Dashboard</span>
                        <span>&rarr;</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-login-top">
                        <span>Login Admin</span>
                        <span>&rarr;</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <div class="eyebrow">
                    <span class="pulse-dot"></span>
                    <span>MikroTik hAP lite • Laravel + RouterOS API</span>
                </div>

                <h1 class="hero-title">
                    Kendali <span>Hotspot &amp; Durasi Akses</span> dalam Satu Panel Terpadu.
                </h1>

                <p class="hero-desc">
                    <strong>Smart Hotspot K3</strong> adalah aplikasi web manajemen jaringan hasil kolaborasi <strong>TKJ &amp; RPL Kelompok 3</strong> untuk mengelola akun pengguna hotspot, memantau sesi klien aktif secara langsung, mengatur batas waktu akses (<code>limit-uptime</code>), dan memutus sesi yang bermasalah.
                </p>

                <div class="hero-cta-row">
                    @auth
                        <a href="{{ route('admin.dashboard') }}" class="btn-primary">
                            <span>Buka Panel Admin</span>
                            <span>&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">
                            <span>Masuk Halaman Login</span>
                            <span>&rarr;</span>
                        </a>
                    @endauth

                    <a href="#fitur" class="btn-secondary">
                        <span>Jelajahi Fitur</span>
                    </a>
                </div>

                <div class="hero-highlights">
                    <div class="highlight-box">
                        <div class="highlight-num">01 • MONITOR</div>
                        <div class="highlight-label">Sesi Real-Time</div>
                        <div class="highlight-sub">IP, MAC &amp; uptime klien</div>
                    </div>
                    <div class="highlight-box">
                        <div class="highlight-num">02 • KONTROL</div>
                        <div class="highlight-label">CRUD &amp; Limit</div>
                        <div class="highlight-sub">Akun &amp; batas durasi</div>
                    </div>
                    <div class="highlight-box">
                        <div class="highlight-num">03 • PORTAL</div>
                        <div class="highlight-label">Captive Portal</div>
                        <div class="highlight-sub">Login &amp; status klien</div>
                    </div>
                </div>
            </div>

            {{-- Interactive Console Preview --}}
            <div
                x-data="{
                    activeTab: 'dashboard',
                    screens: {
                        dashboard: {
                            kicker: 'MODUL 01 • DASHBOARD ADMIN',
                            title: 'Ringkasan Status Router & Statistik Hotspot',
                            text: 'Menampilkan status koneksi API ke MikroTik hAP lite, total user terdaftar, jumlah perangkat yang sedang aktif, kebijakan limit-uptime default, serta tabel sesi aktif terkini.',
                            m1Label: 'ROUTER TARGET',
                            m1Value: 'MikroTik hAP lite',
                            m2Label: 'DATABASE',
                            m2Value: 'smart_hotspot_k3'
                        },
                        active: {
                            kicker: 'MODUL 02 • ACTIVE USERS',
                            title: 'Pemantauan Klien Online & Kick Sesi',
                            text: 'Melacak setiap perangkat yang terhubung lengkap dengan username, IP address, MAC address, dan lama uptime, disertai aksi cepat untuk memutus koneksi klien tertentu.',
                            m1Label: 'DATA KLIEN',
                            m1Value: 'IP • MAC • Uptime',
                            m2Label: 'AKSI CEPAT',
                            m2Value: 'Kick Active Session'
                        },
                        users: {
                            kicker: 'MODUL 03 • USER & LIMIT UPTIME',
                            title: 'Manajemen Akun & Kebijakan Durasi Akses',
                            text: 'Membuat akun hotspot baru, memperbarui profil dan password, mengaktifkan atau menonaktifkan akses user, serta menetapkan batas waktu koneksi (menit, jam, hari).',
                            m1Label: 'OPERASI DATA',
                            m1Value: 'Create • Update • Toggle',
                            m2Label: 'PARAMETER',
                            m2Value: 'limit-uptime'
                        },
                        portal: {
                            kicker: 'MODUL 04 • CAPTIVE PORTAL',
                            title: 'Halaman Login & Status Koneksi Pengguna',
                            text: 'Antarmuka login khusus pengguna hotspot saat pertama kali tersambung ke Wi-Fi, dilengkapi halaman status untuk memantau sisa waktu akses dan kuota data.',
                            m1Label: 'HALAMAN KLIEN',
                            m1Value: 'login.html & status.html',
                            m2Label: 'AUTENTIKASI',
                            m2Value: 'RouterOS Hotspot'
                        }
                    }
                }"
                class="console-card"
            >
                <div class="console-head">
                    <div class="console-dots">
                        <span></span><span></span><span></span>
                    </div>
                    <span class="status-pill">
                        <i></i>
                        <span>API SOCKET READY</span>
                    </span>
                </div>

                <div class="console-tabs">
                    <button
                        type="button"
                        @click="activeTab = 'dashboard'"
                        :class="activeTab === 'dashboard' ? 'tab-btn active' : 'tab-btn'"
                    >
                        Dashboard
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'active'"
                        :class="activeTab === 'active' ? 'tab-btn active' : 'tab-btn'"
                    >
                        Active Users
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'users'"
                        :class="activeTab === 'users' ? 'tab-btn active' : 'tab-btn'"
                    >
                        User &amp; Limit
                    </button>
                    <button
                        type="button"
                        @click="activeTab = 'portal'"
                        :class="activeTab === 'portal' ? 'tab-btn active' : 'tab-btn'"
                    >
                        Captive Portal
                    </button>
                </div>

                <div class="console-screen">
                    <div class="screen-kicker" x-text="screens[activeTab].kicker"></div>
                    <h2 class="screen-title" x-text="screens[activeTab].title"></h2>
                    <p class="screen-text" x-text="screens[activeTab].text"></p>

                    <div class="screen-metrics">
                        <div class="metric-mini">
                            <span x-text="screens[activeTab].m1Label"></span>
                            <strong x-text="screens[activeTab].m1Value"></strong>
                        </div>
                        <div class="metric-mini">
                            <span x-text="screens[activeTab].m2Label"></span>
                            <strong x-text="screens[activeTab].m2Value"></strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Penjelasan Fitur Website Interaktif --}}
    <section id="fitur" class="section">
        <div class="container">
            <div class="section-head">
                <div class="section-kicker">Fitur Utama Website</div>
                <h2 class="section-title">Apa Saja yang Bisa Dilakukan di Smart Hotspot K3?</h2>
                <p class="section-sub">Klik salah satu fitur di sebelah kiri untuk melihat detail fungsi dan manfaatnya dalam pengelolaan jaringan hotspot.</p>
            </div>

            <div
                x-data="{
                    selectedFeature: 'f1',
                    features: {
                        f1: {
                            badge: '01 / MONITORING DASHBOARD',
                            title: 'Dashboard Ringkasan & Status Perangkat MikroTik',
                            desc: 'Menjadi pusat kendali utama bagi administrator untuk memastikan koneksi antara server Laravel dan router MikroTik hAP lite berjalan normal.',
                            points: [
                                'Menampilkan indikator koneksi RouterOS API secara langsung (Online / Standby).',
                                'Menyajikan ringkasan jumlah total user hotspot terdaftar dan jumlah sesi aktif saat ini.',
                                'Menampilkan daftar sesi aktif terbaru lengkap dengan pencarian cepat berdasarkan username, IP, atau MAC.'
                            ]
                        },
                        f2: {
                            badge: '02 / ACTIVE SESSIONS & KICK',
                            title: 'Pemantauan Pengguna Aktif & Pemutusan Sesi',
                            desc: 'Memudahkan admin memantau siapa saja yang sedang menggunakan bandwidth hotspot dan mengambil tindakan cepat bila terjadi penyalahgunaan.',
                            points: [
                                'Melihat detail setiap klien online: nama user, alamat IP lokal, MAC address perangkat, dan durasi uptime.',
                                'Fitur pencarian instan untuk menemukan perangkat tertentu di antara banyak klien yang terhubung.',
                                'Fitur Kick Sesi untuk memutus koneksi user aktif secara langsung dari panel web.'
                            ]
                        },
                        f3: {
                            badge: '03 / CRUD USER & LIMIT UPTIME',
                            title: 'Manajemen Akun Hotspot & Batas Durasi Akses',
                            desc: 'Mengelola seluruh data pengguna hotspot dengan pengaturan waktu akses yang terstruktur langsung ke MikroTik.',
                            points: [
                                'Tambah dan edit akun user hotspot lengkap dengan username, password, dan profil kecepatan (Siswa, Guru, Tamu).',
                                'Atur parameter limit-uptime dalam satuan menit (m), jam (h), atau hari (d) sehingga koneksi otomatis berhenti saat waktu habis.',
                                'Toggle aktif/nonaktif akun dalam satu klik serta penghapusan akun yang sudah tidak digunakan.'
                            ]
                        },
                        f4: {
                            badge: '04 / CAPTIVE PORTAL KLIEN',
                            title: 'Halaman Login & Status Koneksi Pengguna',
                            desc: 'Memberikan pengalaman akses Wi-Fi yang jelas bagi pengguna akhir sebelum dan sesudah terhubung ke internet.',
                            points: [
                                'Halaman login.html responsif yang terhubung dengan autentikasi Hotspot MikroTik.',
                                'Halaman status.html untuk menampilkan informasi sesi aktif, sisa waktu (session-time-left), dan pemakaian data upload/download.',
                                'Tombol logout mandiri bagi klien untuk mengakhiri sesi lebih awal.'
                            ]
                        }
                    }
                }"
                class="features-layout"
            >
                <div class="feature-list">
                    <button
                        type="button"
                        @click="selectedFeature = 'f1'"
                        :class="selectedFeature === 'f1' ? 'feature-card active' : 'feature-card'"
                    >
                        <div class="feature-top">
                            <span class="feature-code">FITUR 01</span>
                            <span class="feature-pill">Admin Panel</span>
                        </div>
                        <h3 class="feature-name">Dashboard Ringkasan Sistem</h3>
                        <p class="feature-short">Status router hAP lite, statistik user, dan ringkasan sesi terkini.</p>
                    </button>

                    <button
                        type="button"
                        @click="selectedFeature = 'f2'"
                        :class="selectedFeature === 'f2' ? 'feature-card active' : 'feature-card'"
                    >
                        <div class="feature-top">
                            <span class="feature-code">FITUR 02</span>
                            <span class="feature-pill">Real-Time</span>
                        </div>
                        <h3 class="feature-name">Active Users &amp; Kick Sesi</h3>
                        <p class="feature-short">Pantau IP, MAC, uptime klien aktif, dan putuskan sesi bermasalah.</p>
                    </button>

                    <button
                        type="button"
                        @click="selectedFeature = 'f3'"
                        :class="selectedFeature === 'f3' ? 'feature-card active' : 'feature-card'"
                    >
                        <div class="feature-top">
                            <span class="feature-code">FITUR 03</span>
                            <span class="feature-pill">CRUD &amp; Durasi</span>
                        </div>
                        <h3 class="feature-name">Manajemen User &amp; Limit Uptime</h3>
                        <p class="feature-short">Tambah, edit, toggle status, dan atur batas waktu akses user.</p>
                    </button>

                    <button
                        type="button"
                        @click="selectedFeature = 'f4'"
                        :class="selectedFeature === 'f4' ? 'feature-card active' : 'feature-card'"
                    >
                        <div class="feature-top">
                            <span class="feature-code">FITUR 04</span>
                            <span class="feature-pill">Client Portal</span>
                        </div>
                        <h3 class="feature-name">Captive Portal (Login &amp; Status)</h3>
                        <p class="feature-short">Halaman masuk Wi-Fi dan pemantauan sisa durasi untuk pengguna.</p>
                    </button>
                </div>

                <div class="feature-inspector">
                    <span class="inspector-badge" x-text="features[selectedFeature].badge"></span>
                    <h3 class="inspector-title" x-text="features[selectedFeature].title"></h3>
                    <p class="inspector-desc" x-text="features[selectedFeature].desc"></p>

                    <ul class="inspector-points">
                        <template x-for="(point, idx) in features[selectedFeature].points" :key="idx">
                            <li>
                                <span class="check-dot">&#10003;</span>
                                <span x-text="point"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur Kerja Sistem --}}
    <section id="alur" class="section workflow-band">
        <div class="container">
            <div class="section-head">
                <div class="section-kicker">Alur Kerja Sistem</div>
                <h2 class="section-title">Bagaimana Web Terhubung dengan MikroTik?</h2>
                <p class="section-sub">Integrasi terstruktur antara aplikasi web Laravel, database lokal, dan RouterOS pada perangkat hAP lite.</p>
            </div>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-num">01</div>
                    <h3 class="step-title">Admin Membuat Akun</h3>
                    <p class="step-desc">Admin mengisi username, password, profil, dan durasi limit-uptime melalui panel web.</p>
                </div>

                <div class="step-card">
                    <div class="step-num">02</div>
                    <h3 class="step-title">Sinkron RouterOS API</h3>
                    <p class="step-desc">Laravel mengirim perintah ke RouterOS API untuk mendaftarkan user ke MikroTik hAP lite.</p>
                </div>

                <div class="step-card">
                    <div class="step-num">03</div>
                    <h3 class="step-title">Klien Login di Portal</h3>
                    <p class="step-desc">Pengguna memasukkan akun pada halaman captive portal Wi-Fi untuk mulai mengakses internet.</p>
                </div>

                <div class="step-card">
                    <div class="step-num">04</div>
                    <h3 class="step-title">Pantau &amp; Batasi Sesi</h3>
                    <p class="step-desc">Admin memantau sesi aktif dan koneksi otomatis berhenti saat durasi limit-uptime tercapai.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Simulasi Limit Uptime & Kolaborasi Tim --}}
    <section id="simulasi" class="section">
        <div class="container bottom-grid">
            <div
                x-data="{
                    userSample: 'siswa-rpl01',
                    durasi: 2,
                    satuan: 'h',
                    get formattedUptime() {
                        const val = Math.max(1, parseInt(this.durasi || 1, 10));
                        return `${val}${this.satuan}`;
                    },
                    get readableDuration() {
                        const val = Math.max(1, parseInt(this.durasi || 1, 10));
                        if (this.satuan === 'm') return `${val} menit`;
                        if (this.satuan === 'd') return `${val} hari`;
                        return `${val} jam`;
                    }
                }"
                class="panel-white"
            >
                <div class="section-kicker">Simulasi Parameter RouterOS</div>
                <h2 class="section-title" style="font-size: 22px;">Pratinjau Aturan Limit Uptime</h2>
                <p class="section-sub">Ubah contoh username dan durasi untuk melihat format perintah yang dikirim ke MikroTik.</p>

                <div class="sim-inputs">
                    <div>
                        <label class="sim-label">Contoh Username</label>
                        <input type="text" x-model="userSample" class="sim-control" placeholder="siswa-rpl01">
                    </div>
                    <div>
                        <label class="sim-label">Nilai Waktu</label>
                        <input type="number" min="1" x-model="durasi" class="sim-control">
                    </div>
                    <div>
                        <label class="sim-label">Satuan</label>
                        <select x-model="satuan" class="sim-control">
                            <option value="m">Menit (m)</option>
                            <option value="h">Jam (h)</option>
                            <option value="d">Hari (d)</option>
                        </select>
                    </div>
                </div>

                <div class="sim-output">
                    <div>/ip/hotspot/user/add</div>
                    <div>
                        <span class="cmd-key">name=</span><span class="cmd-val" x-text="userSample || 'user-k3'"></span>
                        &nbsp;
                        <span class="cmd-key">limit-uptime=</span><span class="cmd-val" x-text="formattedUptime"></span>
                    </div>
                    <div style="margin-top: 6px; color: #94a3b8; font-size: 11px;">
                        # Koneksi user otomatis diputus setelah <span style="color: #ffffff;" x-text="readableDuration"></span>.
                    </div>
                </div>
            </div>

            <div class="panel-white">
                <div class="section-kicker">Kolaborasi Proyek</div>
                <h2 class="section-title" style="font-size: 22px;">Kelompok 3 • TKJ &amp; RPL</h2>
                <p class="section-sub">Pembagian peran pengembangan sistem jaringan dan aplikasi web.</p>

                <div class="team-stack">
                    <div class="member-item">
                        <div class="member-left">
                            <span class="avatar">LQ</span>
                            <div>
                                <div class="member-name">Luqman</div>
                                <div class="member-role">Web Application &amp; UI/UX</div>
                            </div>
                        </div>
                        <span class="role-tag">RPL</span>
                    </div>

                    <div class="member-item">
                        <div class="member-left">
                            <span class="avatar">RY</span>
                            <div>
                                <div class="member-name">Royyan</div>
                                <div class="member-role">Konfigurasi Router &amp; Jaringan</div>
                            </div>
                        </div>
                        <span class="role-tag">TKJ</span>
                    </div>

                    <div class="member-item">
                        <div class="member-left">
                            <span class="avatar">AF</span>
                            <div>
                                <div class="member-name">Affan</div>
                                <div class="member-role">Server &amp; Integrasi MikroTik</div>
                            </div>
                        </div>
                        <span class="role-tag">TKJ</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="footer">
        <div class="container footer-inner">
            <span>Smart Hotspot K3 • Kelompok 3 (TKJ &amp; RPL)</span>
            <span>MikroTik hAP lite (RB941-2nD-TC) • Laravel &amp; MySQL</span>
        </div>
    </footer>
</body>
</html>
