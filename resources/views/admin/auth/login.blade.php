<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin ABP — {{ $siteSettings['company_name'] ?? 'PT Artha Buana Primacoal' }}</title>
    <link rel="icon" type="image/png" href="{{ asset(($siteSettings['company_logo'] ?? null) ?: 'images/logo-arthabuana.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        @keyframes abLoginFloat {
            0%, 100% { transform: scale(1.03); }
            50% { transform: scale(1.07); }
        }
        @keyframes abCardEnter {
            from { opacity: 0; transform: translateY(18px) scale(0.985); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .ab-login-bg {
            animation: abLoginFloat 24s ease-in-out infinite;
        }
        .ab-login-card {
            animation: abCardEnter 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
    </style>
</head>
@php
    $companyName = $siteSettings['company_name'] ?? 'PT Artha Buana Primacoal';
    $companyShort = $siteSettings['company_short_name'] ?? 'ARTHA BUANA';
    $companyLogo = ($siteSettings['company_logo'] ?? null) ?: 'images/logo-arthabuana.png';
@endphp
<body class="min-h-screen relative flex items-center justify-center p-4 sm:p-6 bg-[#071120] overflow-x-hidden antialiased">
    <!-- Aerial Background Photo & Atmospheric Gradient Overlay -->
    <div class="fixed inset-0 z-0 overflow-hidden">
        <img src="{{ asset('images/login-bg.jpg') }}"
             alt="Kawasan Operasional {{ $companyName }}"
             class="ab-login-bg w-full h-full object-cover object-center select-none">
        <div class="absolute inset-0 bg-gradient-to-br from-[#071120]/85 via-[#0B192C]/72 to-[#063225]/82 backdrop-blur-[2px]"></div>
        <div class="pointer-events-none absolute -top-28 -left-24 w-96 h-96 rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-28 -right-20 w-96 h-96 rounded-full bg-sky-500/15 blur-3xl"></div>
    </div>

    <!-- Main Split Glass Container -->
    <div class="ab-login-card relative z-10 w-full max-w-4xl rounded-3xl overflow-hidden shadow-[0_28px_70px_-15px_rgba(0,0,0,0.65)] border border-white/15 grid grid-cols-1 lg:grid-cols-12">

        <!-- Left Branding Panel (Desktop) -->
        <div class="hidden lg:flex lg:col-span-5 bg-[#0B1526]/85 backdrop-blur-xl text-white p-9 flex-col justify-between relative overflow-hidden border-r border-white/10">
            <div class="pointer-events-none absolute -bottom-20 -right-16 w-60 h-60 rounded-full bg-emerald-500/15 blur-2xl"></div>

            <div class="relative space-y-6">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-[11px] font-extrabold uppercase tracking-widest text-emerald-300">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    ABP Portal
                </span>

                <div class="flex items-center gap-3.5">
                    <div class="p-2 rounded-2xl bg-white shadow-md shrink-0">
                        <img src="{{ asset($companyLogo) }}" alt="Logo {{ $companyShort }}" class="h-11 w-auto max-w-[110px] object-contain">
                    </div>
                    <div class="leading-tight">
                        <span class="block text-sm font-extrabold tracking-tight text-white">{{ $companyShort }}</span>
                        <span class="block text-[11px] font-bold text-emerald-400 uppercase tracking-wider mt-0.5">Primacoal</span>
                    </div>
                </div>

                <div class="pt-2 space-y-3">
                    <h2 class="text-2xl font-extrabold tracking-tight leading-snug text-white">
                        Admin Portal <span class="text-emerald-400">ABP</span>
                    </h2>
                    <p class="text-xs sm:text-[13px] text-slate-300/90 leading-relaxed">
                        Pusat kendali terintegrasi untuk mengelola profil perusahaan, layanan konstruksi EPC, portofolio proyek, program K3L, artikel, serta kotak masuk penawaran klien.
                    </p>
                </div>
            </div>

            <div class="relative pt-8 border-t border-white/10 space-y-2.5 text-xs text-slate-300">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-white/10 border border-white/10 flex items-center justify-center text-emerald-400 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                    </span>
                    <span>Kuala Kencana, Kab. Mimika — Papua Tengah</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-lg bg-white/10 border border-white/10 flex items-center justify-center text-emerald-400 shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </span>
                    <span>SBU LPJK & Standar Mutu K3L Terverifikasi</span>
                </div>
            </div>
        </div>

        <!-- Right Login Form Panel -->
        <div class="lg:col-span-7 bg-white/95 backdrop-blur-xl p-7 sm:p-10 flex flex-col justify-center">
            <!-- Mobile Header Logo -->
            <div class="lg:hidden text-center mb-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[10px] font-extrabold uppercase tracking-widest text-emerald-700 mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    ABP Portal
                </div>
                <img src="{{ asset($companyLogo) }}" alt="Logo {{ $companyShort }}" class="h-12 w-auto mx-auto object-contain">
            </div>

            <div class="mb-6 text-center lg:text-left">
                <span class="hidden lg:inline-block text-[11px] font-extrabold uppercase tracking-widest text-emerald-600">
                    Autentikasi Administrator
                </span>
                <h1 class="mt-1 text-2xl sm:text-[26px] font-extrabold tracking-tight text-slate-900">
                    Admin Panel ABP
                </h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-500">
                    {{ $companyName }} — Masuk untuk mengelola konten website.
                </p>
            </div>

            <p class="mb-5 text-xs text-slate-500">
                Demi keamanan, login dibatasi selama 1 jam setelah 3 kali gagal.
            </p>

            @if(session('error'))
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0 text-rose-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('status'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.attempt') }}" method="POST" class="space-y-4.5">
                @csrf
                <div>
                    <label for="username" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Username</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </span>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                               placeholder="Masukkan username"
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                    </div>
                    @error('username')
                        <p class="mt-1.5 text-xs font-semibold text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400">
                            <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                            </svg>
                        </span>
                        <input type="password" id="password" name="password" required
                               placeholder="Masukkan kata sandi"
                               class="w-full pl-11 pr-11 py-3 rounded-xl border border-slate-200 bg-slate-50/70 text-sm text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                        <button type="button" id="togglePasswordBtn" aria-label="Tampilkan atau sembunyikan kata sandi"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-700 transition-colors cursor-pointer">
                            <svg id="eyeIconShow" class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <svg id="eyeIconHide" class="w-4.5 h-4.5 hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span>Ingat sesi login saya</span>
                    </label>
                    <span class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                        </svg>
                        Akses Aman
                    </span>
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-5 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-700 hover:to-emerald-600 text-white font-bold text-sm shadow-lg shadow-emerald-600/25 hover:shadow-emerald-600/35 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer">
                    <span>Masuk ke Panel ABP</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </form>

            <div class="mt-7 pt-5 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-semibold text-slate-600 hover:text-emerald-700 transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                    </svg>
                    <span>Kembali ke Halaman Depan</span>
                </a>
                <span class="text-[11px] text-slate-400 font-medium">© {{ date('Y') }} {{ $companyShort }}</span>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passInput = document.getElementById('password');
            const eyeShow = document.getElementById('eyeIconShow');
            const eyeHide = document.getElementById('eyeIconHide');

            if (toggleBtn && passInput && eyeShow && eyeHide) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passInput.getAttribute('type') === 'password';
                    passInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeShow.classList.toggle('hidden', isPassword);
                    eyeHide.classList.toggle('hidden', !isPassword);
                });
            }
        });
    </script>
</body>
</html>
