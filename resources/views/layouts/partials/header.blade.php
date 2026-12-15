@php
    $companyShort = $siteSettings['company_short_name'] ?? 'ARTHA BUANA';
    $companyTagline = $siteSettings['company_tagline'] ?? 'Primacoal';
    $companyLogo = $siteSettings['company_logo'] ?? null;
    $region = ab_tr($siteSettings['operational_region'] ?? 'Timika, Papua Tengah • Indonesia Timur');
    $certBadge = ab_tr($siteSettings['topbar_certification_badge'] ?? 'Sertifikasi K3 Umum & SBU Jasa Konstruksi');
    $tzLabel = $siteSettings['timezone_label'] ?? 'WIT';
    $tzIana = $siteSettings['timezone_iana'] ?? 'Asia/Jayapura';
    $currentLocale = app()->getLocale();

    $isCompanyActive = request()->routeIs('profile.*', 'hse.*');
    $isServiceActive = request()->routeIs('services.*', 'equipments.*', 'careers.*');

    $isHomeTransparent = request()->routeIs('home');

    $navClass = function (bool $active) use ($isHomeTransparent) {
        if ($isHomeTransparent) {
            return $active
                ? 'inline-flex items-center gap-1 xl:gap-1.5 px-2.5 xl:px-3.5 py-2 rounded-xl whitespace-nowrap transition-all'
                : 'inline-flex items-center gap-1 xl:gap-1.5 px-2.5 xl:px-3.5 py-2 rounded-xl whitespace-nowrap transition-all';
        }

        return $active
            ? 'inline-flex items-center gap-1 xl:gap-1.5 px-2.5 xl:px-3.5 py-2 rounded-xl bg-emerald-50 text-emerald-700 font-bold border border-emerald-200 whitespace-nowrap transition-all'
            : 'inline-flex items-center gap-1 xl:gap-1.5 px-2.5 xl:px-3.5 py-2 rounded-xl text-slate-700 hover:text-emerald-700 hover:bg-emerald-50/70 whitespace-nowrap transition-all';
    };

    $dropdownItemClass = fn (string $pattern) => request()->routeIs($pattern)
        ? 'flex items-start gap-3 p-3 rounded-xl bg-emerald-50 text-emerald-800 border border-emerald-200 transition-colors'
        : 'flex items-start gap-3 p-3 rounded-xl text-slate-700 hover:bg-slate-50 hover:text-[#0B1526] transition-colors';

    $mobileNavClass = fn (string $pattern) => request()->routeIs($pattern)
        ? 'block px-3.5 py-2.5 rounded-xl bg-emerald-50 text-emerald-700 font-bold border border-emerald-200'
        : 'block px-3.5 py-2.5 rounded-xl text-slate-700 hover:bg-emerald-50 hover:text-emerald-700';
@endphp

<!-- Header Wrapper: Fixed Transparent Full Overlay at Top on Home, Standard Flow + Sticky on Inner Pages -->
<div x-data="{ mobileOpen: false, scrolled: false, isHome: @js($isHomeTransparent) }"
     x-init="scrolled = window.scrollY > 24; window.addEventListener('scroll', () => { scrolled = window.scrollY > 24 }, { passive: true })"
     :class="(isHome && !scrolled && !mobileOpen) ? 'bg-gradient-to-b from-[#0B1526]/55 via-[#0B1526]/20 to-transparent' : ''"
     class="{{ $isHomeTransparent ? 'fixed top-0 inset-x-0 z-40 transition-colors duration-300' : 'contents' }}">

