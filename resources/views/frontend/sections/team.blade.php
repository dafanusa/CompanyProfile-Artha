<!-- 9. SECTION STRUKTUR ORGANISASI -->
<section id="struktur-organisasi" class="py-20 bg-[#F8FAFC] border-y border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">{{ __('ui.sections.team_eyebrow') }}</span>
            <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                {{ __('ui.sections.team_title') }}
            </h2>
            <p class="mt-3 text-sm sm:text-base text-slate-600">
                {{ __('ui.sections.team_subtitle') }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-7">
            @foreach($teamMembers as $member)
                <div class="group rounded-2xl bg-white border border-slate-200 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                    <div class="aspect-[3/4] bg-[#0B1526] overflow-hidden relative">
                        <img src="{{ asset($member->photo ?: 'images/team/director-1.svg') }}"
                             alt="{{ $member->name }}"
                             class="w-full h-full object-cover object-top group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="px-5 py-6 text-center flex-1 flex flex-col justify-start">
                        <h3 class="text-sm sm:text-base font-extrabold uppercase tracking-wide text-slate-900 leading-snug">
                            {{ $member->name }}
                        </h3>
                        <p class="mt-1.5 text-xs font-bold uppercase tracking-wider text-emerald-600 leading-relaxed">
                            {{ ab_tr($member->position) }}
                        </p>
                        @if($member->bio)
                            <p class="mt-2.5 text-xs text-slate-500 leading-relaxed line-clamp-3">
                                {{ ab_tr($member->bio) }}
                            </p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
