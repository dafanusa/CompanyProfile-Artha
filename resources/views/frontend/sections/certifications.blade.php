@php
    $eyebrow = ab_tr($settings['certifications_eyebrow'] ?? __('ui.sections.trusted_partner'));
    $title = ab_tr($settings['certifications_title'] ?? 'Standar Mutu & Kepatuhan Konstruksi Terverifikasi');
    $description = ab_tr($settings['certifications_description'] ?? 'Setiap pekerjaan mengacu pada ISO 9001, kualifikasi pengelasan ASME IX, serta SBU LPJK.');

    $certListJson = $certifications->mapWithKeys(fn ($c) => [
        $c->id => [
            'name' => ab_tr($c->name),
            'code' => $c->code ?: '-',
            'issuer' => ab_tr($c->issuer ?: '-'),
            'category' => strtoupper(str_replace('_', ' ', ab_tr($c->category))),
            'badge_image' => $c->badge_image ? asset($c->badge_image) : null,
            'description' => ab_tr($c->description ?: 'Sertifikasi resmi operasional perusahaan yang diaudit secara berkala.'),
            'valid_until' => $c->valid_until ? $c->valid_until->translatedFormat('d F Y') : (app()->getLocale() === 'en' ? 'Active Continuously' : 'Aktif Berkelanjutan'),
        ],
    ]);
@endphp

<!-- 4. SECTION SERTIFIKASI & KUALIFIKASI (DENGAN MODAL PREVIEW DETAIL) -->
<section class="bg-white pt-14 pb-16 border-b border-slate-200"
         x-data="{
            certs: @js($certListJson),
            modalOpen: false,
            activeCert: null,
            openCert(id) {
                this.activeCert = this.certs[id] || null;
                if (this.activeCert) {
                    this.modalOpen = true;
                    document.body.classList.add('overflow-hidden');
                }
            },
            closeCert() {
                this.modalOpen = false;
                document.body.classList.remove('overflow-hidden');
            }
         }"
         @keydown.window.escape="if (modalOpen) closeCert()"
>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 lg:items-center gap-8">
            <div class="lg:col-span-5">
                <span class="text-xs uppercase tracking-widest font-semibold text-emerald-600">{{ $eyebrow }}</span>
                <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold tracking-tight text-[#0B1526]">
                    {{ $title }}
                </h2>
                <p class="mt-2.5 text-sm sm:text-base text-slate-600 leading-relaxed">
                    {{ $description }}
                </p>
            </div>

            <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 gap-3.5">
                @foreach($certifications as $cert)
                    <button type="button"
                            @click="openCert({{ $cert->id }})"
                            class="group text-left rounded-2xl bg-[#F8FAFC] hover:bg-white border border-slate-200 hover:border-emerald-400 p-4 shadow-sm hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex flex-col justify-between overflow-hidden h-full cursor-pointer">
                        <div class="w-full min-w-0">
                            <div class="mb-3">
                                @if($cert->badge_image)
                                    <img src="{{ asset($cert->badge_image) }}" alt="{{ $cert->name }}" class="h-12 w-12 object-contain rounded-xl bg-white border border-slate-200 p-1 shadow-2xs">
                                @else
                                    <span class="w-12 h-12 rounded-xl bg-[#0B1526] text-emerald-400 group-hover:bg-emerald-600 group-hover:text-white flex items-center justify-center transition-colors">
                                        <x-icon name="shield-check" class="w-5 h-5" />
                                    </span>
                                @endif
                            </div>

                            @if($cert->code)
                                <span class="inline-block max-w-full truncate text-[10px] font-bold uppercase tracking-wide px-2 py-0.5 rounded-md bg-slate-200/75 text-slate-700 mb-2">{{ $cert->code }}</span>
                            @endif

                            <div class="text-sm font-extrabold text-[#0B1526] leading-snug group-hover:text-emerald-700 transition-colors">{{ ab_tr($cert->name) }}</div>
                            @if($cert->issuer)
                                <div class="text-[11px] text-slate-500 mt-1 leading-snug line-clamp-2">{{ ab_tr($cert->issuer) }}</div>
                            @endif
                        </div>

                        <div class="mt-3 pt-2 border-t border-slate-200/60 w-full text-[11px] font-bold text-emerald-600 opacity-85 group-hover:opacity-100">
                            {{ __('ui.buttons.detail') }} ↗
                        </div>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Modal Preview Detail Sertifikat -->
    <div x-show="modalOpen"
         x-cloak
         x-transition.opacity
         class="fixed inset-0 z-50 flex items-center justify-center bg-[#0B1526]/80 backdrop-blur-sm p-4">
        <div @click.outside="closeCert()"
             class="w-full max-w-lg rounded-2xl bg-white border border-slate-200 shadow-2xl overflow-hidden">
            <div class="bg-[#0B1526] text-white px-6 py-5 flex items-start justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <template x-if="activeCert?.badge_image">
                        <img :src="activeCert.badge_image" :alt="activeCert?.name" class="w-12 h-12 rounded-xl bg-white p-1 object-contain shrink-0">
                    </template>
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-400">{{ __('ui.cert_modal.title') }}</span>
                        <h3 class="mt-1 text-xl font-extrabold text-white" x-text="activeCert?.name"></h3>
                    </div>
                </div>
                <button type="button" @click="closeCert()" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white cursor-pointer shrink-0">✕</button>
            </div>

            <div class="p-6 space-y-4 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-slate-200">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('ui.cert_modal.code') }}</span>
                        <span class="font-extrabold text-[#0B1526]" x-text="activeCert?.code"></span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-slate-200">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('ui.cert_modal.category') }}</span>
                        <span class="font-extrabold text-emerald-700" x-text="activeCert?.category"></span>
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-slate-200">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('ui.cert_modal.issuer') }}</span>
                    <span class="font-bold text-[#0B1526]" x-text="activeCert?.issuer"></span>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-slate-200">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('ui.cert_modal.valid_until') }}</span>
                        <span class="font-bold text-[#0B1526]" x-text="activeCert?.valid_until"></span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-emerald-700">{{ __('ui.cert_modal.status') }}</span>
                        <span class="font-extrabold text-emerald-700">✓ {{ __('ui.cert_modal.active_verified') }}</span>
                    </div>
                </div>

                <p class="text-slate-600 leading-relaxed pt-1" x-text="activeCert?.description"></p>
            </div>

            <div class="px-6 py-4 bg-[#F8FAFC] border-t border-slate-200 flex justify-end">
                <button type="button" @click="closeCert()" class="px-5 py-2.5 rounded-xl bg-[#0B1526] hover:bg-emerald-600 text-white text-xs font-bold transition-colors cursor-pointer">
                    {{ __('ui.cert_modal.close') }}
                </button>
            </div>
        </div>
    </div>
</section>
