@php
    $k3Badge = ab_tr($settings['k3l_badge'] ?? 'KOMITMEN K3');
    $k3Title = ab_tr($settings['k3l_title'] ?? 'Keselamatan Kerja Adalah Prioritas Tanpa Kompromi');
    $k3Desc = ab_tr($settings['k3l_description'] ?? 'Kami membangun budaya kerja preventif melalui evaluasi risiko harian (JSA) dan inspeksi berkala.');
    $k3Quote = ab_tr($settings['k3l_quote'] ?? 'Menolak Kerja Jika Tidak Aman');
    $k3Subtext = ab_tr($settings['k3l_quote_subtext'] ?? 'Stop Work Authority — Setiap pekerja berhak dan wajib menghentikan pekerjaan saat ditemukan kondisi tidak aman.');
@endphp

<!-- 7. SECTION KOMITMEN K3L (CLEAN WHITE & SOFT SLATE) -->
<section id="komitmen-k3l" class="py-16 sm:py-20 bg-white text-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-12">
            <div class="lg:col-span-7">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-xs uppercase tracking-widest font-bold text-emerald-700">
                    {{ $k3Badge }}
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0B1526]">
                    {{ $k3Title }}
                </h2>
                <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed max-w-2xl">
                    {{ $k3Desc }}
                </p>
            </div>

            <!-- Highlight Prinsip Keselamatan -->
            <div class="lg:col-span-5">
                <div class="rounded-2xl bg-[#F8FAFC] border border-emerald-200 p-6 sm:p-7 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1.5 h-full bg-emerald-600"></div>
                    <div class="text-xs uppercase tracking-widest font-bold text-emerald-700 mb-2">{{ __('ui.sections.k3l_principle') }}</div>
                    <blockquote class="text-xl sm:text-2xl font-extrabold text-[#0B1526] tracking-tight">
                        “{{ $k3Quote }}”
                    </blockquote>
                    <p class="mt-2.5 text-xs sm:text-sm text-slate-600 leading-relaxed">
                        {{ $k3Subtext }}
                    </p>
                </div>
            </div>
        </div>

        <!-- 3 Kartu Dokumentasi K3 -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
            @foreach($hseActivities as $activity)
                <article class="rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-emerald-300 hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <div class="relative h-52 bg-[#0B1526] overflow-hidden">
                        <img src="{{ asset($activity->image ?: 'images/hse/fire-drill.svg') }}"
                             alt="{{ ab_tr($activity->title) }}"
                             class="w-full h-full object-cover">
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold uppercase tracking-wider shadow">
                                <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                {{ ab_tr($activity->badge_label) }}
                            </span>
                        </div>
                    </div>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-lg font-extrabold text-[#0B1526]">{{ ab_tr($activity->title) }}</h3>
                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">{{ ab_tr($activity->description) }}</p>
                        </div>
                        @if($activity->location)
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center gap-2 text-xs text-slate-500 font-medium">
                                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span>{{ ab_tr($activity->location) }}</span>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
