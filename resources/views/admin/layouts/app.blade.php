<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin ABP') — {{ $siteSettings['company_short_name'] ?? 'ARTHA BUANA' }}</title>
    <link rel="icon" type="image/png" href="{{ asset(($siteSettings['company_logo'] ?? null) ?: 'images/logo-arthabuana.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F1F5F9] text-slate-800 antialiased" x-data="{ sidebarOpen: false }">
@php
    $companyShort = $siteSettings['company_short_name'] ?? 'ARTHA BUANA';
    $companyLogo = $siteSettings['company_logo'] ?? null;
    $isSuperAdmin = auth()->user()?->isSuperAdmin() ?? false;
    $navLink = fn (string $pattern) => request()->routeIs($pattern)
        ? 'bg-emerald-500 text-[#0B1526] font-extrabold shadow-sm'
        : 'text-slate-300 hover:bg-white/10 hover:text-white';
@endphp

<div class="min-h-screen flex">
    <!-- Mobile backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-30 lg:hidden"></div>

    <!-- Sidebar -->
    <aside :class="{ '-translate-x-full': !sidebarOpen }"
           class="-translate-x-full lg:translate-x-0 fixed lg:sticky lg:top-0 lg:h-screen inset-y-0 left-0 z-40 w-72 bg-[#0B1526] text-slate-300 flex flex-col border-r border-slate-800 transition-transform duration-200 shrink-0">
        <!-- Brand -->
        <div class="h-18 px-5 flex items-center justify-between border-b border-slate-800 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                @if($companyLogo)
                    <img src="{{ asset($companyLogo) }}" alt="{{ $companyShort }}" class="h-9 w-auto max-w-[110px] object-contain rounded-lg bg-white p-1 shrink-0">
                @else
                    <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-green-500 text-[#0B1526] font-extrabold flex items-center justify-center text-sm shrink-0 shadow">AB</span>
                @endif
                <div class="leading-tight min-w-0">
                    <span class="block text-sm font-extrabold text-white truncate">{{ $companyShort }}</span>
                    <span class="block text-[10px] font-bold text-emerald-400 uppercase tracking-widest">ABP Control Panel</span>
                </div>
            </a>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-3.5 py-4 space-y-1 text-[13px] font-semibold">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-colors {{ $navLink('admin.dashboard') }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                <span>Dashboard</span>
            </a>

            <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500">Konten Operasional</div>
            <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.services.*') }}">
                <x-icon name="cog-6-tooth" class="w-4 h-4 shrink-0" />
                <span>Layanan Spesialis</span>
            </a>
            <a href="{{ route('admin.projects.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.projects.*') }}">
                <x-icon name="building-office-2" class="w-4 h-4 shrink-0" />
                <span>Proyek & Galeri</span>
            </a>
            <a href="{{ route('admin.equipments.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.equipments.*') }}">
                <x-icon name="wrench-screwdriver" class="w-4 h-4 shrink-0" />
                <span>Alat Berat & Workshop</span>
            </a>
            <a href="{{ route('admin.articles.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.articles.*') }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" /></svg>
                <span>Artikel & Insights</span>
            </a>

            @if($isSuperAdmin)
                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.categories.*') }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6Z" /></svg>
                    <span>Kategori Proyek & Artikel</span>
                </a>

                <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500">Profil, K3L & Kepercayaan</div>
                <a href="{{ route('admin.profile-tabs.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.profile-tabs.*') }}">
                    <x-icon name="cube" class="w-4 h-4 shrink-0" />
                    <span>Sejarah, Visi & Struktur</span>
                </a>
                <a href="{{ route('admin.legalities.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.legalities.*') }}">
                    <svg width="16" height="16" class="shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6Zm0 0v6h6M8 14l3 3 5-5"/>
                    </svg>
                    <span>Legalitas Perusahaan</span>
                </a>
                <a href="{{ route('admin.hse-activities.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.hse-activities.*') }}">
                    <x-icon name="shield-check" class="w-4 h-4 shrink-0" />
                    <span>Komitmen K3L</span>
                </a>
                <a href="{{ route('admin.certifications.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.certifications.*') }}">
                    <x-icon name="academic-cap" class="w-4 h-4 shrink-0" />
                    <span>Sertifikasi & SBU</span>
                </a>
                <a href="{{ route('admin.team-members.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.team-members.*') }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                    <span>Struktur Organisasi</span>
                </a>
                <a href="{{ route('admin.partners.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.partners.*') }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15" /></svg>
                    <span>Mitra & Klien</span>
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.testimonials.*') }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 0 1 .865-.501 48.172 48.172 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0 0 12 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018Z" /></svg>
                    <span>Testimoni Rekanan</span>
                </a>
                <a href="{{ route('admin.faqs.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.faqs.*') }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" /></svg>
                    <span>FAQ</span>
                </a>
            @endif

            <div class="pt-4 pb-1 px-3 text-[10px] font-bold uppercase tracking-widest text-slate-500">Interaksi & Sistem</div>
            <a href="{{ route('admin.inquiries.index') }}" class="flex items-center justify-between px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.inquiries.*') }}">
                <span class="flex items-center gap-3">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                    <span>Kotak Masuk Penawaran</span>
                </span>
                @if(($unreadInquiriesCount ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full bg-emerald-400 text-[#0B1526] text-[10px] font-extrabold">
                        {{ $unreadInquiriesCount }}
                    </span>
                @endif
            </a>

            @if($isSuperAdmin)
                <a href="{{ route('admin.subscribers.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.subscribers.*') }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" /></svg>
                    <span>Newsletter Subscribers</span>
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.settings.*') }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12a7.5 7.5 0 0 0 15 0m-15 0a7.5 7.5 0 1 1 15 0m-15 0H3m16.5 0H21m-1.5 0H12m-8.457 3.077 1.41-.513m14.095-5.13 1.41-.513M5.106 17.785l1.15-.964m11.49-9.642 1.149-.964M7.501 19.795l.75-1.3m7.5-12.99.75-1.3m-6.063 16.658.26-1.477m2.605-14.772.26-1.477m0 17.726-.26-1.477M10.698 4.614l-.26-1.477M16.5 19.794l-.75-1.299M7.5 4.205 12 12m6.894 5.785-1.149-.964M6.256 7.178l-1.15-.964m15.352 8.864-1.41-.513M4.954 9.435l-1.41-.514M12.002 12l-3.75 6.495" /></svg>
                    <span>Logo & Website Settings</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.users.*') }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                    <span>Kelola Pengguna & Role</span>
                </a>
            @endif

            <a href="{{ route($isSuperAdmin ? 'admin.careers.index' : 'admin.careers.create') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.careers.*') }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                <span>{{ $isSuperAdmin ? 'Karir & Pelamar' : 'Karir' }}</span>
            </a>

            <a href="{{ route('admin.account.edit') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl transition-colors {{ $navLink('admin.account.*') }}">
                <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975m11.963 0a9 9 0 1 0-11.963 0m11.963 0A8.966 8.966 0 0 1 12 21a8.966 8.966 0 0 1-5.982-2.275M15 9.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /></svg>
                <span>Akun & Kata Sandi</span>
            </a>
        </nav>

        <div class="p-4 border-t border-slate-800 space-y-2 shrink-0">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full px-3 py-2.5 rounded-xl bg-white/10 hover:bg-emerald-500 hover:text-[#0B1526] text-xs font-bold text-white transition-colors">
                Lihat Website Publik ↗
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-3 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-600 text-rose-200 hover:text-white text-xs font-bold transition-colors cursor-pointer">
                    Keluar (Logout)
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 h-18 bg-white/95 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
                <div class="min-w-0">
                    <span class="block text-[10px] font-bold uppercase tracking-widest text-emerald-600">Panel Pengelola Konten</span>
                    <h1 class="text-base sm:text-lg font-extrabold text-[#0B1526] truncate">@yield('header', 'Dashboard')</h1>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @if($isSuperAdmin)
                    <a href="{{ route('admin.settings.index') }}" class="hidden md:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 text-xs font-bold transition-colors">
                        <span>Logo & Tema</span>
                    </a>
                @endif
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#0B1526] hover:bg-emerald-600 text-white text-xs font-bold transition-colors">
                    <span>Buka Website ↗</span>
                </a>
                <a href="{{ route('admin.account.edit') }}" class="flex items-center gap-2.5 pl-2 border-l border-slate-200">
                    <div class="text-right hidden md:block">
                        <div class="text-xs font-extrabold text-[#0B1526]">{{ auth()->user()->name }}</div>
                        <div class="text-[11px] font-bold {{ $isSuperAdmin ? 'text-emerald-600' : 'text-sky-600' }}">{{ auth()->user()->roleLabel() }}</div>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-[#0B1526] text-emerald-400 font-extrabold text-xs flex items-center justify-center">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                </a>
            </div>
        </header>

        <!-- Floating Toast Notifications -->
        @if(session('success') || session('error'))
            <div class="fixed top-5 right-5 z-[90] w-[calc(100vw-2.5rem)] max-w-md space-y-3 pointer-events-none">
                @if(session('success'))
                    <div x-data="{
                            show: false,
                            paused: false,
                            progress: 100,
                            timer: null,
                            init() {
                                requestAnimationFrame(() => { this.show = true; });
                                this.startTimer();
                            },
                            startTimer() {
                                const step = 50;
                                const duration = 5000;
                                this.timer = setInterval(() => {
                                    if (this.paused) return;
                                    this.progress -= (step / duration) * 100;
                                    if (this.progress <= 0) this.close();
                                }, step);
                            },
                            close() {
                                this.show = false;
                                if (this.timer) clearInterval(this.timer);
                            }
                         }"
                         @mouseenter="paused = true"
                         @mouseleave="paused = false"
                         x-show="show"
                         x-cloak
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-8 scale-95"
                         x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-x-8 scale-95"
                         class="pointer-events-auto relative overflow-hidden rounded-2xl bg-[#0B1526] text-white border border-emerald-500/40 shadow-2xl shadow-slate-950/30">
                        <div class="p-4 pr-10 flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-400/30 text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-400">Berhasil Diproses</span>
                                <p class="mt-0.5 text-sm font-semibold text-white leading-snug">{{ session('success') }}</p>
                                <div class="mt-2.5 flex items-center gap-3">
                                    <a href="{{ route('home') }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-300 hover:text-emerald-200 transition">
                                        <span>Lihat Website</span>
                                        <span aria-hidden="true">↗</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <button type="button" @click="close()" aria-label="Tutup notifikasi" class="absolute top-3 right-3 w-7 h-7 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                        <div class="h-1 w-full bg-white/10">
                            <div class="h-full bg-gradient-to-r from-emerald-400 to-green-500 transition-[width] duration-75 ease-linear" :style="'width: ' + Math.max(0, progress) + '%'"></div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div x-data="{
                            show: false,
                            paused: false,
                            progress: 100,
                            timer: null,
                            init() {
                                requestAnimationFrame(() => { this.show = true; });
                                this.startTimer();
                            },
                            startTimer() {
                                const step = 50;
                                const duration = 6000;
                                this.timer = setInterval(() => {
                                    if (this.paused) return;
                                    this.progress -= (step / duration) * 100;
                                    if (this.progress <= 0) this.close();
                                }, step);
                            },
                            close() {
                                this.show = false;
                                if (this.timer) clearInterval(this.timer);
                            }
                         }"
                         @mouseenter="paused = true"
                         @mouseleave="paused = false"
                         x-show="show"
                         x-cloak
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-x-8 scale-95"
                         x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                         x-transition:leave-end="opacity-0 translate-x-8 scale-95"
                         class="pointer-events-auto relative overflow-hidden rounded-2xl bg-[#0B1526] text-white border border-rose-500/40 shadow-2xl shadow-slate-950/30">
                        <div class="p-4 pr-10 flex items-start gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-rose-500/15 border border-rose-400/30 text-rose-400 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
                            </div>
                            <div class="min-w-0 flex-1">
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-rose-400">Terjadi Kendala</span>
                                <p class="mt-0.5 text-sm font-semibold text-white leading-snug">{{ session('error') }}</p>
                            </div>
                        </div>
                        <button type="button" @click="close()" aria-label="Tutup notifikasi" class="absolute top-3 right-3 w-7 h-7 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 flex items-center justify-center transition">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                        <div class="h-1 w-full bg-white/10">
                            <div class="h-full bg-gradient-to-r from-rose-500 to-amber-500 transition-[width] duration-75 ease-linear" :style="'width: ' + Math.max(0, progress) + '%'"></div>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <main class="flex-1 p-4 sm:p-8 max-w-7xl w-full mx-auto space-y-6">
            @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm space-y-1">
                    <div class="font-bold">Terjadi kesalahan validasi:</div>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(request()->routeIs('admin.*.index', 'admin.projects.edit') && !request()->routeIs('admin.users.*', 'admin.inquiries.*', 'admin.subscribers.*'))
                @include('admin.partials.translate-content', ['module' => explode('.', request()->route()->getName())[1]])
            @endif
            @yield('content')
        </main>
    </div>
</div>

<!-- Global Delete Confirmation Modal -->
<div x-data="{
        open: false,
        title: 'Konfirmasi Penghapusan',
        message: 'Apakah Anda yakin ingin menghapus data ini?',
        pendingForm: null,
        submitting: false,
        showModal(detail) {
            this.pendingForm = detail.form || null;
            this.title = detail.title || 'Konfirmasi Penghapusan';
            this.message = detail.message || 'Apakah Anda yakin ingin menghapus data ini?';
            this.submitting = false;
            this.open = true;
            this.$nextTick(() => { if (this.$refs.cancelBtn) this.$refs.cancelBtn.focus(); });
        },
        closeModal() {
            if (this.submitting) return;
            this.open = false;
            this.pendingForm = null;
        },
        confirmDelete() {
            if (!this.pendingForm || this.submitting) return;
            this.submitting = true;
            this.pendingForm.dataset.confirmed = '1';
            HTMLFormElement.prototype.submit.call(this.pendingForm);
        }
     }"
     @ab-confirm-delete.window="showModal($event.detail)"
     @keydown.escape.window="if (open) closeModal()"
     x-show="open"
     x-cloak
     role="dialog"
     aria-modal="true"
     aria-labelledby="admin-delete-modal-title"
     class="fixed inset-0 z-[100] flex items-center justify-center p-4">

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="closeModal()"
         class="fixed inset-0 bg-slate-950/75 backdrop-blur-xs"></div>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-2"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100 translate-y-0"
         x-transition:leave-end="opacity-0 scale-95 translate-y-2"
         class="relative w-full max-w-md rounded-3xl bg-white border border-slate-200 shadow-2xl overflow-hidden z-10">

        <div class="bg-[#0B1526] px-6 py-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-500/20 border border-rose-400/30 text-rose-400 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                </div>
                <div>
                    <span class="block text-[10px] font-extrabold uppercase tracking-widest text-rose-400">Peringatan Permanen</span>
                    <h3 id="admin-delete-modal-title" class="text-sm font-extrabold text-white" x-text="title"></h3>
                </div>
            </div>
            <button type="button" @click="closeModal()" :disabled="submitting" aria-label="Tutup dialog" class="w-8 h-8 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
            </button>
        </div>

        <div class="p-6 space-y-4">
            <p class="text-sm sm:text-[15px] font-bold text-[#0B1526] leading-relaxed" x-text="message"></p>
            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200/80 flex items-start gap-2.5">
                <svg class="w-4 h-4 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                <p class="text-xs text-rose-700 leading-relaxed">Data yang sudah dihapus tidak dapat dikembalikan. Pastikan Anda benar-benar ingin melanjutkan tindakan ini.</p>
            </div>
        </div>

        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-end gap-2.5">
            <button type="button" x-ref="cancelBtn" @click="closeModal()" :disabled="submitting" class="px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 text-xs font-bold transition disabled:opacity-50">
                Batal
            </button>
            <button type="button" @click="confirmDelete()" :disabled="submitting" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold shadow-lg shadow-rose-600/25 inline-flex items-center gap-2 transition disabled:opacity-70">
                <svg x-show="submitting" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
                <span x-text="submitting ? 'Menghapus...' : 'Ya, Hapus Data'"></span>
            </button>
        </div>
    </div>
</div>

<script>
document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!form || !form.matches('form[data-confirm]')) return;
    if (form.dataset.confirmed === '1') return;
    e.preventDefault();
    window.dispatchEvent(new CustomEvent('ab-confirm-delete', {
        detail: {
            form: form,
            title: form.dataset.confirmTitle || 'Konfirmasi Penghapusan',
            message: form.dataset.confirm || 'Apakah Anda yakin ingin menghapus data ini?',
        }
    }));
}, true);
</script>
</body>
</html>
