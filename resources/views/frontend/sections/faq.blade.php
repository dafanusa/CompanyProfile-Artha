@php
    $faqHelpTitle = ab_tr($settings['faq_help_title'] ?? 'Ada Pertanyaan Khusus?');
    $faqHelpDesc = ab_tr($settings['faq_help_description'] ?? 'Konsultasikan kebutuhan tender, jadwal mobilisasi, atau spesifikasi teknis langsung dengan tim operasional kami.');
    $waRaw = $settings['contact_whatsapp_raw'] ?? '6281342789071';
@endphp

<!-- 12. SECTION FAQ (Tanya Jawab Umum) -->
<section id="faq" class="py-20 bg-white" x-data="{ openIndex: 0 }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:items-stretch">
            <!-- Left Header & Help Box -->
            <div class="lg:col-span-4 flex flex-col justify-between gap-6">
                <div>
                    <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">{{ __('ui.sections.faq') }}</span>
                    <h2 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                        {{ __('ui.sections.faq_title') }}
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-slate-600 leading-relaxed">
                        {{ __('ui.sections.faq_subtitle') }}
                    </p>
                </div>

                <!-- Kotak Bantuan Khusus (Clean Light Emerald-White) -->
                <div class="flex-1 flex flex-col justify-between rounded-2xl bg-emerald-50/70 border border-emerald-200 hover:border-emerald-400 hover:bg-emerald-50 text-[#0B1526] p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-white border border-emerald-200 text-[10px] font-bold uppercase tracking-wider text-emerald-700 mb-3">
                            Help Desk Operasional
                        </span>
                        <h3 class="text-lg font-extrabold text-[#0B1526]">{{ $faqHelpTitle }}</h3>
                        <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed">
                            {{ $faqHelpDesc }}
                        </p>
                    </div>
                    <div class="pt-5">
                        <a href="https://wa.me/{{ $waRaw }}?text={{ urlencode('Halo PT Artha Buana Primacoal, saya ingin berkonsultasi mengenai proyek konstruksi.') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm hover:shadow-md hover:-translate-y-0.5 active:scale-95 transition-all duration-200">
                            <span>{{ __('ui.buttons.contact_help_desk') }}</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Right Accordion -->
            <div class="lg:col-span-8 flex flex-col justify-between gap-3.5">
                @foreach($faqs as $index => $faq)
                    <div class="rounded-2xl border transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md active:scale-[0.992]"
                         :class="openIndex === {{ $index }} ? 'border-emerald-400 bg-[#F8FAFC] shadow-md' : 'border-slate-200 bg-white hover:border-emerald-300'">
                        <button type="button"
                                @click="openIndex = (openIndex === {{ $index }} ? null : {{ $index }})"
                                class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 cursor-pointer">
                            <div>
                                @if($faq->category)
                                    <span class="block text-[10px] font-bold uppercase tracking-widest text-emerald-600 mb-1">
                                        {{ ab_tr($faq->category) }}
                                    </span>
                                @endif
                                <span class="text-sm sm:text-base font-extrabold text-slate-900">
                                    {{ ab_tr($faq->question) }}
                                </span>
                            </div>
                            <span class="w-8 h-8 rounded-xl border flex items-center justify-center shrink-0 transition-all duration-300"
                                  :class="openIndex === {{ $index }} ? 'rotate-180 bg-emerald-100 text-emerald-700 border-emerald-300 shadow-2xs scale-105' : 'bg-slate-100 text-slate-700 border-transparent'">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </span>
                        </button>

                        <div x-show="openIndex === {{ $index }}"
                             x-transition:enter="transition ease-out duration-250"
                             x-transition:enter-start="opacity-0 -translate-y-1"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-1"
                             x-cloak
                             class="px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-200/70 pt-4">
                            {{ ab_tr($faq->answer) }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
