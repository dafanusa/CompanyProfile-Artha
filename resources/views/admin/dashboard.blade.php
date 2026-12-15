@extends('admin.layouts.app')

@section('title', 'Dashboard Admin')
@section('header', 'Executive ABP Dashboard & Analytics')

@section('content')
    @php
        $totalProj = max(1, $stats['projects']);
        $completedPct = $stats['projects'] > 0 ? round(($stats['projects_completed'] / $totalProj) * 100) : 0;
        $ongoingPct = $stats['projects'] > 0 ? (100 - $completedPct) : 0;

        $ringRadius = 46;
        $ringCircumference = round(2 * M_PI * $ringRadius, 2);
        $completedArc = round(($completedPct / 100) * $ringCircumference, 2);
        $ongoingArc = round(($ongoingPct / 100) * $ringCircumference, 2);

        $maxViews = max(1, (int) ($topArticles->max('views_count') ?? 1));
        $comproPdf = $settings['company_profile_pdf'] ?? 'docs/company-profile-pt-artha-buana-primacoal.pdf';
        $isSuperAdmin = auth()->user()?->isSuperAdmin() ?? false;
    @endphp

    <!-- 1. EXECUTIVE HERO BANNER + LIVE CLOCK + QUICK ACTIONS -->
    <div class="rounded-3xl bg-gradient-to-br from-[#0B1526] via-[#0F1E36] to-[#083024] text-white p-6 sm:p-8 shadow-xl relative overflow-hidden border border-slate-800"
         x-data="{
            nowStr: '',
            init() {
                const update = () => {
                    const d = new Date();
                    const days = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
                    const months = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    const pad = (n) => String(n).padStart(2, '0');
                    this.nowStr = `${days[d.getDay()]}, ${pad(d.getDate())} ${months[d.getMonth()]} ${d.getFullYear()} • ${pad(d.getHours())}:${pad(d.getMinutes())}:${pad(d.getSeconds())}`;
                };
                update();
                setInterval(update, 1000);
            }
         }">
        <div class="pointer-events-none absolute -top-24 -right-12 w-80 h-80 rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 w-72 h-72 rounded-full bg-blue-500/10 blur-3xl"></div>

        <div class="relative flex flex-col xl:flex-row xl:items-center justify-between gap-6">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-[11px] font-extrabold uppercase tracking-widest text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        ABP Live Sync Aktif
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-[11px] font-semibold text-slate-200" x-text="nowStr"></span>
                </div>

                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight">
                    Selamat Datang Kembali, <span class="text-emerald-400">{{ auth()->user()->name }}</span>
                </h2>
                <p class="text-xs sm:text-sm text-slate-300 max-w-2xl leading-relaxed">
                    Pantau performa proyek, jumlah pembaca artikel, kotak masuk penawaran klien, serta kesiapan konten website PT Artha Buana Primacoal secara real-time.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.projects.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-[#0B1526] text-xs font-extrabold shadow-lg shadow-emerald-500/20 hover:-translate-y-0.5 active:scale-95 transition-all">
                    <span>+ Tambah Proyek</span>
                </a>
                <a href="{{ route('admin.articles.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 text-xs font-bold hover:-translate-y-0.5 active:scale-95 transition-all">
                    <span>+ Tulis Artikel</span>
                </a>
                @if($isSuperAdmin)
                    <a href="{{ route('admin.settings.index') }}"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/15 text-xs font-bold hover:-translate-y-0.5 active:scale-95 transition-all">
                        <span>Logo &amp; Tema</span>
                    </a>
                @endif
                @if($comproPdf)
                    <a href="{{ asset($comproPdf) }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-amber-400/15 hover:bg-amber-400/25 text-amber-300 border border-amber-400/30 text-xs font-bold hover:-translate-y-0.5 active:scale-95 transition-all">
                        <span>Compro PDF ↗</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- 2. ELEVATED KPI SUMMARY CARDS -->
    <div class="grid grid-cols-2 md:grid-cols-3 {{ $isSuperAdmin ? 'xl:grid-cols-6' : 'xl:grid-cols-4' }} gap-4">
        <a href="{{ route('admin.inquiries.index') }}" class="group rounded-2xl bg-white border border-slate-200 hover:border-emerald-400 p-5 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Penawaran</span>
                <span class="w-9 h-9 rounded-xl bg-emerald-500/10 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center transition-colors">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-[#0B1526]">{{ $stats['total_inquiries'] }}</div>
            <div class="mt-1.5 flex items-center gap-1.5 text-[11px] font-bold">
                @if($stats['unread_inquiries'] > 0)
                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">{{ $stats['unread_inquiries'] }} belum dibaca</span>
                @else
                    <span class="text-slate-500">Semua terbaca ✓</span>
                @endif
            </div>
        </a>

        <a href="{{ route('admin.projects.index') }}" class="group rounded-2xl bg-white border border-slate-200 hover:border-blue-400 p-5 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Proyek</span>
                <span class="w-9 h-9 rounded-xl bg-blue-500/10 text-blue-600 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center transition-colors">
                    <x-icon name="building-office-2" class="w-4.5 h-4.5" />
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-[#0B1526]">{{ $stats['projects'] }}</div>
            <div class="mt-1.5 text-[11px] font-semibold text-slate-500">
                <span class="text-emerald-600 font-bold">{{ $stats['projects_completed'] }} Selesai</span> • <span class="text-amber-600 font-bold">{{ $stats['projects_ongoing'] }} Proses</span>
            </div>
        </a>

        <a href="{{ route('admin.articles.index') }}" class="group rounded-2xl bg-white border border-slate-200 hover:border-purple-400 p-5 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Artikel</span>
                <span class="w-9 h-9 rounded-xl bg-purple-500/10 text-purple-600 group-hover:bg-purple-600 group-hover:text-white flex items-center justify-center transition-colors">
                    <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5M6 7.5h3v3H6v-3Z" /></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-[#0B1526]">{{ $stats['articles'] }}</div>
            <div class="mt-1.5 text-[11px] font-bold text-purple-600">{{ number_format($stats['article_views']) }} total pembaca</div>
        </a>

        <a href="{{ route('admin.services.index') }}" class="group rounded-2xl bg-white border border-slate-200 hover:border-amber-400 p-5 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Layanan &amp; Alat</span>
                <span class="w-9 h-9 rounded-xl bg-amber-500/10 text-amber-600 group-hover:bg-amber-500 group-hover:text-[#0B1526] flex items-center justify-center transition-colors">
                    <x-icon name="wrench-screwdriver" class="w-4.5 h-4.5" />
                </span>
            </div>
            <div class="mt-3 text-3xl font-extrabold text-[#0B1526]">{{ $stats['services'] }}</div>
            <div class="mt-1.5 text-[11px] font-semibold text-slate-500">{{ $stats['equipments'] }} kategori • {{ $stats['equipment_units'] }} unit</div>
        </a>

        @if($isSuperAdmin)
            <a href="{{ route('admin.partners.index') }}" class="group rounded-2xl bg-white border border-slate-200 hover:border-cyan-400 p-5 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Mitra &amp; Mutu</span>
                    <span class="w-9 h-9 rounded-xl bg-cyan-500/10 text-cyan-600 group-hover:bg-cyan-600 group-hover:text-white flex items-center justify-center transition-colors">
                        <x-icon name="shield-check" class="w-4.5 h-4.5" />
                    </span>
                </div>
                <div class="mt-3 text-3xl font-extrabold text-[#0B1526]">{{ $stats['partners'] }}</div>
                <div class="mt-1.5 text-[11px] font-semibold text-slate-500">{{ $stats['certifications'] }} sertifikasi • {{ $stats['testimonials'] }} ulasan</div>
            </a>

            <a href="{{ route('admin.subscribers.index') }}" class="group rounded-2xl bg-white border border-slate-200 hover:border-emerald-400 p-5 shadow-xs hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Galeri &amp; Sub</span>
                    <span class="w-9 h-9 rounded-xl bg-[#0B1526] text-emerald-400 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center transition-colors">
                        <svg class="w-4.5 h-4.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" /></svg>
                    </span>
                </div>
                <div class="mt-3 text-3xl font-extrabold text-[#0B1526]">{{ $stats['project_images'] }}</div>
                <div class="mt-1.5 text-[11px] font-semibold text-slate-500">Foto proyek • {{ $stats['subscribers'] }} subscriber</div>
            </a>
        @endif
    </div>

    <!-- 3. VISUAL ANALYTICS CHARTS ROW -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Chart 1: Interactive Project Status Donut & Category Progress (4 cols) -->
        <div class="lg:col-span-4 rounded-2xl bg-white border border-slate-200 p-6 shadow-xs flex flex-col justify-between"
             x-data="{ focusSegment: 'all' }">
            <div>
                <div class="flex items-center justify-between gap-2 mb-5">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-600">Visualisasi Portofolio</span>
                        <h3 class="text-base font-extrabold text-[#0B1526]">Status &amp; Bidang Proyek</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-[11px] font-bold text-slate-700">{{ $stats['projects'] }} Proyek</span>
                </div>

                <!-- Interactive SVG Donut Chart -->
                <div class="flex items-center gap-5 py-2">
                    <div class="relative w-32 h-32 shrink-0">
                        <svg viewBox="0 0 120 120" class="w-full h-full -rotate-90">
                            <circle cx="60" cy="60" r="{{ $ringRadius }}" fill="none" stroke="#F1F5F9" stroke-width="14" />
                            <!-- Completed Segment -->
                            <circle cx="60" cy="60" r="{{ $ringRadius }}"
                                    fill="none"
                                    stroke="#10B981"
                                    stroke-width="14"
                                    stroke-linecap="round"
                                    stroke-dasharray="{{ $completedArc }} {{ $ringCircumference }}"
                                    @mouseenter="focusSegment = 'completed'"
                                    @mouseleave="focusSegment = 'all'"
                                    class="cursor-pointer transition-all duration-300"
                                    :class="focusSegment === 'ongoing' ? 'opacity-35' : 'opacity-100'" />
                            <!-- Ongoing Segment -->
                            @if($ongoingArc > 0)
                                <circle cx="60" cy="60" r="{{ $ringRadius }}"
                                        fill="none"
                                        stroke="#F59E0B"
                                        stroke-width="14"
                                        stroke-linecap="round"
                                        stroke-dasharray="{{ $ongoingArc }} {{ $ringCircumference }}"
                                        stroke-dashoffset="-{{ $completedArc }}"
                                        @mouseenter="focusSegment = 'ongoing'"
                                        @mouseleave="focusSegment = 'all'"
                                        class="cursor-pointer transition-all duration-300"
                                        :class="focusSegment === 'completed' ? 'opacity-35' : 'opacity-100'" />
                            @endif
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none">
                            <span class="text-xl font-extrabold text-[#0B1526] leading-none"
                                  x-text="focusSegment === 'ongoing' ? '{{ $ongoingPct }}%' : '{{ $completedPct }}%'"></span>
                            <span class="text-[10px] font-bold uppercase tracking-wider mt-1"
                                  :class="focusSegment === 'ongoing' ? 'text-amber-600' : 'text-emerald-600'"
                                  x-text="focusSegment === 'ongoing' ? 'Proses' : 'Selesai'"></span>
                        </div>
                    </div>

                    <div class="flex-1 space-y-2.5">
                        <div @mouseenter="focusSegment = 'completed'" @mouseleave="focusSegment = 'all'"
                             class="p-2.5 rounded-xl border border-slate-200 hover:border-emerald-300 bg-[#F8FAFC] cursor-pointer transition-colors">
                            <div class="flex items-center justify-between text-xs font-bold">
                                <span class="flex items-center gap-2 text-slate-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                    Selesai
                                </span>
                                <span class="text-[#0B1526]">{{ $stats['projects_completed'] }} ({{ $completedPct }}%)</span>
                            </div>
                        </div>
                        <div @mouseenter="focusSegment = 'ongoing'" @mouseleave="focusSegment = 'all'"
                             class="p-2.5 rounded-xl border border-slate-200 hover:border-amber-300 bg-[#F8FAFC] cursor-pointer transition-colors">
                            <div class="flex items-center justify-between text-xs font-bold">
                                <span class="flex items-center gap-2 text-slate-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                    Proses
                                </span>
                                <span class="text-[#0B1526]">{{ $stats['projects_ongoing'] }} ({{ $ongoingPct }}%)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Category Bars -->
            <div class="mt-5 pt-4 border-t border-slate-100 space-y-3">
                @foreach($projectCategories as $pCat)
                    @php
                        $catPct = $stats['projects'] > 0 ? round(($pCat->projects_count / $totalProj) * 100) : 0;
                    @endphp
                    <div>
                        <div class="flex items-center justify-between text-[11px] font-bold text-slate-700 mb-1">
                            <span class="truncate pr-2">{{ $pCat->name }}</span>
                            <span class="text-[#0B1526] shrink-0">{{ $pCat->projects_count }} ({{ $catPct }}%)</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-[#0B1526] to-emerald-500 transition-all duration-500"
                                 style="width: {{ $catPct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Chart 2: Top Articles Reader Bar Chart (4 cols) -->
        <div class="lg:col-span-4 rounded-2xl bg-white border border-slate-200 p-6 shadow-xs flex flex-col justify-between"
             x-data="{ hoveredArticle: null }">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-purple-600">Analitik Konten</span>
                        <h3 class="text-base font-extrabold text-[#0B1526]">Grafik Pembaca Artikel</h3>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-purple-50 text-purple-700 text-[11px] font-extrabold">{{ number_format($stats['article_views']) }} Views</span>
                </div>

                <!-- Interactive Bar Chart -->
                <div class="h-44 flex items-end justify-between gap-3 pt-4 pb-2 px-2 rounded-2xl bg-[#F8FAFC] border border-slate-200/80">
                    @forelse($topArticles as $idx => $art)
                        @php
                            $barHeight = max(16, (int) round(($art->views_count / $maxViews) * 100));
                        @endphp
                        <div class="flex-1 h-full flex flex-col items-center justify-end gap-1.5 group cursor-pointer"
                             @mouseenter="hoveredArticle = @js(['title' => $art->title, 'views' => number_format($art->views_count), 'cat' => $art->category?->name ?? 'Artikel'])"
                             @mouseleave="hoveredArticle = null">
                            <span class="text-[10px] font-extrabold text-slate-600 group-hover:text-emerald-600 transition-colors">{{ $art->views_count }}</span>
                            <div class="w-full max-w-[34px] rounded-t-xl bg-gradient-to-t from-[#0B1526] via-emerald-600 to-emerald-400 group-hover:from-emerald-600 group-hover:to-emerald-300 shadow-xs transition-all duration-300 group-hover:-translate-y-0.5"
                                 style="height: {{ $barHeight }}%;"></div>
                            <span class="text-[10px] font-bold text-slate-400 group-hover:text-[#0B1526]">#{{ $idx + 1 }}</span>
                        </div>
                    @empty
                        <div class="w-full text-center text-xs text-slate-400 self-center">Belum ada artikel</div>
                    @endforelse
                </div>

                <!-- Interactive Bar Tooltip / Caption -->
                <div class="mt-3 min-h-[42px] p-2.5 rounded-xl bg-slate-50 border border-slate-200/70 text-xs flex items-center justify-between gap-2">
                    <template x-if="hoveredArticle">
                        <div class="min-w-0 flex-1">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-600" x-text="hoveredArticle.cat"></span>
                            <div class="font-bold text-[#0B1526] truncate" x-text="hoveredArticle.title"></div>
                        </div>
                    </template>
                    <template x-if="!hoveredArticle">
                        <div class="text-[11px] text-slate-500">Arahkan kursor ke batang grafik untuk detail judul artikel populer.</div>
                    </template>
                    <template x-if="hoveredArticle">
                        <span class="px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[11px] font-extrabold shrink-0" x-text="hoveredArticle.views + ' pembaca'"></span>
                    </template>
                </div>
            </div>

            <!-- Article Category Pills -->
            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-wrap gap-1.5">
                @foreach($articleCategories as $aCat)
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-[11px] font-bold text-slate-700">
                        {{ $aCat->name }} <span class="text-emerald-600">({{ $aCat->articles_count }})</span>
                    </span>
                @endforeach
            </div>
        </div>

        <!-- Chart 3: Website ABP Readiness & Inquiry Funnel (4 cols) -->
        <div class="lg:col-span-4 rounded-2xl bg-[#0B1526] text-white border border-slate-800 p-6 shadow-xs flex flex-col justify-between relative overflow-hidden">
            <div class="pointer-events-none absolute -bottom-16 -right-16 w-48 h-48 rounded-full bg-emerald-500/15 blur-2xl"></div>
            <div class="relative">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div>
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-400">Skor Kesiapan ABP</span>
                        <h3 class="text-base font-extrabold text-white">Status Kesehatan Website</h3>
                    </div>
                    <div class="relative w-14 h-14 shrink-0">
                        @php
                            $rSmall = 22;
                            $cSmall = round(2 * M_PI * $rSmall, 2);
                            $arcSmall = round(($readinessPercent / 100) * $cSmall, 2);
                        @endphp
                        <svg viewBox="0 0 56 56" class="w-full h-full -rotate-90">
                            <circle cx="28" cy="28" r="{{ $rSmall }}" fill="none" stroke="rgba(255,255,255,0.12)" stroke-width="5" />
                            <circle cx="28" cy="28" r="{{ $rSmall }}" fill="none" stroke="#34D399" stroke-width="5" stroke-linecap="round" stroke-dasharray="{{ $arcSmall }} {{ $cSmall }}" />
                        </svg>
                        <span class="absolute inset-0 flex items-center justify-center text-xs font-extrabold text-emerald-300">{{ $readinessPercent }}%</span>
                    </div>
                </div>

                <!-- Checklist Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px]">
                    @foreach($readinessChecks as $chk)
                        <div class="flex items-center gap-2 px-2.5 py-2 rounded-xl {{ $chk['ok'] ? 'bg-white/5 border border-emerald-500/25 text-slate-200' : 'bg-rose-500/10 border border-rose-400/30 text-rose-200' }}">
                            <span class="w-4 h-4 rounded-full flex items-center justify-center text-[10px] font-extrabold shrink-0 {{ $chk['ok'] ? 'bg-emerald-500 text-[#0B1526]' : 'bg-rose-500 text-white' }}">
                                {{ $chk['ok'] ? '✓' : '!' }}
                            </span>
                            <span class="truncate font-semibold">{{ $chk['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Inquiry Funnel Summary -->
            <div class="relative mt-5 pt-4 border-t border-white/10">
                <div class="flex items-center justify-between text-[11px] font-bold text-slate-300 mb-2">
                    <span>Pipeline Penawaran Klien</span>
                    <a href="{{ route('admin.inquiries.index') }}" class="text-emerald-400 hover:underline">Kelola →</a>
                </div>
                <div class="grid grid-cols-4 gap-2 text-center">
                    <div class="rounded-xl bg-white/5 border border-white/10 p-2">
                        <div class="text-sm font-extrabold text-emerald-400">{{ $inquiryBreakdown['new'] }}</div>
                        <div class="text-[9px] uppercase tracking-wider text-slate-400">Baru</div>
                    </div>
                    <div class="rounded-xl bg-white/5 border border-white/10 p-2">
                        <div class="text-sm font-extrabold text-blue-300">{{ $inquiryBreakdown['contacted'] }}</div>
                        <div class="text-[9px] uppercase tracking-wider text-slate-400">Kontak</div>
                    </div>
                    <div class="rounded-xl bg-white/5 border border-white/10 p-2">
                        <div class="text-sm font-extrabold text-amber-300">{{ $inquiryBreakdown['quoted'] }}</div>
                        <div class="text-[9px] uppercase tracking-wider text-slate-400">RAB</div>
                    </div>
                    <div class="rounded-xl bg-white/5 border border-white/10 p-2">
                        <div class="text-sm font-extrabold text-slate-300">{{ $inquiryBreakdown['closed'] }}</div>
                        <div class="text-[9px] uppercase tracking-wider text-slate-400">Selesai</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. OPERATIONAL WORKBENCH: INBOX + LATEST PROJECTS + QUICK MODULES -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Kotak Masuk Penawaran Terbaru (5 cols) -->
        <div class="lg:col-span-5 rounded-2xl bg-white border border-slate-200 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-600">Inbox Penawaran</span>
                    <h3 class="text-base font-extrabold text-[#0B1526]">Pengajuan Konsultasi Terbaru</h3>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">Lihat Semua →</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse($recentInquiries as $inq)
                    <a href="{{ route('admin.inquiries.show', $inq) }}" class="py-3 flex items-center justify-between gap-3 hover:bg-slate-50 px-2.5 rounded-xl transition-colors">
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-[#0B1526] truncate flex items-center gap-2">
                                <span>{{ $inq->full_name }}</span>
                                @if($inq->attachment_path)
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-bold">BoQ</span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500 truncate">{{ $inq->company_name ?: $inq->phone }} — {{ $inq->service_interest ?: 'Konsultasi Umum' }}</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase shrink-0 {{ $inq->status === 'new' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                            {{ $inq->status }}
                        </span>
                    </a>
                @empty
                    <p class="text-sm text-slate-500 py-4">Belum ada pengajuan penawaran masuk.</p>
                @endforelse
            </div>
        </div>

        <!-- Proyek Terbaru (4 cols) -->
        <div class="lg:col-span-4 rounded-2xl bg-white border border-slate-200 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600">Aktivitas Terkini</span>
                    <h3 class="text-base font-extrabold text-[#0B1526]">Update Proyek Lapangan</h3>
                </div>
                <a href="{{ route('admin.projects.index') }}" class="text-xs font-bold text-emerald-600 hover:underline">Kelola →</a>
            </div>
            <div class="space-y-3">
                @foreach($recentProjects as $proj)
                    <a href="{{ route('admin.projects.edit', $proj) }}" class="group flex items-center gap-3 p-2.5 rounded-xl border border-slate-200/80 hover:border-emerald-400 hover:bg-[#F8FAFC] transition-all">
                        <img src="{{ asset($proj->featured_image ?: 'images/projects/gudang-baja-1.svg') }}"
                             alt="{{ $proj->title }}"
                             class="w-14 h-11 rounded-lg object-cover bg-[#0B1526] shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="text-xs font-extrabold text-[#0B1526] truncate group-hover:text-emerald-700 transition-colors">{{ $proj->title }}</div>
                            <div class="mt-1 flex items-center gap-2 text-[10px]">
                                <span class="px-2 py-0.5 rounded font-extrabold uppercase {{ $proj->status === 'ongoing' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800' }}">
                                    {{ $proj->status === 'ongoing' ? 'Proses' : 'Selesai' }}
                                </span>
                                <span class="text-slate-500 font-semibold">{{ $proj->images_count }} foto</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Akses Cepat Modul Konten (3 cols) -->
        <div class="lg:col-span-3 rounded-2xl bg-white border border-slate-200 p-6 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-slate-400">Navigasi Cepat</span>
                    <h3 class="text-base font-extrabold text-[#0B1526]">Modul Konten</h3>
                </div>
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
            </div>
            <div class="grid grid-cols-1 gap-2 text-xs font-bold">
                @if($isSuperAdmin)
                    <a href="{{ route('admin.settings.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Logo, Sosmed &amp; PDF</span>
                        <span class="text-slate-400">→</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Kelola Pengguna &amp; Role</span>
                        <span class="text-slate-400">→</span>
                    </a>
                    <a href="{{ route('admin.profile-tabs.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Sejarah, Visi &amp; Struktur</span>
                        <span class="text-slate-400">→</span>
                    </a>
                    <a href="{{ route('admin.certifications.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Sertifikasi ({{ $stats['certifications'] }})</span>
                        <span class="text-slate-400">→</span>
                    </a>
                    <a href="{{ route('admin.hse-activities.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Komitmen K3L ({{ $stats['hse_activities'] }})</span>
                        <span class="text-slate-400">→</span>
                    </a>
                    <a href="{{ route('admin.faqs.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>FAQ ({{ $stats['faqs'] }})</span>
                        <span class="text-slate-400">→</span>
                    </a>
                @else
                    <a href="{{ route('admin.services.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Layanan Spesialis ({{ $stats['services'] }})</span>
                        <span class="text-slate-400">→</span>
                    </a>
                    <a href="{{ route('admin.equipments.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Alat Berat ({{ $stats['equipments'] }})</span>
                        <span class="text-slate-400">→</span>
                    </a>
                    <a href="{{ route('admin.projects.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Aktivitas Proyek ({{ $stats['projects'] }})</span>
                        <span class="text-slate-400">→</span>
                    </a>
                    <a href="{{ route('admin.articles.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Artikel &amp; Insights ({{ $stats['articles'] }})</span>
                        <span class="text-slate-400">→</span>
                    </a>
                    <a href="{{ route('admin.inquiries.index') }}" class="flex items-center justify-between p-3 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:border-emerald-400 hover:bg-emerald-50/40 text-[#0B1526] transition-all">
                        <span>Kotak Masuk Penawaran ({{ $stats['total_inquiries'] }})</span>
                        <span class="text-slate-400">→</span>
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
