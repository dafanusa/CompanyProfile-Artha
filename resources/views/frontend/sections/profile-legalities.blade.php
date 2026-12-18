@push('styles')
    <style>
        #profile-panel-legalitas {
            max-width: 58rem;
            margin-inline: auto;
            overflow-wrap: anywhere;
        }
        #profile-panel-legalitas .ab-legal-row {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 2fr);
            align-items: baseline;
            gap: .25rem 1.5rem;
            padding: 1rem 2rem;
        }
        #profile-panel-legalitas .ab-legal-row:nth-child(even) {
            background: #f8fafc;
        }
        @media (max-width: 639px) {
            #profile-panel-legalitas .ab-legal-row {
                grid-template-columns: minmax(0, 1fr);
                padding: .875rem 1.125rem;
            }
        }
    </style>
@endpush

<section id="profile-panel-legalitas" aria-labelledby="profile-legal-title"
         x-show="activeTab === 'legalitas'" x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
    <header class="flex items-center gap-4 bg-[#0B1526] px-5 sm:px-8 py-6 text-white">
        <span class="flex items-center justify-center w-12 h-12 shrink-0 rounded-xl bg-emerald-500/20 text-emerald-300">
            <x-icon name="shield-check" class="w-7 h-7" width="28" height="28" aria-hidden="true" />
        </span>
        <div class="min-w-0">
            <h3 id="profile-legal-title" class="text-lg sm:text-2xl font-extrabold tracking-tight">
                {{ $isEn ? 'Company Legal Information' : 'Legalitas Perusahaan' }}
            </h3>
            <p class="mt-1 text-xs sm:text-sm text-slate-300">{{ $companyName }}</p>
        </div>
    </header>
    <dl>
        @foreach($legalities as $document)
            <div class="ab-legal-row">
                <dt class="text-xs sm:text-sm font-bold text-emerald-700">{{ ab_tr($document['label']) }}</dt>
                <dd class="text-sm sm:text-base font-semibold text-[#0B1526]">{{ $document['value'] }}</dd>
            </div>
        @endforeach
    </dl>
</section>
