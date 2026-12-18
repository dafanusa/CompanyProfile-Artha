<!-- PREVIEW KATALOG ALAT BERAT & WORKSHOP (CLEAN WHITE SECTION) -->
@if(isset($equipments) && $equipments->count() > 0)
    <section class="py-20 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div class="max-w-2xl">
                    <span class="text-xs uppercase tracking-widest font-bold text-emerald-600">{{ __('ui.sections.equipment_eyebrow') }}</span>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-[#0B1526]">
                        {{ __('ui.sections.equipment_title') }}
                    </h2>
                    <p class="mt-2.5 text-sm sm:text-base text-slate-600 leading-relaxed">
                        {{ __('ui.sections.equipment_subtitle') }}
                    </p>
                </div>

                <a href="{{ route('equipments.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#0B1526] hover:bg-emerald-600 text-white text-sm font-bold shadow-sm transition-colors shrink-0 self-start md:self-auto">
                    <span>{{ __('ui.buttons.see_all_equipment') }}</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-7">
                @foreach($equipments as $eq)
                    <article class="group rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:border-emerald-300 hover:-translate-y-1 transition-all duration-300 flex flex-col">
                        <div class="relative h-48 bg-[#0B1526] overflow-hidden">
                            <img src="{{ asset($eq->image ?: 'images/equipments/mobile-crane.svg') }}"
                                 alt="{{ ab_tr($eq->name) }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded-lg bg-[#0B1526]/90 border border-slate-700 text-emerald-400 text-[10px] font-bold uppercase tracking-wider">
                                    {{ ab_tr($eq->category) }}
                                </span>
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[10px] font-bold">
                                    {{ $eq->quantity }} {{ __('ui.labels.unit') }}
                                </span>
                            </div>
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-lg font-extrabold text-[#0B1526] group-hover:text-emerald-600 transition-colors">
                                    {{ ab_tr($eq->name) }}
                                </h3>
                                <p class="mt-1.5 text-xs font-bold text-emerald-700">{{ ab_tr($eq->capacity_spec) }}</p>
                                @if($eq->description)
                                    <p class="mt-2.5 text-sm text-slate-600 line-clamp-2 leading-relaxed">{{ ab_tr($eq->description) }}</p>
                                @endif
                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-700">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                    {{ ab_tr($eq->condition_status) }}
                                </span>
                                <a href="{{ route('equipments.index') }}" class="font-bold text-[#0B1526] hover:text-emerald-600">
                                    {{ __('ui.buttons.specs') }} →
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endif
