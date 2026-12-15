@php
    $equipments = is_array($settings['workshop_equipments'] ?? null)
        ? $settings['workshop_equipments']
        : [];
@endphp

<!-- MITRA KLIEN & KAPABILITAS WORKSHOP / PERALATAN -->
<section class="py-16 bg-[#F8FAFC] border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Kapabilitas Workshop & Peralatan -->
        @if(count($equipments) > 0)
            <div>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-7">
                    <div>
                        <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">{{ __('ui.sections.resource_capability') }}</span>
                        <h2 class="mt-1.5 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                            {{ __('ui.sections.workshop_title') }}
                        </h2>
                    </div>
                    <div class="flex flex-wrap items-center gap-4">
                        <a href="{{ route('equipments.index') }}" class="text-sm font-bold text-emerald-700 hover:text-emerald-800">
                            {{ __('ui.buttons.see_all_equipment') }} →
                        </a>
                        @if(request()->routeIs('home'))
                            <a href="{{ route('profile.index') }}" class="text-sm font-bold text-slate-700 hover:text-[#0B1526]">
                                {{ __('ui.buttons.see_full_profile') }} →
                            </a>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach($equipments as $eq)
                        <div class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm hover:shadow-md hover:border-emerald-300 transition-all">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center mb-3">
                                <x-icon name="wrench-screwdriver" class="w-5 h-5" />
                            </div>
                            <h3 class="text-sm font-extrabold text-slate-900">{{ ab_tr($eq['name'] ?? '') }}</h3>
                            <p class="mt-1.5 text-xs text-slate-600 leading-relaxed">{{ ab_tr($eq['capacity'] ?? '') }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Strip Mitra Klien -->
        @if(isset($clientPartners) && $clientPartners->count() > 0)
            <div class="pt-8 border-t border-slate-200">
                <div class="text-center mb-6">
                    <span class="text-xs uppercase tracking-widest font-bold text-slate-500">{{ __('ui.sections.trusted_clients') }}</span>
                </div>
                @include('frontend.sections._partners-grid')
            </div>
        @endif
    </div>
</section>
