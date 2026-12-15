<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses Terbatas (403) — Admin Portal ABP</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-arthabuana.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#0B1526] text-white flex items-center justify-center p-4">
    <div class="max-w-md w-full rounded-3xl bg-white text-slate-800 p-8 shadow-2xl border border-slate-200 text-center space-y-5">
        <div class="w-16 h-16 rounded-2xl bg-rose-50 border border-rose-200 text-rose-600 flex items-center justify-center mx-auto">
            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
        </div>

        <div>
            <span class="inline-block px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-[11px] font-extrabold uppercase tracking-widest">HTTP 403 • Akses Terbatas</span>
            <h1 class="mt-3 text-2xl font-extrabold text-[#0B1526]">Menu Khusus Super Admin</h1>
            <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                Akun Anda login sebagai <strong>Admin</strong> dengan akses khusus untuk menu Layanan, Alat Berat, Kotak Masuk Penawaran, Artikel, dan Aktivitas Proyek.
            </p>
        </div>

        <div class="pt-2 flex flex-col gap-2.5">
            <a href="{{ route('admin.dashboard') }}" class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-extrabold transition-colors">
                ← Kembali ke Dashboard Admin
            </a>
            <a href="{{ route('home') }}" class="w-full py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition-colors">
                Buka Halaman Publik
            </a>
        </div>
    </div>
</body>
</html>