<!-- 1. TOP UTILITY BAR -->
<div @if($isHomeTransparent) x-show="!scrolled && !mobileOpen" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @endif
     class="{{ $isHomeTransparent ? 'bg-transparent text-slate-100 border-b-0' : 'bg-[#0B1526] text-slate-300 border-b border-slate-800' }} text-[11px] sm:text-xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between 2xl:grid 2xl:grid-cols-[1fr_auto_1fr] gap-x-3 gap-y-2">
        <div
            x-data="{
                clockText: '',
                tz: @js($tzIana),
                tzLabel: @js($tzLabel),
                locale: @js($currentLocale),
                updateClock() {
                    const now = new Date();
                    const days = this.locale === 'en'
                        ? ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']
                        : ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                    const months = this.locale === 'en'
                        ? ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
                        : ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
                    const parts = new Intl.DateTimeFormat('en-US', {
                        timeZone: this.tz,
                        year: 'numeric',
                        month: 'numeric',
                        day: '2-digit',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    }).formatToParts(now);

                    const get = (type) => parts.find(p => p.type === type)?.value || '';
                    const localDate = new Date(now.toLocaleString('en-US', { timeZone: this.tz }));
                    const dayName = days[localDate.getDay()];
                    const monthName = months[localDate.getMonth()];
                    const dd = String(localDate.getDate()).padStart(2, '0');
                    const yyyy = localDate.getFullYear();
                    const hh = get('hour').padStart(2, '0');
                    const mm = get('minute').padStart(2, '0');
                    const ss = get('second').padStart(2, '0');

                    this.clockText = `${dayName}, ${dd} ${monthName} ${yyyy} — ${hh}:${mm}:${ss} ${this.tzLabel}`;
                }
            }"
            x-init="updateClock(); setInterval(() => updateClock(), 1000)"
            class="flex items-center gap-2 font-medium text-slate-200 xl:justify-self-start"
        >
            <span class="inline-block w-2 h-2 rounded-full bg-emerald-400 animate-pulse shrink-0"></span>
            <span class="whitespace-nowrap" x-text="clockText">{{ now()->format('d F Y — H:i:s') }} {{ $tzLabel }}</span>
        </div>

        <div class="flex items-center justify-start sm:justify-center xl:justify-self-center">
            <x-social-links variant="topbar" :settings="$siteSettings ?? []" />
        </div>

        <div class="flex flex-wrap items-center justify-start sm:justify-end 2xl:justify-self-end gap-x-3 gap-y-1 text-slate-300">
            <span class="hidden sm:inline-flex items-center gap-1.5 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                <span>{{ $region }}</span>
            </span>

            <span class="hidden xl:inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-slate-800/80 border border-slate-700 text-[11px] font-semibold text-emerald-300 whitespace-nowrap">
                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 0 1-1.043 3.296 3.745 3.745 0 0 1-3.296 1.043A3.745 3.745 0 0 1 12 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 0 1-3.296-1.043 3.745 3.745 0 0 1-1.043-3.296A3.745 3.745 0 0 1 3 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 0 1 1.043-3.296 3.746 3.746 0 0 1 3.296-1.043A3.746 3.746 0 0 1 12 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 0 1 3.296 1.043 3.746 3.746 0 0 1 1.043 3.296A3.745 3.745 0 0 1 21 12Z" />
                </svg>
                {{ $certBadge }}
            </span>
        </div>
    </div>
</div>

