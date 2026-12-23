@php
    $phone = $settings['contact_phone'] ?? '+62 821-4898-6990';
    $waRaw = $settings['contact_whatsapp_raw'] ?? '6282148986990';
    $email = $settings['contact_email'] ?? 'arthabuana.timika@gmail.com';
    $waHref = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $waRaw);
    $isEn = app()->getLocale() === 'en';
@endphp

<!-- CTA PENAWARAN AKHIR (PREMIUM DEEP NAVY & EMERALD ARCHITECTURAL CARD) -->
<section class="py-16 sm:py-20 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl bg-gradient-to-br from-[#0B1526] via-[#0F1E36] to-[#083024] text-white p-7 sm:p-11 lg:p-14 shadow-2xl border border-emerald-500/20 overflow-hidden">
            <!-- Subtle Architectural Grid & Ambient Glows -->
            <div class="pointer-events-none absolute inset-0 opacity-15"
                 style="background-image: linear-gradient(to right, rgba(255,255,255,0.12) 1px, transparent 1px), linear-gradient(to bottom, rgba(255,255,255,0.12) 1px, transparent 1px); background-size: 48px 48px;"></div>
            <div class="pointer-events-none absolute -top-24 -right-16 w-96 h-96 rounded-full bg-emerald-500/20 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/4 w-80 h-80 rounded-full bg-sky-500/10 blur-3xl"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <!-- Left Copy & Trust Pills -->
                <div class="lg:col-span-7 space-y-5">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/35 text-[11px] uppercase tracking-widest font-extrabold text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        {{ __('ui.sections.cta_eyebrow') }}
                    </span>

                    <h2 class="text-2xl sm:text-4xl lg:text-[40px] font-extrabold tracking-tight leading-[1.15] text-white">
                        {{ __('ui.sections.cta_title') }}
                    </h2>

                    <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl">
                        {{ __('ui.sections.cta_subtitle') }}
                    </p>

                    <div class="pt-2 flex flex-wrap gap-2.5 text-xs font-semibold text-slate-200">
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 backdrop-blur-xs">
                            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                            </svg>
                            {{ $isEn ? 'Free Technical Survey & BoQ Review' : 'Survei & Review BoQ Gratis' }}
                        </span>
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 backdrop-blur-xs">
                            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            {{ $isEn ? 'Fast Estimator Response' : 'Respon Cepat Tim Estimator' }}
                        </span>
                        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/10 border border-white/15 backdrop-blur-xs">
                            <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                            {{ $isEn ? 'Certified SBU LPJK & K3L' : 'SBU LPJK & Standar K3L' }}
                        </span>
                    </div>
                </div>

                <!-- Right Action Panel (Glass Card) -->
                <div class="lg:col-span-5">
                    <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-6 sm:p-7 shadow-xl space-y-4">
                        <div class="flex items-center justify-between gap-2 pb-3 border-b border-white/15">
                            <div>
                                <span class="block text-[10px] font-extrabold uppercase tracking-widest text-emerald-300">
                                    {{ $isEn ? 'Direct Consultation Desk' : 'Meja Konsultasi Proyek' }}
                                </span>
                                <span class="block text-sm font-bold text-white mt-0.5">PT Artha Buana Primacoal</span>
                            </div>
                            <span class="w-9 h-9 rounded-xl bg-emerald-500/20 border border-emerald-400/35 text-emerald-300 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                </svg>
                            </span>
                        </div>

                        <a href="{{ route('contact.index') }}"
                           class="ab-touchable w-full inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-xl bg-gradient-to-r from-emerald-500 to-green-500 hover:from-emerald-400 hover:to-green-400 text-[#0B1526] text-sm font-extrabold shadow-lg shadow-emerald-950/40 transition-all hover:-translate-y-0.5">
                            <span>{{ __('ui.buttons.submit_quote') }}</span>
                            <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.4" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                            </svg>
                        </a>

                        <a href="{{ $waHref }}" target="_blank" rel="noopener noreferrer"
                           class="ab-touchable w-full inline-flex items-center justify-center gap-2.5 px-5 py-3.5 rounded-xl bg-white hover:bg-emerald-50 text-[#0B1526] text-sm font-extrabold shadow-sm transition-all hover:-translate-y-0.5">
                            <svg class="w-4.5 h-4.5 text-emerald-600 fill-current shrink-0" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.11.55 4.17 1.6 5.98L0 24l6.24-1.64a11.93 11.93 0 0 0 5.82 1.49h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.19-1.24-6.19-3.51-8.41ZM12.07 21.82h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.7.97.99-3.61-.24-.37a9.89 9.89 0 0 1-1.52-5.26c0-5.47 4.45-9.92 9.93-9.92 2.65 0 5.14 1.03 7.01 2.9a9.86 9.86 0 0 1 2.9 7.02c0 5.47-4.45 9.92-9.96 9.92Zm5.44-7.43c-.3-.15-1.76-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
                            </svg>
                            <span>WhatsApp: {{ $phone }}</span>
                        </a>

                        <div class="pt-1 flex items-center justify-between text-[11px] text-slate-300">
                            <a href="mailto:{{ $email }}" class="hover:text-emerald-300 transition-colors truncate">{{ $email }}</a>
                            <a href="{{ route('contact.index') }}#faq" class="font-bold text-emerald-300 hover:text-white transition-colors shrink-0 ml-2">FAQ Tender →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
