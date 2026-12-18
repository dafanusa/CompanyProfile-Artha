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

@push('styles')
    <style>
        /* Keep the layout stable even when the host serves an older Tailwind build. */
        .ab-cert-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 16.5rem), 1fr));
            gap: 1.125rem;
        }
        .ab-cert-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            padding: 1.125rem;
            overflow-wrap: anywhere;
        }
        .ab-cert-logo {
            flex: 0 0 60px;
            width: 60px;
            height: 60px;
            display: grid;
            place-items: center;
            object-fit: contain;
        }
        .ab-cert-code {
            min-width: 0;
            padding: 0.25rem 0.5rem;
            border-radius: 0.375rem;
            background: #e8eef5;
            font-size: 0.6875rem;
            line-height: 1.5;
            font-variant-numeric: tabular-nums;
        }
        .ab-cert-card .ab-cert-arrow {
            width: 16px;
            height: 16px;
            flex: none;
        }
        .ab-cert-dialog {
            margin: auto;
            width: min(32rem, 100% - 2rem);
            max-height: 90vh;
            max-height: 90dvh;
            overflow-y: auto;
            overflow-wrap: anywhere;
            overscroll-behavior: contain;
        }
        .ab-cert-dialog::backdrop {
            background: rgb(11 21 38 / 80%);
        }
    </style>
@endpush

<section class="bg-white py-12 sm:py-16 border-b border-slate-200"
         x-data="{
            certs: @js($certListJson),
            activeCert: null,
            openCert(id) {
                this.activeCert = this.certs[id];
                this.$nextTick(() => this.$refs.detail.showModal());
                document.body.classList.add('overflow-hidden');
            }
         }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <header class="max-w-4xl mx-auto text-center">
            <div class="flex items-center justify-center gap-3 text-xs uppercase tracking-widest font-bold text-emerald-700">
                <span class="h-px w-4 sm:w-8 bg-emerald-300"></span>
                {{ $eyebrow }}
                <span class="h-px w-4 sm:w-8 bg-emerald-300"></span>
            </div>
            <h2 class="mt-3 text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-balance text-[#0B1526]">
                {{ $title }}
            </h2>
            <p class="mt-3 max-w-3xl mx-auto text-sm sm:text-base text-slate-600 leading-relaxed text-pretty">
                {{ $description }}
            </p>
        </header>

        <div class="ab-cert-grid grid mt-8 sm:mt-10">
            @foreach($certifications as $cert)
                <button type="button" aria-haspopup="dialog"
                        @click="openCert({{ $cert->id }})"
                        class="ab-cert-card group rounded-2xl bg-slate-50 border border-slate-200 text-left shadow-sm cursor-pointer transition hover:bg-white hover:border-emerald-400 hover:shadow-lg focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-emerald-600">
                    <span class="flex items-center justify-between gap-3 w-full">
                        @if($cert->badge_image)
                            <img src="{{ asset($cert->badge_image) }}" alt="" loading="lazy" width="60" height="60"
                                 class="ab-cert-logo rounded-xl bg-white border border-slate-200 p-1.5">
                        @else
                            <span class="ab-cert-logo rounded-xl bg-[#0B1526] text-emerald-400">
                                <x-icon name="shield-check" width="28" height="28" class="w-7 h-7" aria-hidden="true" />
                            </span>
                        @endif

                        @if($cert->code)
                            <span class="ab-cert-code font-bold text-slate-700">
                                {{ $cert->code }}
                            </span>
                        @endif
                    </span>

                    <span class="mt-4 mb-4 w-full">
                        <span class="block text-base font-extrabold leading-snug text-[#0B1526] group-hover:text-emerald-700">
                            {{ ab_tr($cert->name) }}
                        </span>
                        @if($cert->issuer)
                            <span class="mt-1.5 line-clamp-2 text-[13px] leading-relaxed text-slate-600">{{ ab_tr($cert->issuer) }}</span>
                        @endif
                    </span>

                    <span class="mt-auto w-full pt-3 border-t border-slate-200 flex items-center justify-between text-xs font-bold text-emerald-700">
                        {{ __('ui.buttons.detail') }}
                        <svg aria-hidden="true" width="16" height="16" class="ab-cert-arrow transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 12h16m-7-7 7 7-7 7"/>
                        </svg>
                    </span>
                </button>
            @endforeach
        </div>
    </div>

    <dialog x-ref="detail" aria-labelledby="certification-name"
            @click.self="$refs.detail.close()"
            @close="document.body.classList.remove('overflow-hidden')"
            class="ab-cert-dialog fixed rounded-2xl bg-white shadow-2xl">
        <div>
            <div class="bg-[#0B1526] text-white px-6 py-5 flex items-start justify-between gap-4">
                <div class="flex items-center gap-3.5 min-w-0">
                    <template x-if="activeCert?.badge_image">
                        <img :src="activeCert.badge_image" :alt="activeCert?.name" width="48" height="48" class="w-12 h-12 rounded-xl bg-white p-1 object-contain shrink-0">
                    </template>
                    <div class="min-w-0">
                        <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-400">{{ __('ui.cert_modal.title') }}</span>
                        <h3 id="certification-name" class="mt-1 text-lg sm:text-xl font-extrabold text-white" x-text="activeCert?.name"></h3>
                    </div>
                </div>
                <button type="button" aria-label="{{ __('ui.cert_modal.close') }}" @click="$refs.detail.close()" class="p-2 rounded-xl bg-white/10 hover:bg-white/20 text-white cursor-pointer shrink-0">✕</button>
            </div>

            <div class="p-6 space-y-4 text-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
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

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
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
                <button type="button" @click="$refs.detail.close()" class="px-5 py-2.5 rounded-xl bg-[#0B1526] hover:bg-emerald-600 text-white text-xs font-bold transition-colors cursor-pointer">
                    {{ __('ui.cert_modal.close') }}
                </button>
            </div>
        </div>
    </dialog>
</section>