<!-- 2. STICKY MAIN NAVBAR (TRANSPARENT OVER VIDEO HERO AT TOP ON HOME, CRISP WHITE ON SCROLL & INNER PAGES) -->
<header
    :class="(!isHome || scrolled || mobileOpen)
        ? 'shadow-md border-b border-slate-200/90 bg-white/95 backdrop-blur-md text-slate-700'
        : 'border-b-0 bg-transparent text-white'"
    class="{{ $isHomeTransparent ? 'relative z-40 transition-all duration-300' : 'sticky top-0 z-40 transition-all duration-300' }}"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-18 xl:h-20 gap-2 xl:gap-4">
            <!-- Brand Left -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 xl:gap-3 group shrink-0">
                @if($companyLogo)
                    <img src="{{ asset($companyLogo) }}"
                         alt="{{ $companyShort }}"
                         class="h-9 sm:h-10 xl:h-11 w-auto object-contain transition-all">
                @else
                    <div class="w-9 h-9 sm:w-10 sm:h-10 xl:w-11 xl:h-11 rounded-xl bg-[#0B1526] flex items-center justify-center text-emerald-400 shadow-sm group-hover:bg-[#132036] transition-colors">
                        <svg class="w-5 h-5 xl:w-6 xl:h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />
                        </svg>
                    </div>
                @endif
                <div class="leading-none">
                    <span :class="(isHome && !scrolled && !mobileOpen) ? 'text-white' : 'text-[#0B1526]'"
                          class="block text-sm sm:text-base xl:text-[18px] font-extrabold tracking-tight whitespace-nowrap transition-colors">{{ $companyShort }}</span>
                    <span :class="(isHome && !scrolled && !mobileOpen) ? 'text-emerald-400' : 'text-emerald-600'"
                          class="block mt-0.5 text-[11px] sm:text-xs xl:text-[13px] font-bold tracking-normal whitespace-nowrap transition-colors">{{ $companyTagline }}</span>
                </div>
            </a>

            <!-- Center Horizontal Nav (5 Menus - Fluid Sizing for All Laptop Widths) -->
            <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1.5 2xl:gap-2 text-[12.5px] xl:text-sm font-semibold">
                <!-- 1. Beranda -->
                <a href="{{ route('home') }}"
                   @if($isHomeTransparent)
                   :class="scrolled
                        ? '{{ request()->routeIs('home') ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200 rounded-xl' : 'text-slate-700 hover:text-emerald-700 hover:bg-emerald-50/70 rounded-xl' }}'
                        : '{{ request()->routeIs('home') ? 'text-white font-bold border-b-2 border-emerald-400 !rounded-none' : 'text-white/90 hover:text-white hover:bg-white/10' }}'"
                   @endif
                   class="{{ $navClass(request()->routeIs('home')) }}">
                    {{ __('ui.nav.home') }}
                </a>

                <!-- 2. Perusahaan (Dropdown: Profile Perusahaan + K3L) -->
                <div class="relative"
                     x-data="{ open: false }"
                     @mouseenter="open = true"
                     @mouseleave="open = false"
                     @click.outside="open = false">
                    <button type="button"
                            @click="open = !open"
                            @if($isHomeTransparent)
                            :class="scrolled
                                ? '{{ $isCompanyActive ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200' : 'text-slate-700 hover:text-emerald-700 hover:bg-emerald-50/70' }}'
                                : '{{ $isCompanyActive ? 'text-white font-bold bg-white/15 border border-white/25' : 'text-white/90 hover:text-white hover:bg-white/10' }}'"
                            @endif
                            class="{{ $navClass($isCompanyActive) }} cursor-pointer">
                        <span>{{ __('ui.nav.company') }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div x-show="open"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute left-0 top-full pt-2 w-72 z-50">
                        <div class="rounded-2xl bg-white border border-slate-200 shadow-xl p-2 space-y-1">
                            <a href="{{ route('profile.index') }}" class="{{ $dropdownItemClass('profile.*') }}">
                                <span class="w-9 h-9 rounded-xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                                    <x-icon name="building-office-2" class="w-4 h-4" />
                                </span>
                                <div>
                                    <span class="block text-sm font-extrabold leading-tight">{{ __('ui.nav.profile') }}</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">{{ __('ui.nav.profile_sub') }}</span>
                                </div>
                            </a>
                            <a href="{{ route('hse.index') }}" class="{{ $dropdownItemClass('hse.*') }}">
                                <span class="w-9 h-9 rounded-xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                                    <x-icon name="shield-check" class="w-4 h-4" />
                                </span>
                                <div>
                                    <span class="block text-sm font-extrabold leading-tight">{{ __('ui.nav.hse') }}</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">{{ __('ui.nav.hse_sub') }}</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 3. Layanan (Dropdown: Layanan Spesialis + Alat Berat & Workshop) -->
                <div class="relative"
                     x-data="{ open: false }"
                     @mouseenter="open = true"
                     @mouseleave="open = false"
                     @click.outside="open = false">
                    <button type="button"
                            @click="open = !open"
                            @if($isHomeTransparent)
                            :class="scrolled
                                ? '{{ $isServiceActive ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200' : 'text-slate-700 hover:text-emerald-700 hover:bg-emerald-50/70' }}'
                                : '{{ $isServiceActive ? 'text-white font-bold bg-white/15 border border-white/25' : 'text-white/90 hover:text-white hover:bg-white/10' }}'"
                            @endif
                            class="{{ $navClass($isServiceActive) }} cursor-pointer">
                        <span>{{ __('ui.nav.services_menu') }}</span>
                        <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div x-show="open"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-1"
                         class="absolute left-0 top-full pt-2 w-72 z-50">
                        <div class="rounded-2xl bg-white border border-slate-200 shadow-xl p-2 space-y-1">
                            <a href="{{ route('services.index') }}" class="{{ $dropdownItemClass('services.*') }}">
                                <span class="w-9 h-9 rounded-xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                                    <x-icon name="cog-6-tooth" class="w-4 h-4" />
                                </span>
                                <div>
                                    <span class="block text-sm font-extrabold leading-tight">{{ __('ui.nav.services') }}</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">{{ __('ui.nav.services_sub') }}</span>
                                </div>
                            </a>
                            <a href="{{ route('equipments.index') }}" class="{{ $dropdownItemClass('equipments.*') }}">
                                <span class="w-9 h-9 rounded-xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                                    <x-icon name="wrench-screwdriver" class="w-4 h-4" />
                                </span>
                                <div>
                                    <span class="block text-sm font-extrabold leading-tight">{{ __('ui.nav.equipment') }}</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">{{ __('ui.nav.equipment_sub') }}</span>
                                </div>
                            </a>
                            <a href="{{ route('careers.index') }}" class="{{ $dropdownItemClass('careers.*') }}">
                                <span class="w-9 h-9 rounded-xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                                    </svg>
                                </span>
                                <div>
                                    <span class="block text-sm font-extrabold leading-tight">{{ __('ui.nav.careers') }}</span>
                                    <span class="block text-[11px] text-slate-500 mt-0.5">{{ __('ui.nav.careers_sub') }}</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 4. Aktivitas Proyek -->
                <a href="{{ route('projects.index') }}"
                   @if($isHomeTransparent)
                   :class="scrolled
                        ? '{{ request()->routeIs('projects.*') ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200' : 'text-slate-700 hover:text-emerald-700 hover:bg-emerald-50/70' }}'
                        : '{{ request()->routeIs('projects.*') ? 'text-white font-bold bg-white/15 border border-white/25' : 'text-white/90 hover:text-white hover:bg-white/10' }}'"
                   @endif
                   class="{{ $navClass(request()->routeIs('projects.*')) }}">
                    {{ __('ui.nav.projects') }}
                </a>

                <!-- 5. Artikel -->
                <a href="{{ route('articles.index') }}"
                   @if($isHomeTransparent)
                   :class="scrolled
                        ? '{{ request()->routeIs('articles.*') ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200' : 'text-slate-700 hover:text-emerald-700 hover:bg-emerald-50/70' }}'
                        : '{{ request()->routeIs('articles.*') ? 'text-white font-bold bg-white/15 border border-white/25' : 'text-white/90 hover:text-white hover:bg-white/10' }}'"
                   @endif
                   class="{{ $navClass(request()->routeIs('articles.*')) }}">
                    {{ __('ui.nav.articles') }}
                </a>
            </nav>

            <!-- Right Language Switcher, CTA & Mobile Trigger -->
            <div class="flex items-center gap-2 xl:gap-3 shrink-0">
                <!-- Prominent Enlarged Language Switcher ID / EN -->
                <div :class="(isHome && !scrolled && !mobileOpen) ? 'bg-white/15 border-white/25 backdrop-blur-md' : 'bg-slate-100 border-slate-200/90'"
                     class="inline-flex items-center gap-0.5 sm:gap-1 p-1 xl:p-1.5 rounded-xl border shadow-sm transition-colors"
                     role="group"
                     aria-label="Language Switcher">
                    <span :class="(isHome && !scrolled && !mobileOpen) ? 'text-white/80' : 'text-slate-500'"
                          class="hidden 2xl:inline-flex items-center pl-2 pr-1" aria-hidden="true">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="1.9" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 0 0 8.716-6.747M12 21a9.004 9.004 0 0 1-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 0 1 7.843 4.582M12 3a8.997 8.997 0 0 0-7.843 4.582m15.686 0A11.953 11.953 0 0 1 12 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0 1 21 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0 1 12 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 0 1 3 12c0-1.605.42-3.113 1.157-4.418" />
                        </svg>
                    </span>
                    <a href="{{ route('locale.switch', 'id') }}"
                       @if($isHomeTransparent)
                       :class="(isHome && !scrolled && !mobileOpen)
                            ? '{{ $currentLocale === 'id' ? 'bg-emerald-500 text-white shadow-sm' : 'text-white/90 hover:text-white hover:bg-white/15' }}'
                            : '{{ $currentLocale === 'id' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:text-[#0B1526] hover:bg-white' }}'"
                       @endif
                       class="px-2.5 sm:px-3 xl:px-4 py-1.5 xl:py-2 rounded-lg text-xs xl:text-sm font-extrabold tracking-wide transition-all {{ $currentLocale === 'id' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:text-[#0B1526] hover:bg-white' }}">
                        ID
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       @if($isHomeTransparent)
                       :class="(isHome && !scrolled && !mobileOpen)
                            ? '{{ $currentLocale === 'en' ? 'bg-emerald-500 text-white shadow-sm' : 'text-white/90 hover:text-white hover:bg-white/15' }}'
                            : '{{ $currentLocale === 'en' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:text-[#0B1526] hover:bg-white' }}'"
                       @endif
                       class="px-2.5 sm:px-3 xl:px-4 py-1.5 xl:py-2 rounded-lg text-xs xl:text-sm font-extrabold tracking-wide transition-all {{ $currentLocale === 'en' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:text-[#0B1526] hover:bg-white' }}">
                        EN
                    </a>
                </div>

                <a href="{{ route('contact.index') }}"
                   class="hidden sm:inline-flex items-center gap-1.5 xl:gap-2 px-3.5 xl:px-5 py-2 xl:py-2.5 rounded-xl whitespace-nowrap {{ request()->routeIs('contact.*') ? 'bg-[#0B1526] ring-2 ring-emerald-500/50' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white text-xs xl:text-sm font-bold shadow-sm hover:shadow transition-all">
                    <span>{{ __('ui.nav.contact') }}</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>

                <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        :class="mobileOpen
                            ? 'bg-[#0B1526] text-white shadow-md'
                            : 'bg-emerald-600 hover:bg-emerald-500 text-white shadow-md shadow-emerald-950/25'"
                        class="lg:hidden inline-flex items-center justify-center p-2.5 rounded-xl border-0 transition-all cursor-pointer active:scale-95"
                        aria-label="Toggle navigation">
                    <svg x-show="!mobileOpen" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Drawer (Accordion Dropdowns matching Desktop) -->
    <div x-show="mobileOpen"
         x-cloak
         x-data="{ companyOpen: @js($isCompanyActive), serviceOpen: @js($isServiceActive) }"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden border-t border-slate-200 bg-white shadow-xl max-h-[calc(100dvh-4rem)] sm:max-h-[calc(100dvh-4.5rem)] overflow-y-auto">
        <div class="px-4 py-4 space-y-1.5 text-sm font-semibold text-slate-700">
            <!-- 1. Beranda -->
            <a @click="mobileOpen = false" href="{{ route('home') }}" class="{{ $mobileNavClass('home') }}">
                {{ __('ui.nav.home') }}
            </a>

            <!-- 2. Perusahaan (Collapsible Dropdown) -->
            <div class="rounded-xl overflow-hidden {{ $isCompanyActive ? 'bg-slate-50/80 border border-emerald-200/70' : '' }}">
                <button type="button"
                        @click="companyOpen = !companyOpen"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-left transition-colors cursor-pointer {{ $isCompanyActive ? 'text-emerald-700 font-bold bg-emerald-50/70' : 'text-slate-700 hover:bg-slate-50 hover:text-[#0B1526]' }}">
                    <span>{{ __('ui.nav.company') }}</span>
                    <svg class="w-4 h-4 transition-transform duration-200"
                         :class="companyOpen ? 'rotate-180 text-emerald-600' : 'text-slate-400'"
                         fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <div x-show="companyOpen"
                     x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="px-2 pb-2 pt-1 space-y-1 border-l-2 border-emerald-500/40 ml-4">
                    <a @click="mobileOpen = false" href="{{ route('profile.index') }}" class="{{ $dropdownItemClass('profile.*') }} !p-2.5">
                        <span class="w-8 h-8 rounded-lg bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                            <x-icon name="building-office-2" class="w-4 h-4" />
                        </span>
                        <span class="block">
                            <span class="block text-sm font-bold leading-tight">{{ __('ui.nav.profile') }}</span>
                            <span class="block text-[11px] font-normal text-slate-500 mt-0.5">{{ __('ui.nav.profile_sub') }}</span>
                        </span>
                    </a>
                    <a @click="mobileOpen = false" href="{{ route('hse.index') }}" class="{{ $dropdownItemClass('hse.*') }} !p-2.5">
                        <span class="w-8 h-8 rounded-lg bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                            <x-icon name="shield-check" class="w-4 h-4" />
                        </span>
                        <span class="block">
                            <span class="block text-sm font-bold leading-tight">{{ __('ui.nav.hse') }}</span>
                            <span class="block text-[11px] font-normal text-slate-500 mt-0.5">{{ __('ui.nav.hse_sub') }}</span>
                        </span>
                    </a>
                </div>
            </div>

            <!-- 3. Layanan (Collapsible Dropdown) -->
            <div class="rounded-xl overflow-hidden {{ $isServiceActive ? 'bg-slate-50/80 border border-emerald-200/70' : '' }}">
                <button type="button"
                        @click="serviceOpen = !serviceOpen"
                        class="w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl text-left transition-colors cursor-pointer {{ $isServiceActive ? 'text-emerald-700 font-bold bg-emerald-50/70' : 'text-slate-700 hover:bg-slate-50 hover:text-[#0B1526]' }}">
                    <span>{{ __('ui.nav.services_menu') }}</span>
                    <svg class="w-4 h-4 transition-transform duration-200"
                         :class="serviceOpen ? 'rotate-180 text-emerald-600' : 'text-slate-400'"
                         fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <div x-show="serviceOpen"
                     x-cloak
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100 translate-y-0"
                     x-transition:leave-end="opacity-0 -translate-y-1"
                     class="px-2 pb-2 pt-1 space-y-1 border-l-2 border-emerald-500/40 ml-4">
                    <a @click="mobileOpen = false" href="{{ route('services.index') }}" class="{{ $dropdownItemClass('services.*') }} !p-2.5">
                        <span class="w-8 h-8 rounded-lg bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                            <x-icon name="cog-6-tooth" class="w-4 h-4" />
                        </span>
                        <span class="block">
                            <span class="block text-sm font-bold leading-tight">{{ __('ui.nav.services') }}</span>
                            <span class="block text-[11px] font-normal text-slate-500 mt-0.5">{{ __('ui.nav.services_sub') }}</span>
                        </span>
                    </a>
                    <a @click="mobileOpen = false" href="{{ route('equipments.index') }}" class="{{ $dropdownItemClass('equipments.*') }} !p-2.5">
                        <span class="w-8 h-8 rounded-lg bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                            <x-icon name="wrench-screwdriver" class="w-4 h-4" />
                        </span>
                        <span class="block">
                            <span class="block text-sm font-bold leading-tight">{{ __('ui.nav.equipment') }}</span>
                            <span class="block text-[11px] font-normal text-slate-500 mt-0.5">{{ __('ui.nav.equipment_sub') }}</span>
                        </span>
                    </a>
                    <a @click="mobileOpen = false" href="{{ route('careers.index') }}" class="{{ $dropdownItemClass('careers.*') }} !p-2.5">
                        <span class="w-8 h-8 rounded-lg bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                            </svg>
                        </span>
                        <span class="block">
                            <span class="block text-sm font-bold leading-tight">{{ __('ui.nav.careers') }}</span>
                            <span class="block text-[11px] font-normal text-slate-500 mt-0.5">{{ __('ui.nav.careers_sub') }}</span>
                        </span>
                    </a>
                </div>
            </div>

            <!-- 4. Aktivitas Proyek -->
            <a @click="mobileOpen = false" href="{{ route('projects.index') }}" class="{{ $mobileNavClass('projects.*') }}">
                {{ __('ui.nav.projects') }}
            </a>

            <!-- 5. Artikel -->
            <a @click="mobileOpen = false" href="{{ route('articles.index') }}" class="{{ $mobileNavClass('articles.*') }}">
                {{ __('ui.nav.articles') }}
            </a>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Bahasa / Language</span>
                <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-slate-100 border border-slate-200">
                    <a href="{{ route('locale.switch', 'id') }}"
                       class="px-4 py-1.5 rounded-lg text-xs font-extrabold transition-all {{ $currentLocale === 'id' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:text-[#0B1526]' }}">
                        ID
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="px-4 py-1.5 rounded-lg text-xs font-extrabold transition-all {{ $currentLocale === 'en' ? 'bg-emerald-600 text-white shadow-sm' : 'text-slate-600 hover:text-[#0B1526]' }}">
                        EN
                    </a>
                </div>
            </div>

            <div class="pt-2">
                <a @click="mobileOpen = false" href="{{ route('contact.index') }}"
                   class="flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl {{ request()->routeIs('contact.*') ? 'bg-[#0B1526]' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white font-bold transition-colors">
                    {{ __('ui.nav.contact_faq') }}
                </a>
            </div>
        </div>
    </div>
</header>
</div>
