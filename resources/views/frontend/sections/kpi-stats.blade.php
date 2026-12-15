@php
    $kpiStats = is_array($settings['kpi_stats'] ?? null)
        ? $settings['kpi_stats']
        : [
            ['value' => '12+', 'label' => 'Tahun Pengalaman', 'sublabel' => 'Sejak 2014 di Timika, Papua Tengah'],
            ['value' => '45+', 'label' => 'Proyek Selesai', 'sublabel' => 'Sipil, Baja, Elektrikal & MEP'],
            ['value' => '500K+', 'label' => 'Jam Kerja Aman', 'sublabel' => 'Komitmen Zero LTI / Zero Accident'],
            ['value' => '100%', 'label' => 'Tim Tersertifikasi', 'sublabel' => 'ASME IX, SBU LPJK & Ahli K3'],
        ];
    $comproPdf = $settings['company_profile_pdf'] ?? 'docs/company-profile-pt-artha-buana-primacoal.pdf';
    $overlapTop = request()->routeIs('profile.*');
    $isEn = app()->getLocale() === 'en';
@endphp

<!-- STATISTIK KINERJA EPC & DOKUMEN / KONSULTASI -->
<section class="{{ $overlapTop ? 'relative bg-[#F8FAFC] pb-12 sm:pb-16' : 'py-14 bg-[#F8FAFC] border-y border-slate-200' }}">
    <div class="{{ $overlapTop ? 'relative z-20 -mt-16 sm:-mt-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8' }}">
        @unless($overlapTop)
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 mb-6">
                <div>
                    <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">{{ __('ui.sections.kpi_eyebrow') }}</span>
                    <h2 class="mt-1 text-xl sm:text-2xl font-extrabold tracking-tight text-[#0B1526]">
                        {{ __('ui.sections.kpi_title') }}
                    </h2>
                </div>
            </div>
        @endunless
        <div class="{{ $overlapTop ? 'rounded-3xl bg-white/95 backdrop-blur-xl text-slate-900 shadow-2xl shadow-[#0B1526]/12 border border-slate-200/90 overflow-hidden' : 'rounded-2xl bg-white text-slate-900 p-5 sm:p-7 shadow-xl shadow-slate-900/5 border border-slate-200' }}">
            @if($overlapTop)
                <div class="h-1.5 w-full bg-gradient-to-r from-[#0B1526] via-emerald-500 to-teal-400"></div>
            @endif
            <div class="{{ $overlapTop ? 'p-5 sm:p-7 lg:p-8' : '' }}">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 sm:gap-5 items-stretch">
                    @foreach(array_slice($kpiStats, 0, 4) as $idx => $stat)
                        <div class="group rounded-2xl {{ $overlapTop ? 'bg-gradient-to-br from-slate-50 to-white p-5 sm:p-6 hover:border-emerald-300 hover:shadow-lg hover:-translate-y-1 transition-all duration-300' : 'bg-[#F8FAFC] p-4' }} border border-slate-200/90 flex flex-col justify-between gap-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="kpi-counter-value {{ $overlapTop ? 'text-3xl sm:text-4xl font-black' : 'text-2xl sm:text-3xl font-extrabold' }} text-emerald-600 tracking-tight leading-none">
                                    {{ $stat['value'] ?? '' }}
                                </div>

                                <!-- Micro-SVG Visual Indicator -->
                                @if($idx === 0)
                                    <svg class="w-10 h-6 text-emerald-500 shrink-0 group-hover:scale-110 transition-transform" viewBox="0 0 40 24" fill="none">
                                        <rect x="2" y="15" width="5" height="7" rx="1.5" fill="currentColor" fill-opacity="0.35"/>
                                        <rect x="10" y="11" width="5" height="11" rx="1.5" fill="currentColor" fill-opacity="0.55"/>
                                        <rect x="18" y="7" width="5" height="15" rx="1.5" fill="currentColor" fill-opacity="0.75"/>
                                        <rect x="26" y="3" width="5" height="19" rx="1.5" fill="currentColor"/>
                                    </svg>
                                @elseif($idx === 1)
                                    <svg class="w-10 h-6 text-emerald-500 shrink-0 group-hover:scale-110 transition-transform" viewBox="0 0 40 24" fill="none">
                                        <path d="M2 18 L11 13 L19 15 L29 6 L37 4" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="37" cy="4" r="2.5" fill="currentColor"/>
                                    </svg>
                                @elseif($idx === 2)
                                    <svg class="w-10 h-6 text-emerald-500 shrink-0 group-hover:scale-110 transition-transform" viewBox="0 0 40 24" fill="none">
                                        <path d="M2 15 Q10 15 15 10 T28 7 T38 3" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                                        <path d="M2 21 H38" stroke="#CBD5E1" stroke-width="1.5" stroke-dasharray="3 3"/>
                                    </svg>
                                @else
                                    <svg class="w-7 h-7 text-emerald-500 shrink-0 group-hover:scale-110 transition-transform" viewBox="0 0 28 28">
                                        <circle cx="14" cy="14" r="10.5" fill="none" stroke="#E2E8F0" stroke-width="3"/>
                                        <circle cx="14" cy="14" r="10.5" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="66" stroke-linecap="round"/>
                                    </svg>
                                @endif
                            </div>

                            <div>
                                <div class="text-xs sm:text-sm font-extrabold text-[#0B1526]">{{ ab_tr($stat['label'] ?? '') }}</div>
                                <div class="text-[11px] text-slate-500 mt-1 leading-snug">{{ ab_tr($stat['sublabel'] ?? '') }}</div>
                            </div>
                        </div>
                    @endforeach

                    <div class="sm:col-span-2 lg:col-span-1 flex items-center">
                        @if($overlapTop)
                            <a href="{{ route('contact.index') }}"
                               class="w-full h-full min-h-[96px] rounded-2xl bg-gradient-to-br from-[#0B1526] to-[#13223B] hover:from-emerald-600 hover:to-teal-600 text-white px-5 py-4 flex flex-col items-center justify-center gap-1.5 text-center shadow-lg transition-all duration-300 hover:-translate-y-1 group">
                                <span class="w-9 h-9 rounded-xl bg-emerald-500/20 group-hover:bg-white/20 flex items-center justify-center text-emerald-400 group-hover:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                                    </svg>
                                </span>
                                <span class="text-xs sm:text-sm font-extrabold leading-tight">{{ $isEn ? 'Project Consultation' : 'Konsultasi Proyek' }}</span>
                                <span class="text-[11px] text-slate-300 group-hover:text-emerald-50">{{ $isEn ? 'Request Official Quote →' : 'Ajukan Penawaran →' }}</span>
                            </a>
                        @elseif($comproPdf)
                            <a href="{{ asset($comproPdf) }}" target="_blank" rel="noopener"
                               class="w-full h-full min-h-[76px] rounded-xl bg-[#0B1526] hover:bg-emerald-600 text-white px-4 py-3.5 flex flex-col items-center justify-center gap-1.5 text-center shadow-sm transition-colors group">
                                <svg class="w-5 h-5 text-emerald-400 group-hover:text-white shrink-0 transition-colors" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                <span class="text-xs font-extrabold leading-tight">Company Profile (PDF)</span>
                                <span class="text-[10px] text-slate-300 group-hover:text-emerald-50">Unduh Dokumen Resmi</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
