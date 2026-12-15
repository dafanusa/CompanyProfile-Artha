<!-- 11. SECTION TESTIMONI REKANAN (HORIZONTAL SCROLLABLE CAROUSEL) -->
@if(isset($testimonials) && $testimonials->count() > 0)
    <section class="py-20 sm:py-24 bg-gradient-to-br from-[#063A24] via-[#07241E] to-[#0B1526] text-white overflow-hidden"
             x-data="{
                activeIdx: 0,
                total: {{ $testimonials->count() }},
                goTo(idx) {
                    const track = this.$refs.track;
                    if (!track || !track.children[idx]) return;
                    this.activeIdx = idx;
                    track.scrollTo({
                        left: track.children[idx].offsetLeft - track.offsetLeft,
                        behavior: 'smooth'
                    });
                },
                prev() {
                    this.goTo(this.activeIdx > 0 ? this.activeIdx - 1 : this.total - 1);
                },
                next() {
                    this.goTo(this.activeIdx < this.total - 1 ? this.activeIdx + 1 : 0);
                },
                syncOnScroll() {
                    const track = this.$refs.track;
                    if (!track || track.clientWidth === 0) return;
                    const idx = Math.round(track.scrollLeft / track.clientWidth);
                    if (idx >= 0 && idx < this.total) {
                        this.activeIdx = idx;
                    }
                }
             }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-xs uppercase tracking-widest font-bold text-emerald-400">{{ __('ui.sections.testimonials') }}</span>
                <h2 class="mt-2.5 text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                    {{ __('ui.sections.testimonials_title') }}
                </h2>
                <p class="mt-3 text-sm sm:text-base text-slate-300/90 leading-relaxed">
                    {{ __('ui.sections.testimonials_subtitle') }}
                </p>
            </div>

            <div class="relative max-w-4xl mx-auto">
                <!-- Tombol Navigasi Kiri & Kanan (Desktop) -->
                @if($testimonials->count() > 1)
                    <button type="button"
                            @click="prev()"
                            aria-label="Testimoni sebelumnya"
                            class="hidden md:flex absolute -left-14 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white/10 hover:bg-emerald-500 text-white border border-white/15 items-center justify-center shadow-lg transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                        </svg>
                    </button>
                    <button type="button"
                            @click="next()"
                            aria-label="Testimoni berikutnya"
                            class="hidden md:flex absolute -right-14 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white/10 hover:bg-emerald-500 text-white border border-white/15 items-center justify-center shadow-lg transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                        </svg>
                    </button>
                @endif

                <!-- Track Horizontal Scroll / Swipe -->
                <div x-ref="track"
                     @scroll.passive="syncOnScroll()"
                     style="scrollbar-width: none; -ms-overflow-style: none;"
                     class="flex overflow-x-auto snap-x snap-mandatory scroll-smooth [&::-webkit-scrollbar]:hidden rounded-2xl">
                    @foreach($testimonials as $testimonial)
                        <div class="w-full shrink-0 snap-center px-0.5">
                            <figure class="h-full rounded-2xl bg-[#0D1A2D] border border-white/10 p-7 sm:p-11 shadow-2xl flex flex-col justify-between">
                                <div>
                                    <div class="flex items-start justify-between gap-4">
                                        <!-- 5 Bintang Emas -->
                                        <div class="flex items-center gap-1.5 text-amber-400">
                                            @for($i = 0; $i < ($testimonial->rating ?? 5); $i++)
                                                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                            @endfor
                                        </div>

                                        <!-- Ikon Tanda Petik Outline di Pojok Kanan -->
                                        <svg class="w-11 h-11 text-slate-600/35 shrink-0" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 14h9v11c0 5-3 8.5-8 10l-1.5-3.5c3-.9 4.5-2.8 4.8-5.5H10V14Zm18 0h9v11c0 5-3 8.5-8 10l-1.5-3.5c3-.9 4.5-2.8 4.8-5.5H28V14Z" />
                                        </svg>
                                    </div>

                                    <blockquote class="mt-6 text-base sm:text-xl italic text-slate-100 leading-relaxed">
                                        “{{ ab_tr($testimonial->quote) }}”
                                    </blockquote>
                                </div>

                                <figcaption class="mt-8 pt-6 border-t border-white/10">
                                    <div class="text-base font-extrabold text-white">{{ $testimonial->client_name }}</div>
                                    <div class="mt-1 text-xs font-extrabold uppercase tracking-wider leading-relaxed">
                                        <span class="text-emerald-400">{{ ab_tr($testimonial->client_position) }}</span>
                                        <span class="text-slate-500 mx-1.5">—</span>
                                        <span class="text-slate-200">{{ $testimonial->company_name }}</span>
                                    </div>
                                </figcaption>
                            </figure>
                        </div>
                    @endforeach
                </div>

                <!-- Indikator Pill Horizontal -->
                @if($testimonials->count() > 1)
                    <div class="mt-7 flex items-center justify-center gap-2.5">
                        @foreach($testimonials as $idx => $t)
                            <button type="button"
                                    @click="goTo({{ $idx }})"
                                    aria-label="Pilih testimoni {{ $idx + 1 }}"
                                    :class="activeIdx === {{ $idx }} ? 'w-9 bg-emerald-400 shadow-sm shadow-emerald-400/50' : 'w-2.5 bg-slate-500/60 hover:bg-slate-400'"
                                    class="h-2 rounded-full transition-all duration-300 cursor-pointer"></button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
