@php
    $ctaTitle = ab_tr($settings['services_cta_title'] ?? 'Mencari Konsultasi Kustom atau Tipe Kerja Lainnya?');
    $ctaSubtitle = ab_tr($settings['services_cta_subtitle'] ?? 'Tim engineering dan estimator kami siap menyusun studi kelayakan, RAB, dan jadwal eksekusi sesuai spesifikasi teknis proyek Anda.');
    $ctaButton = ab_tr($settings['services_cta_button'] ?? 'Hubungi Estimator Kami');
@endphp

<!-- 6. SECTION BIDANG PELAYANAN SPESIALIS -->
<section id="layanan-spesialis" class="py-20 bg-[#F8FAFC] border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">{{ __('ui.sections.specialist_services') }}</span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                {{ __('ui.sections.services_section_title') }}
            </h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600">
                {{ __('ui.sections.services_section_subtitle') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($services as $service)
                <article class="group rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <div class="relative h-48 bg-[#0B1526] overflow-hidden">
                        <img src="{{ asset($service->image ?: 'images/services/steel-structure.svg') }}"
                             alt="{{ ab_tr($service->title) }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0B1526]/80 via-transparent to-transparent"></div>
                        <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between">
                            @if($service->category_label)
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[10px] font-bold uppercase tracking-wider">
                                    {{ ab_tr($service->category_label) }}
                                </span>
                            @endif
                            <span class="w-9 h-9 rounded-xl bg-white/95 text-[#0B1526] flex items-center justify-center shadow">
                                <x-icon :name="$service->icon ?? 'wrench-screwdriver'" class="w-5 h-5 text-emerald-600" />
                            </span>
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-extrabold text-slate-900 group-hover:text-emerald-600 transition-colors">
                                {{ ab_tr($service->title) }}
                            </h3>
                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed line-clamp-3">
                                {{ ab_tr($service->short_description) }}
                            </p>
                        </div>

                        <div class="mt-5 pt-4 border-t border-slate-100">
                            <a href="{{ route('services.show', $service) }}"
                               class="inline-flex items-center gap-2 text-sm font-bold text-[#0B1526] hover:text-emerald-600 transition-colors">
                                <span>{{ __('ui.buttons.learn_more') }}</span>
                                <span aria-hidden="true" class="group-hover:translate-x-1 transition-transform">→</span>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

@include('frontend.sections.menu-video-banner')

<!-- Horizontal CTA Banner (Clean Light Emerald-White) -->
<section class="py-14 sm:py-16 bg-[#F8FAFC] border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-gradient-to-r from-emerald-50 via-white to-slate-50 border border-emerald-200 p-7 sm:p-10 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-2xl">
                <span class="text-xs uppercase tracking-widest font-bold text-emerald-700">{{ __('ui.sections.services_cta_eyebrow') }}</span>
                <h3 class="mt-1.5 text-xl sm:text-2xl font-extrabold tracking-tight text-[#0B1526]">
                    {{ $ctaTitle }}
                </h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    {{ $ctaSubtitle }}
                </p>
            </div>
            <div class="shrink-0">
                <a href="{{ route('contact.index') }}"
                   class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm shadow-md transition-all hover:-translate-y-0.5">
                    <span>{{ $ctaButton }}</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>
