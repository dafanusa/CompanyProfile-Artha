@php
    $featuredPartners = $clientPartners->filter(fn ($p) => !empty($p->divisions))->values();
    $standardPartners = $clientPartners->filter(fn ($p) => empty($p->divisions))->values();
    $standardCols = match ($standardPartners->count()) {
        1 => 'grid-cols-1 max-w-md mx-auto',
        2 => 'grid-cols-1 sm:grid-cols-2 max-w-3xl mx-auto',
        3 => 'grid-cols-1 sm:grid-cols-3',
        4 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-4',
        5 => 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-5',
        default => 'grid-cols-2 sm:grid-cols-3 lg:grid-cols-6',
    };
    $getPartnerBadge = function (string $name): string {
        if (preg_match('/\(([A-Z]{2,6})\)/', $name, $m)) {
            return $m[1];
        }
        $words = array_values(array_filter(
            preg_split('/[\s.]+/', trim($name)),
            fn (string $w): bool => $w !== '' && !in_array(strtoupper($w), ['PT', 'CV', 'UD', 'DAN', 'AND'], true)
        ));
        return collect($words)->map(fn (string $w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    };
@endphp

@if($featuredPartners->isNotEmpty())
    <div class="space-y-4 mb-4">
        @foreach($featuredPartners as $partner)
            <div class="rounded-2xl bg-white border border-slate-200 p-5 sm:p-6 shadow-sm hover:border-emerald-300 transition-all">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-center">
                    <div class="lg:col-span-4 flex items-center gap-3.5">
                        @if($partner->logo)
                            <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="h-12 w-auto max-w-[110px] object-contain shrink-0">
                        @else
                            <div class="min-w-12 h-12 px-3 rounded-xl bg-[#0B1526] text-emerald-400 font-extrabold text-sm flex items-center justify-center shrink-0">
                                {{ $getPartnerBadge($partner->name) }}
                            </div>
                        @endif
                        <div class="min-w-0">
                            <div class="text-sm sm:text-base font-extrabold text-[#0B1526] leading-snug">{{ $partner->name }}</div>
                            @if($partner->sector)
                                <div class="text-xs text-slate-500 mt-0.5">{{ ab_tr($partner->sector) }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach($partner->divisions as $division)
                            <div class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200/80 text-xs font-semibold text-slate-700">
                                <span class="w-2 h-2 rounded-full bg-emerald-500 shrink-0"></span>
                                <span class="leading-snug">{{ ab_tr($division) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif

@if($standardPartners->isNotEmpty())
    <div class="grid {{ $standardCols }} gap-4">
        @foreach($standardPartners as $partner)
            <div class="group rounded-2xl bg-white border border-slate-200 p-4 sm:p-5 flex flex-col items-center text-center shadow-sm hover:border-emerald-400 hover:shadow-md hover:-translate-y-0.5 transition-all duration-300 h-full">
                <!-- Uniform Top Logo / Emblem Frame -->
                <div class="h-20 w-full rounded-xl bg-slate-50/70 border border-slate-100 flex items-center justify-center p-2.5 mb-3.5 group-hover:bg-white transition-colors">
                    @if($partner->logo)
                        <img src="{{ asset($partner->logo) }}"
                             alt="{{ $partner->name }}"
                             class="max-h-14 max-w-[155px] w-auto h-auto object-contain">
                    @else
                        <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#0B1526] text-white shadow-xs">
                            <span class="w-6 h-6 rounded-lg bg-emerald-500/20 border border-emerald-400/30 text-emerald-400 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z" /></svg>
                            </span>
                            <span class="text-xs font-extrabold tracking-wider text-emerald-300">{{ $getPartnerBadge($partner->name) }}</span>
                        </div>
                    @endif
                </div>

                <!-- Partner Name -->
                <div class="flex-1 flex items-center justify-center">
                    <div class="text-xs sm:text-[13px] font-extrabold text-[#0B1526] leading-snug">
                        {{ $partner->name }}
                    </div>
                </div>

                <!-- Sector Footer -->
                @if($partner->sector)
                    <div class="mt-3 pt-2.5 border-t border-slate-100 w-full text-[11px] font-medium text-slate-500 leading-snug">
                        {{ ab_tr($partner->sector) }}
                    </div>
                @endif
            </div>
        @endforeach
    </div>
@endif
