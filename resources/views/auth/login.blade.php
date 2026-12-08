<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login Admin — HotspotOS Management</title>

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
            background: #ffffff;
            color: #0f172a;
        }

        .auth-wrap {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
        }

        .auth-left {
            position: relative;
            background:
                radial-gradient(circle at 72% 28%, rgba(29, 78, 216, 0.34), transparent 58%),
                radial-gradient(circle at 18% 85%, rgba(15, 23, 42, 0.75), transparent 60%),
                linear-gradient(165deg, #060f24 0%, #09193a 52%, #050c1b 100%);
            color: #ffffff;
            padding: 36px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .auth-left::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(to right, rgba(148, 163, 184, 0.032) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.032) 1px, transparent 1px);
            background-size: 38px 38px;
            pointer-events: none;
        }

        .auth-left > * {
            position: relative;
            z-index: 1;
        }

        .left-center {
            my-auto: 0;
            margin-top: auto;
            margin-bottom: auto;
            padding: 28px 0;
        }

        .auth-right {
            background: #ffffff;
            color: #0f172a;
            padding: 36px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .left-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .brand-link {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: #ffffff;
        }

        .brand-box {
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
            flex-shrink: 0;
        }

        .brand-title {
            display: block;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-sub {
            display: block;
            font-size: 12px;
            color: #93c5fd;
            line-height: 1.3;
        }

        .badge-ready {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(6, 46, 38, 0.8);
            border: 1px solid rgba(52, 211, 153, 0.25);
            color: #6ee7b7;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.06em;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: #34d399;
        }

        .hw-pill {
            display: inline-block;
            padding: 6px 13px;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(96, 165, 250, 0.22);
            color: #93c5fd;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
        }

        .hero-heading {
            margin: 18px 0 12px;
            font-size: 38px;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.02em;
            max-width: 520px;
            color: #ffffff;
        }

        .hero-copy {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.65;
            color: #cbd5e1;
            max-width: 520px;
        }

        .hero-copy code {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            color: #7dd3fc;
        }

        .mini-cards {
            margin-top: 28px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            max-width: 580px;
        }

        .mini-card {
            background: rgba(9, 18, 38, 0.78);
            border: 1px solid rgba(148, 163, 184, 0.12);
            border-radius: 12px;
            padding: 15px 16px;
        }

        .mini-tag {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #60a5fa;
            text-transform: uppercase;
        }

        .mini-title {
            margin-top: 7px;
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
        }

        .mini-desc {
            margin-top: 3px;
            font-size: 11px;
            color: #94a3b8;
        }

        .left-footer {
            padding-top: 14px;
            border-top: 1px solid rgba(148, 163, 184, 0.14);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 10.5px;
            letter-spacing: 0.04em;
            color: #94a3b8;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 600;
            color: #1d4ed8;
            text-decoration: none;
        }

        .back-link:hover {
            color: #1e3a8a;
            text-decoration: underline;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
            margin: auto;
        }

        .form-kicker {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #1d4ed8;
            text-transform: uppercase;
        }

        .form-title {
            margin: 6px 0 4px;
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }

        .form-sub {
            margin: 0 0 22px;
            font-size: 12px;
            color: #64748b;
        }

        .field {
            margin-bottom: 16px;
        }

        .field-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 6px;
        }

        .field label {
            font-size: 12px;
            font-weight: 600;
            color: #1e293b;
        }

        .btn-toggle {
            background: none;
            border: none;
            padding: 0;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            font-weight: 700;
            color: #1d4ed8;
            cursor: pointer;
        }

        .input-field {
            width: 100%;
            padding: 10px 14px;
            font-size: 13px;
            color: #0f172a;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            border-radius: 10px;
            outline: none;
        }

        .input-field:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .error-text {
            margin: 6px 0 0;
            font-size: 12px;
            font-weight: 600;
            color: #dc2626;
        }

        .status-alert {
            margin-bottom: 16px;
            padding: 10px 14px;
            border-radius: 10px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e40af;
            font-size: 12px;
            font-weight: 600;
        }

        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
            font-size: 12px;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #334155;
            cursor: pointer;
        }

        .btn-demo {
            background: none;
            border: none;
            padding: 0;
            font-size: 12px;
            font-weight: 600;
            color: #1d4ed8;
            text-decoration: underline;
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            padding: 11px 16px;
            border: none;
            border-radius: 10px;
            background: #2563eb;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #1d4ed8;
        }

        .btn-submit:disabled {
            opacity: 0.65;
            cursor: not-allowed;
        }

        .right-meta {
            margin-top: 20px;
            padding: 11px 14px;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            color: #64748b;
        }

        .right-meta strong {
            color: #334155;
        }

        @media (max-width: 960px) {
            .auth-wrap {
                grid-template-columns: 1fr;
            }
            .auth-left, .auth-right {
                padding: 24px 20px;
            }
            .hero-heading {
                font-size: 28px;
            }
            .mini-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrap">
        <section class="auth-left">
            <div class="left-top">
                <a href="{{ url('/') }}" class="brand-link">
                    <span class="brand-box">MT</span>
                    <span>
                        <span class="brand-title">HotspotOS Management</span>
                        <span class="brand-sub">Kelompok 3 • TKJ &amp; RPL</span>
                    </span>
                </a>

                <span class="badge-ready">
                    <span class="badge-dot"></span>
                    <span>API SOCKET READY</span>
                </span>
            </div>

            <div class="left-center">
                <div class="hw-pill">
                    MikroTik hAP lite (RB941-2nD-TC) • Laravel + RouterOS API
                </div>

                <h1 class="hero-heading">
                    Kendali Hotspot &amp; Durasi Akses dari Satu Console.
                </h1>

                <p class="hero-copy">
                    Kelola akun pengguna hotspot, pantau perangkat yang sedang aktif terhubung, putuskan sesi bermasalah, dan atur batas waktu <code>limit-uptime</code> dengan alur yang cepat dan terstruktur.
                </p>

                <div class="mini-cards">
                    <div class="mini-card">
                        <div class="mini-tag">01 / MONITOR</div>
                        <div class="mini-title">Active Sessions</div>
                        <div class="mini-desc">Pantau IP, MAC &amp; uptime</div>
                    </div>

                    <div class="mini-card">
                        <div class="mini-tag">02 / USERS</div>
                        <div class="mini-title">CRUD &amp; Limit Uptime</div>
                        <div class="mini-desc">Atur kuota durasi user</div>
                    </div>

                    <div class="mini-card">
                        <div class="mini-tag">03 / PORTAL</div>
                        <div class="mini-title">Captive Portal</div>
                        <div class="mini-desc">Halaman login &amp; status</div>
                    </div>
                </div>
            </div>

            <div class="left-footer">
                <span>LOCAL ENV: smart_hotspot_k3</span>
                <span>AUTH: SESSION GUARD</span>
            </div>
        </section>

        <section class="auth-right">
            <div>
                <a href="{{ url('/') }}" class="back-link">
                    <span>&larr;</span>
                    <span>Landing Page</span>
                </a>
            </div>

            <div
                x-data="{
                    showPassword: false,
                    submitting: false,
                    fillDemo() {
                        this.$refs.emailInput.value = 'admin@k3.local';
                        this.$refs.passwordInput.value = 'password123';
                    }
                }"
                class="form-box"
            >
                <div class="form-kicker">ADMINISTRATOR SIGN IN</div>
                <h2 class="form-title">Masuk ke Panel Kontrol</h2>
                <p class="form-sub">Gunakan kredensial admin lokal untuk mengakses dashboard hotspot.</p>

                @if (session('status'))
                    <div class="status-alert">{{ session('status') }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}" @submit="submitting = true">
                    @csrf

                    <div class="field">
                        <div class="field-head">
                            <label for="email">Email Administrator</label>
                        </div>
                        <input
                            x-ref="emailInput"
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="admin@k3.local"
                            class="input-field"
                        >
                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="field">
                        <div class="field-head">
                            <label for="password">Password</label>
                            <button type="button" class="btn-toggle" @click="showPassword = !showPassword">
                                <span x-text="showPassword ? 'TUTUP' : 'LIHAT'"></span>
                            </button>
                        </div>
                        <input
                            x-ref="passwordInput"
                            id="password"
                            :type="showPassword ? 'text' : 'password'"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="input-field"
                        >
                        @error('password')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="options-row">
                        <label class="remember-label">
                            <input type="checkbox" name="remember">
                            <span>Ingat perangkat ini</span>
                        </label>

                        <button type="button" class="btn-demo" @click="fillDemo()">
                            Isi akun lokal
                        </button>
                    </div>

                    <button type="submit" class="btn-submit" :disabled="submitting">
                        <span x-show="!submitting">Masuk ke Dashboard</span>
                        <span x-show="submitting" x-cloak>Memproses...</span>
                    </button>
                </form>

                <div class="right-meta">
                    <span>MODE: LOCAL LAB</span>
                    <strong>Smart Hotspot K3</strong>
                </div>
            </div>

            <div></div>
        </section>
    </div>
</body>
</html>
