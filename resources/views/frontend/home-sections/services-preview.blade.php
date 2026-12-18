<!-- PREVIEW 3 LAYANAN SPESIALIS UNGGULAN -->
<section class="py-20 bg-[#F8FAFC] border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">{{ __('ui.sections.specialist_services') }}</span>
                <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                    {{ __('ui.sections.services_home_title') }}
                </h2>
                <p class="mt-2.5 text-sm sm:text-base text-slate-600">
                    {{ __('ui.sections.services_home_subtitle') }}
                </p>
            </div>
            <a href="{{ route('services.index') }}"
               class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#0B1526] hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition-colors shrink-0 self-start md:self-auto">
                <span>{{ __('ui.buttons.see_all_services', ['count' => $totalServicesCount]) }}</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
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
