@extends('layouts.app')

@section('title', __('ui.nav.careers') . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))

@push('styles')
    <style>
        .career-with-poster {
            display: grid;
            grid-template-columns: minmax(0, 1fr) min(32%, 19rem);
            grid-template-rows: auto 1fr;
            gap: 1.25rem clamp(1rem, 2.5vw, 2rem);
        }

        .career-poster {
            grid-column: 2;
            grid-row: 1 / 3;
            align-self: start;
        }

        .career-pdf-scroll {
            width: 100%;
            aspect-ratio: 210 / 297;
            max-height: min(27rem, 65vh);
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: #059669 #e2e8f0;
        }

        .career-pdf-scroll [data-page] {
            cursor: zoom-in;
        }

        .career-poster-trigger::after {
            content: "";
            position: absolute;
            inset: 0;
            cursor: zoom-in;
        }

        .career-poster-button {
            display: flex;
            width: 100%;
            cursor: pointer;
            min-height: 2.5rem;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border: 1px solid #a7f3d0;
            border-radius: 0.65rem;
            background: #ecfdf5;
            color: #047857;
            font-size: 0.8125rem;
            white-space: nowrap;
            transition: background-color 150ms, border-color 150ms;
        }

        .career-poster-button:hover, .career-poster-button:focus-visible {
            background: #d1fae5;
            border-color: #34d399;
        }

        html:has(.career-preview[open]) {
            overflow: hidden;
        }

        .career-preview {
            margin: auto;
            width: min(52rem, 100% - 1.5rem);
            max-width: none;
            max-height: 94dvh;
            overflow: hidden;
        }

        .career-preview::backdrop {
            background: rgb(11 21 38 / 82%);
        }

        .career-preview-content {
            position: relative;
            max-height: calc(94dvh - 3.75rem);
            overflow: auto;
            overscroll-behavior: contain;
        }

        .career-preview-content img {
            width: 100%;
            cursor: zoom-in;
        }

        .career-preview-content img.is-zoomed {
            width: 200%;
            max-width: none;
            cursor: zoom-out;
        }

        @media (max-width: 767px) {
            .career-poster {
                grid-row: 1;
                align-self: center;
            }

            .career-with-poster .career-details {
                grid-column: 1 / -1;
            }

            .career-poster-button {
                min-height: 2.125rem;
                font-size: 0.6875rem;
                gap: 0.25rem;
            }
        }

        @media (max-width: 389px) {
            .career-poster-button svg {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $isEn = app()->getLocale() === 'en';
        $phone = $settings['contact_phone'] ?? '+62 813-4278-9071';
        $email = $settings['contact_email'] ?? 'arthabuana.timika@gmail.com';
        $careerBg = file_exists(public_path('images/profile/profile-header-bg.jpg'))
            ? 'images/profile/profile-header-bg.jpg'
            : 'images/hero/arthabuana-team-hero.jpg';
    @endphp

    <!-- Cinematic Career Page Header -->
    <section class="relative bg-[#0B1526] text-white pt-14 pb-24 sm:pt-20 sm:pb-28 border-b border-slate-800 overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset($careerBg) }}"
                 alt="{{ __('ui.nav.careers') }}"
                 class="w-full h-full object-cover object-[center_40%] opacity-85">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B1526]/95 via-[#0B1526]/75 lg:via-[#0B1526]/60 to-[#0B1526]/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526] via-[#0B1526]/35 to-[#0B1526]/45"></div>
            <div class="pointer-events-none absolute -top-20 right-0 w-96 h-96 rounded-full bg-emerald-500/15 blur-3xl"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="ab-hero-item inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/15 backdrop-blur-md text-xs text-slate-200 mb-6" style="--ab-delay: 20ms;">
                <a href="{{ route('home') }}" class="hover:text-emerald-300 transition-colors">{{ __('ui.nav.home') }}</a>
                <span class="text-slate-400">/</span>
                <a href="{{ route('services.index') }}" class="hover:text-emerald-300 transition-colors">{{ __('ui.nav.services_menu') }}</a>
                <span class="text-slate-400">/</span>
                <span class="text-emerald-300 font-bold">{{ __('ui.nav.careers') }}</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <span class="ab-hero-item inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 backdrop-blur-sm text-[11px] uppercase tracking-widest font-extrabold text-emerald-300" style="--ab-delay: 70ms;">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ $isEn ? 'CAREERS & HUMAN CAPITAL' : 'KARIR & PENGEMBANGAN SDM' }}
                    </span>

                    <h1 class="ab-hero-item mt-4 text-3xl sm:text-5xl font-extrabold tracking-tight text-white drop-shadow-sm" style="--ab-delay: 130ms;">
                        {{ $isEn ? 'Build Industrial Infrastructure With Us' : 'Bangun Karier Konstruksi & Infrastruktur Bersama Kami' }}
                    </h1>

                    <p class="ab-hero-item mt-4 text-sm sm:text-base text-slate-200/95 max-w-xl leading-relaxed" style="--ab-delay: 190ms;">
                        {{ $isEn
                            ? 'Join PT Artha Buana Primacoal in Timika, Central Papua. We invest in certified local engineers, safety specialists, and skilled trades.'
                            : 'Bergabunglah bersama PT Artha Buana Primacoal di Timika, Papua Tengah. Kami berkomitmen mencetak SDM konstruksi unggul, tersertifikasi, dan memberdayakan talenta lokal.' }}
                    </p>
                </div>

                <a href="#lamaran-karir"
                   class="ab-hero-item ab-touchable inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-400 hover:to-green-400 text-[#0B1526] text-sm font-extrabold shadow-xl transition-all shrink-0 self-start lg:self-auto" style="--ab-delay: 240ms;">
                    <span>{{ $isEn ? 'Apply Now' : 'Kirim Lamaran Sekarang' }}</span>
                    <span aria-hidden="true">↓</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Overlapping 3 Employer Value Cards -->
    <section class="bg-white pb-10">
        <div class="relative z-20 -mt-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="rounded-2xl bg-white border border-slate-200/90 p-6 shadow-xl shadow-slate-900/10 hover:border-emerald-400 transition-all">
                    <div class="flex items-start gap-4">
                        <span class="w-11 h-11 rounded-xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                            <x-icon name="academic-cap" class="w-5 h-5" />
                        </span>
                        <div>
                            <h3 class="text-base font-extrabold text-[#0B1526]">
                                {{ $isEn ? 'Local Talent & OAP Training' : 'Pengembangan SDM & OAP' }}
                            </h3>
                            <p class="mt-1 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                {{ $isEn ? 'Structured certification & technical upskilling for Orang Asli Papua (OAP) and local crews.' : 'Pembinaan sertifikasi teknik, welder, & keahlian konstruksi bagi putra-putri Papua (OAP).' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/90 p-6 shadow-xl shadow-slate-900/10 hover:border-emerald-400 transition-all">
                    <div class="flex items-start gap-4">
                        <span class="w-11 h-11 rounded-xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                            <x-icon name="shield-check" class="w-5 h-5" />
                        </span>
                        <div>
                            <h3 class="text-base font-extrabold text-[#0B1526]">
                                {{ $isEn ? 'Zero Accident Culture' : 'Budaya Kerja Zero Accident' }}
                            </h3>
                            <p class="mt-1 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                {{ $isEn ? 'Strict HSE compliance, daily safety briefings, and full PPE protection at every project site.' : 'Lingkungan kerja aman dengan standar K3L ketat, APD lengkap, dan perlindungan menyeluruh.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200/90 p-6 shadow-xl shadow-slate-900/10 hover:border-emerald-400 transition-all">
                    <div class="flex items-start gap-4">
                        <span class="w-11 h-11 rounded-xl bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                            <x-icon name="building-office-2" class="w-5 h-5" />
                        </span>
                        <div>
                            <h3 class="text-base font-extrabold text-[#0B1526]">
                                {{ $isEn ? 'Strategic Mining & Civil Projects' : 'Proyek Strategis Papua Tengah' }}
                            </h3>
                            <p class="mt-1 text-xs sm:text-sm text-slate-600 leading-relaxed">
                                {{ $isEn ? 'Work alongside major industrial partners in Kuala Kencana, Portsite, and Mimika.' : 'Berperan langsung dalam proyek mitra strategis industri pertambangan & pemda di Mimika.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Open Positions Explorer, Video Banner & Direct Application -->
    <div x-data="{
            activeDept: @js($activeDepartment ?: 'ALL'),
            searchQuery: '',
            expandedId: null,
            selectedCareerId: @js(old('career_id', $careers->first()?->id ?? '')),
            choosePosition(careerId) {
                this.selectedCareerId = String(careerId);
                const formEl = document.getElementById('lamaran-karir');
                if (formEl) {
                    formEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            },
            matches(dept, title, summary) {
                const deptOk = this.activeDept === 'ALL' || dept === this.activeDept;
                const q = this.searchQuery.trim().toLowerCase();
                const textOk = !q || title.toLowerCase().includes(q) || summary.toLowerCase().includes(q) || dept.toLowerCase().includes(q);
                return deptOk && textOk;
            }
         }">
        <!-- Open Positions Explorer -->
        <section class="py-14 sm:py-16 bg-[#F8FAFC] border-y border-slate-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header + Search + Department Filter -->
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
                <div>
                    <span class="text-xs uppercase tracking-widest font-bold text-emerald-600">
                        {{ $isEn ? 'OPEN POSITIONS' : 'LOWONGAN TERBUKA' }}
                    </span>
                    <h2 class="mt-2 text-2xl sm:text-4xl font-extrabold tracking-tight text-[#0B1526]">
                        {{ $isEn ? 'Current Career Opportunities' : 'Peluang Posisi Saat Ini' }}
                    </h2>
                    <p class="mt-2 text-sm text-slate-600 max-w-2xl">
                        {{ $isEn
                            ? 'Review the required documents and qualifications for your preferred role, then apply below.'
                            : 'Periksa berkas lamaran dan kualifikasi untuk posisi yang Anda minati, lalu kirim lamaran melalui formulir di bawah.' }}
                    </p>
                </div>

                @if($allCareers->isNotEmpty())
                <div class="w-full lg:w-80 shrink-0">
                    <input type="text"
                           x-model="searchQuery"
                           placeholder="{{ $isEn ? 'Search position or skill...' : 'Cari posisi atau keahlian...' }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm text-[#0B1526] focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                @endif
            </div>

            @foreach($announcements as $announcement)
                <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
                     x-show="activeDept === 'ALL' && !searchQuery.trim()">
                    @include('frontend.sections.career-attachment', ['job' => $announcement])
                </div>
            @endforeach

            @if($allCareers->isNotEmpty())
            <!-- Department Filter Pills -->
            <div class="flex flex-wrap gap-2 mb-8">
                <button type="button"
                        @click="activeDept = 'ALL'"
                        :class="activeDept === 'ALL' ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-white text-slate-700 border-slate-200 hover:border-emerald-300'"
                        class="px-4 py-2 rounded-xl border text-xs sm:text-sm font-bold transition-colors cursor-pointer">
                    {{ $isEn ? 'All Departments' : 'Semua Divisi' }} ({{ $allCareers->count() }})
                </button>
                @foreach($departments as $dept)
                    <button type="button"
                            @click="activeDept = @js($dept)"
                            :class="activeDept === @js($dept) ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-slate-700 border-slate-200 hover:border-emerald-300'"
                            class="px-4 py-2 rounded-xl border text-xs sm:text-sm font-bold transition-colors cursor-pointer">
                        {{ ab_tr($dept) }}
                    </button>
                @endforeach
            </div>

            <!-- Job Cards List -->
            <div class="space-y-4">
                @foreach($allCareers as $job)
                    @php
                        $jobTitle = ab_tr($job->title);
                        $jobDepartment = ab_tr($job->department);
                        $jobSummary = ab_tr($job->summary);
                    @endphp
                    <article x-show="matches(@js($job->department), @js($job->title . ' ' . $jobTitle . ' ' . $jobDepartment), @js($jobSummary))"
                             x-transition
                             class="rounded-2xl bg-white border border-slate-200 hover:border-emerald-300 shadow-xs hover:shadow-lg transition-all duration-200 overflow-hidden">
                        <div @class([
                            'wrap-anywhere',
                            'career-with-poster p-4 sm:p-6 lg:p-7' => $job->attachment_path,
                            'space-y-5 p-6 sm:p-7' => ! $job->attachment_path,
                        ])>
                            @if($job->attachment_path)
                                @include('frontend.sections.career-attachment')
                            @endif

                            <div class="min-w-0 self-center space-y-2.5">
                                <h3 class="text-xl sm:text-2xl font-extrabold text-[#0B1526]">
                                    {{ $jobTitle }}
                                </h3>

                                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 uppercase tracking-wider">
                                        {{ $jobDepartment }}
                                    </span>
                                    <span class="px-2.5 py-1 rounded-lg bg-[#0B1526] text-white">
                                        {{ ab_tr($job->employment_type) }}
                                    </span>
                                    @if($job->experience_level)
                                        <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700">
                                            {{ ab_tr($job->experience_level) }}
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-xs font-semibold text-slate-500 pt-1">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                        </svg>
                                        {{ ab_tr($job->location) }}
                                    </span>
                                    @if($job->closing_date)
                                        <span class="inline-flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                            </svg>
                                            {{ $isEn ? 'Closing:' : 'Batas Lamaran:' }} {{ $job->closing_date->translatedFormat('d M Y') }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="career-details min-w-0 space-y-5">
                                @if($job->application_documents)
                                    @include('frontend.sections.career-documents', ['documents' => $job->application_documents])
                                @endif

                                @if($job->summary)
                                    <p class="max-w-3xl text-sm text-slate-600 leading-relaxed" style="white-space: pre-line">{{ $jobSummary }}</p>
                                @endif

                                <div class="flex flex-wrap items-center gap-2.5">
                                    @if($job->requirements)
                                        <button type="button"
                                                @click="expandedId = expandedId === {{ $job->id }} ? null : {{ $job->id }}"
                                                :aria-expanded="expandedId === {{ $job->id }}"
                                                aria-controls="qualifications-{{ $job->id }}"
                                                class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#0B1526] text-xs sm:text-sm font-bold transition-colors cursor-pointer whitespace-nowrap">
                                            <span x-text="expandedId === {{ $job->id }} ? '{{ $isEn ? 'Hide Details' : 'Tutup Detail' }}' : '{{ $isEn ? 'View Details' : 'Lihat Detail' }}'"></span>
                                        </button>
                                    @endif
                                    <button type="button"
                                            @click="choosePosition({{ $job->id }})"
                                            class="ab-touchable px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-extrabold shadow-sm transition-all cursor-pointer whitespace-nowrap">
                                        {{ $isEn ? 'Apply Now →' : 'Lamar Posisi Ini →' }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        @if($job->requirements)
                            <div id="qualifications-{{ $job->id }}" x-show="expandedId === {{ $job->id }}"
                                 x-cloak x-transition class="px-6 sm:px-7 pb-6 pt-5 border-t border-slate-100 bg-[#F8FAFC]">
                                <h4 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1526] mb-3">
                                    {{ $isEn ? 'Qualifications & Requirements' : 'Kualifikasi & Persyaratan' }}
                                </h4>
                                <ul class="list-disc pl-5 space-y-2 text-xs sm:text-sm text-slate-700 leading-relaxed marker:text-emerald-600">
                                    @foreach($job->requirements as $req)
                                        <li>{{ ab_tr(\App\Support\LocaleTranslator::listItem($req)) }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </article>
                @endforeach
            </div>
            @elseif($announcements->isEmpty())
                <div class="rounded-2xl bg-white border border-slate-200 p-10 text-center text-slate-500">
                    {{ $isEn ? 'No open positions are listed at the moment. You may still submit a general application below.' : 'Saat ini belum ada posisi spesifik yang dibuka. Anda tetap dapat mengirim lamaran umum melalui formulir di bawah.' }}
                </div>
            @endif
        </div>
        </section>

        @include('frontend.sections.menu-video-banner')

        <!-- Application Form Section -->
        <section id="lamaran-karir" class="py-14 sm:py-16 bg-[#F8FAFC] border-b border-slate-200 scroll-mt-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">
                <!-- Left Recruitment Process Card -->
                <div class="lg:col-span-5 rounded-3xl bg-gradient-to-br from-[#0B1526] via-[#0F1E36] to-[#083024] text-white p-7 sm:p-9 shadow-xl border border-slate-800 flex flex-col justify-between">
                    <div class="space-y-5">
                        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 border border-emerald-400/35 text-[11px] font-extrabold uppercase tracking-widest text-emerald-300">
                            {{ $isEn ? 'RECRUITMENT FLOW' : 'ALUR REKRUTMEN' }}
                        </span>
                        <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">
                            {{ $isEn ? 'Submit Your Application & CV' : 'Kirim Lamaran & CV Anda' }}
                        </h3>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                            {{ $isEn
                                ? 'Our HR & Operations team reviews every application carefully. Shortlisted candidates will be contacted directly via phone or email.'
                                : 'Tim HRD & Operasional PT Artha Buana Primacoal meninjau setiap lamaran secara profesional. Kandidat terpilih akan dihubungi langsung.' }}
                        </p>

                        <div class="space-y-3 pt-2 text-xs sm:text-sm">
                            <div class="flex items-start gap-3 p-3 rounded-xl bg-white/5 border border-white/10">
                                <span class="w-6 h-6 rounded-lg bg-emerald-500 text-[#0B1526] font-extrabold flex items-center justify-center shrink-0">1</span>
                                <span>{{ $isEn ? 'Complete the form & attach your CV (PDF/DOCX).' : 'Lengkapi data diri & unggah CV terbaru (PDF/DOCX).' }}</span>
                            </div>
                            <div class="flex items-start gap-3 p-3 rounded-xl bg-white/5 border border-white/10">
                                <span class="w-6 h-6 rounded-lg bg-emerald-500 text-[#0B1526] font-extrabold flex items-center justify-center shrink-0">2</span>
                                <span>{{ $isEn ? 'Technical screening & HR verification.' : 'Seleksi administrasi, pengalaman, & verifikasi sertifikat.' }}</span>
                            </div>
                            <div class="flex items-start gap-3 p-3 rounded-xl bg-white/5 border border-white/10">
                                <span class="w-6 h-6 rounded-lg bg-emerald-500 text-[#0B1526] font-extrabold flex items-center justify-center shrink-0">3</span>
                                <span>{{ $isEn ? 'Interview, field assessment & HSE induction.' : 'Wawancara teknis, uji lapangan, & induksi keselamatan K3L.' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-7 pt-5 border-t border-white/15 space-y-2 text-xs text-slate-300">
                        <div><strong>HR Hotline:</strong> {{ $phone }}</div>
                        <div><strong>Email:</strong> {{ $email }}</div>
                        <p class="text-[11px] text-emerald-300/90 pt-1">
                            {{ $isEn ? '* PT Artha Buana Primacoal never charges any recruitment fees.' : '* PT Artha Buana Primacoal tidak pernah memungut biaya apa pun selama proses rekrutmen.' }}
                        </p>
                    </div>
                </div>

                <!-- Right Application Form Card -->
                <div class="lg:col-span-7 rounded-3xl bg-white border border-slate-200 p-7 sm:p-9 shadow-xl">
                    <h3 class="text-xl sm:text-2xl font-extrabold text-[#0B1526]">
                        {{ $isEn ? 'Candidate Application Form' : 'Formulir Lamaran Kandidat' }}
                    </h3>
                    <p class="mt-1 text-xs sm:text-sm text-slate-500">
                        {{ $isEn ? 'Fill in accurate contact information so our HR team can reach you promptly.' : 'Pastikan nomor WhatsApp dan email aktif agar tim HRD mudah menghubungi Anda.' }}
                    </p>

                    @if(session('career_success'))
                        <div class="mt-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                            <span>{{ session('career_success') }}</span>
                        </div>
                    @endif

                    @if($errors->hasAny(['full_name', 'phone', 'email', 'experience_summary', 'cv', 'career_id', 'position_title']))
                        <div class="mt-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm space-y-1">
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach(collect($errors->getMessages())->only(['full_name', 'phone', 'email', 'experience_summary', 'cv', 'career_id', 'position_title'])->flatten() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('careers.apply') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                {{ $isEn ? 'Position Applied For' : 'Posisi yang Dilamar' }} *
                            </label>
                            @if($allCareers->isNotEmpty())
                            <select name="career_id" x-model="selectedCareerId"
                                    class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <option value="">{{ $isEn ? '-- General Application / Open Talent --' : '-- Lamaran Umum / Talenta Terbuka --' }}</option>
                                @foreach($allCareers as $opt)
                                    <option value="{{ $opt->id }}">{{ ab_tr($opt->title) }} — {{ ab_tr($opt->location) }}</option>
                                @endforeach
                            </select>
                            @endif
                            <input type="text" name="position_title" x-show="!selectedCareerId" x-cloak
                                   :disabled="!!selectedCareerId" :required="!selectedCareerId" maxlength="150"
                                   value="{{ old('position_title') }}"
                                   aria-label="{{ $isEn ? 'Position name' : 'Nama posisi' }}"
                                   placeholder="{{ $isEn ? 'Enter the position you are applying for' : 'Ketik posisi yang ingin dilamar' }}"
                                   class="mt-2 w-full px-4 py-3 rounded-xl bg-white border border-slate-300 text-sm text-slate-800">
                        </div>

                        @foreach($allCareers as $position)
                            @if($position->application_documents)
                                <div x-cloak x-show="String(selectedCareerId) === '{{ $position->id }}'">
                                    @include('frontend.sections.career-documents', ['documents' => $position->application_documents])
                                </div>
                            @endif
                        @endforeach

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    {{ __('ui.form.full_name') }} *
                                </label>
                                <input type="text" name="full_name" required value="{{ old('full_name') }}"
                                       placeholder="{{ __('ui.form.full_name_placeholder') }}"
                                       class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    {{ __('ui.form.phone') }} *
                                </label>
                                <input type="text" name="phone" required value="{{ old('phone') }}"
                                       placeholder="{{ __('ui.form.phone_placeholder') }}"
                                       class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    Email *
                                </label>
                                <input type="email" name="email" required value="{{ old('email') }}"
                                       placeholder="{{ __('ui.form.email_placeholder') }}"
                                       class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                    {{ $isEn ? 'Current City / Domicile' : 'Domisili Saat Ini' }}
                                </label>
                                <input type="text" name="domicile" value="{{ old('domicile') }}"
                                       placeholder="{{ $isEn ? 'Example: Timika, Mimika' : 'Contoh: Kuala Kencana, Timika' }}"
                                       class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                {{ $isEn ? 'Experience, Certifications & Key Skills' : 'Ringkasan Pengalaman, Sertifikat & Keahlian' }} *
                            </label>
                            <textarea name="experience_summary" rows="4" required
                                      placeholder="{{ $isEn ? 'Briefly describe your previous projects, certifications (AK3U/ASME/SBU), and availability...' : 'Tuliskan ringkasan pengalaman proyek, sertifikasi yang dimiliki (Ahli K3/ASME/dll), dan kesiapan bergabung...' }}"
                                      class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('experience_summary') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                {{ $isEn ? 'Upload CV / Resume (PDF, DOC, DOCX - Max 10 MB)' : 'Unggah CV / Daftar Riwayat Hidup (PDF, DOC, DOCX - Maks. 10 MB)' }}
                            </label>
                            <input type="file" name="cv" accept=".pdf,.doc,.docx"
                                   class="block w-full text-xs text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100 border border-dashed border-slate-300 rounded-xl p-2 bg-[#F8FAFC]">
                        </div>

                        <button type="submit"
                                class="ab-touchable w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-500 hover:to-green-500 text-white font-extrabold text-sm shadow-lg shadow-emerald-950/20 transition-all cursor-pointer">
                            {{ $isEn ? 'Submit Job Application →' : 'Kirim Lamaran Kerja →' }}
                        </button>
                    </form>
                </div>
            </div>
            </div>
        </section>
    </div>
@endsection
