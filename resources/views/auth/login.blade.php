<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Login | Sistem Penjualan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="shortcut icon" href="{{ asset('backend/assets/images/logo.png') }}">

    <link href="{{ asset('backend/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/css/icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/css/app.min.css') }}" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top left, #dbeafe, transparent 40%),
                radial-gradient(circle at bottom right, #e0e7ff, transparent 40%),
                #f8fafc;
            height: 100vh;
            overflow: hidden;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(18px);
            border-radius: 26px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.4);
            padding: 32px;
        }

        .brand-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #2563eb, #4f46e5);
            color: white;
            font-size: 24px;
            margin: auto;
        }

        .form-control {
            border-radius: 14px;
            padding: 12px 14px;
            border: 1px solid #e5e7eb;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.15);
            border-color: #2563eb;
        }

        .btn-login {
            border-radius: 14px;
            padding: 12px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            border: none;
            font-weight: 600;
            transition: .2s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.25);
        }

        .right-panel {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            position: relative;
        }

        .blur {
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            filter: blur(40px);
        }
    </style>
</head>

<body>

    <div class="container-fluid">
        <div class="row vh-100">

            {{-- LEFT LOGIN --}}
            <div class="col-12 col-lg-4 d-flex align-items-center justify-content-center">

                <div class="login-card w-100" style="max-width: 380px;">

                    {{-- BRAND --}}
                    <div class="text-center mb-4">
                        <div class="brand-icon mb-2">
                            <i class="ri-store-2-line"></i>
                        </div>

                        <h4 class="fw-bold mb-0">Sistem Penjualan</h4>
                        <small class="text-muted">Laravel CRUD + RDBMS</small>
                    </div>

                    {{-- ERROR --}}
                    @if (session('error'))
                        <div class="alert alert-danger rounded-4 py-2 small border-0">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- FORM --}}
                    <form method="POST" action="{{ route('login.process') }}">
                        @csrf

                        {{-- USERNAME --}}
                        <div class="mb-3">
                            <label class="form-label small text-muted">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Enter username"
                                required autofocus>
                        </div>

                        {{-- PASSWORD --}}
                        <div class="mb-3">
                            <label class="form-label small text-muted">Password</label>

                            <div class="input-group">
                                <input type="password" name="password" id="password" class="form-control"
                                    placeholder="Enter password" required>

                                <button type="button" class="btn btn-light border-0" id="togglePassword">
                                    <i class="ri-eye-line" id="togglePasswordIcon"></i>
                                </button>
                            </div>
                        </div>

                        {{-- BUTTON --}}
                        <button class="btn btn-login w-100 text-white">
                            Sign In
                        </button>

                    </form>

                    <p class="text-center text-muted small mt-3 mb-0">
                        © {{ date('Y') }} Sistem Penjualan
                    </p>

                </div>

            </div>

            {{-- RIGHT PANEL --}}
            <div
                class="col-lg-8 d-none d-lg-flex right-panel align-items-center justify-content-center position-relative">

                {{-- BACKGROUND GLOW --}}
                <div class="position-absolute w-100 h-100" style="overflow:hidden;">
                    <div
                        style="position:absolute; width:420px; height:420px; background:#3b82f6; opacity:.18; border-radius:50%; top:-180px; right:-120px; filter: blur(80px);">
                    </div>
                    <div
                        style="position:absolute; width:420px; height:420px; background:#8b5cf6; opacity:.18; border-radius:50%; bottom:-180px; left:-120px; filter: blur(80px);">
                    </div>
                </div>

                <div class="container text-white px-5 position-relative">

                    {{-- HERO --}}
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="badge bg-success rounded-pill px-3 py-2">LIVE SYSTEM</span>
                            <small class="text-white-50">v2.0 Modern Dashboard</small>
                        </div>

                        <h1 class="fw-bold mb-3" style="font-size: 44px; line-height: 1.15;">
                            Modern Sales <br> Management System
                        </h1>

                        <p class="text-white-50 fs-6" style="max-width: 560px;">
                            Platform berbasis Laravel untuk mengelola produk, customer, transaksi,
                            dan laporan secara real-time dengan arsitektur database yang terstruktur dan scalable.
                        </p>
                    </div>

                    {{-- KPI CARDS (HOVER PREMIUM) --}}
                    <div class="row g-3 mb-4">

                        <div class="col-md-4">
                            <div class="kpi-card p-3 rounded-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <i class="ri-shopping-cart-2-line fs-4"></i>
                                    <span class="text-white-50 small">+12%</span>
                                </div>
                                <h3 class="fw-bold mb-0">1.2K+</h3>
                                <small class="text-white-50">Total Transaksi</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="kpi-card p-3 rounded-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <i class="ri-user-line fs-4"></i>
                                    <span class="text-white-50 small">+5%</span>
                                </div>
                                <h3 class="fw-bold mb-0">540+</h3>
                                <small class="text-white-50">Customer Aktif</small>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="kpi-card p-3 rounded-4 h-100">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <i class="ri-box-3-line fs-4"></i>
                                    <span class="text-white-50 small">+8%</span>
                                </div>
                                <h3 class="fw-bold mb-0">320+</h3>
                                <small class="text-white-50">Produk Tersedia</small>
                            </div>
                        </div>

                    </div>

                    {{-- SYSTEM STATUS --}}
                    <div class="status-card p-4 rounded-4 mb-4 position-relative overflow-hidden">

                        <div class="status-glow"></div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="pulse-dot"></span>
                                <strong>System Status</strong>
                            </div>

                            <i class="ri-shield-check-line text-success fs-5"></i>
                        </div>

                        <p class="text-white-50 mb-0 small">
                            Semua layanan aktif, database stabil, API berjalan normal, dan modul CRUD siap digunakan.
                        </p>

                    </div>

                    {{-- FEATURE GRID MODERN --}}
                    <div class="row g-3">

                        @php
                            $features = [
                                ['icon' => 'ri-database-2-line', 'title' => 'Master Data'],
                                ['icon' => 'ri-exchange-dollar-line', 'title' => 'Transaction Engine'],
                                ['icon' => 'ri-file-chart-line', 'title' => 'Smart Reporting'],
                                ['icon' => 'ri-lock-line', 'title' => 'Secure Auth System'],
                            ];
                        @endphp

                        @foreach ($features as $f)
                            <div class="col-md-6">
                                <div class="feature-card p-3 rounded-4">
                                    <i class="{{ $f['icon'] }} fs-5"></i>
                                    <span class="ms-2">{{ $f['title'] }}</span>
                                </div>
                            </div>
                        @endforeach

                    </div>

                </div>
            </div>

            {{-- STYLE TAMBAHAN --}}
            <style>
                .kpi-card {
                    background: rgba(255, 255, 255, 0.08);
                    backdrop-filter: blur(14px);
                    border: 1px solid rgba(255, 255, 255, 0.12);
                    transition: .25s ease;
                    cursor: pointer;
                }

                .kpi-card:hover {
                    transform: translateY(-6px);
                    background: rgba(255, 255, 255, 0.12);
                    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
                }

                .status-card {
                    background: rgba(255, 255, 255, 0.08);
                    backdrop-filter: blur(16px);
                    border: 1px solid rgba(255, 255, 255, 0.12);
                }

                .status-glow {
                    position: absolute;
                    width: 120px;
                    height: 120px;
                    background: #22c55e;
                    opacity: .15;
                    border-radius: 50%;
                    top: -30px;
                    right: -30px;
                    filter: blur(30px);
                }

                .pulse-dot {
                    width: 10px;
                    height: 10px;
                    background: #22c55e;
                    border-radius: 50%;
                    display: inline-block;
                    animation: pulse 1.5s infinite;
                }

                @keyframes pulse {
                    0% {
                        transform: scale(1);
                        opacity: 1;
                    }

                    50% {
                        transform: scale(1.6);
                        opacity: .5;
                    }

                    100% {
                        transform: scale(1);
                        opacity: 1;
                    }
                }

                .feature-card {
                    background: rgba(255, 255, 255, 0.06);
                    border: 1px solid rgba(255, 255, 255, 0.10);
                    transition: .2s;
                    cursor: pointer;
                }

                .feature-card:hover {
                    background: rgba(255, 255, 255, 0.12);
                    transform: translateX(6px);
                }
            </style>

        </div>
    </div>

    </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const icon = document.getElementById('togglePasswordIcon');

        togglePassword.addEventListener('click', function() {
            const isHidden = passwordInput.type === 'password';
            passwordInput.type = isHidden ? 'text' : 'password';

            icon.classList.toggle('ri-eye-line');
            icon.classList.toggle('ri-eye-off-line');
        });
    </script>

</body>

</html>
