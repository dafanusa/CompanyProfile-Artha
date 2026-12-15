@php
    $companyShort = $siteSettings['company_short_name'] ?? 'ARTHA BUANA';
    $companyTagline = $siteSettings['company_tagline'] ?? 'Primacoal';
    $companyLogo = $siteSettings['company_logo'] ?? null;
    $footerDesc = ab_tr($siteSettings['footer_description'] ?? 'Kontraktor EPC spesialis konstruksi baja, elektrikal, infrastruktur jalan & drainase, pipeline, dan facilities management.');
    $phone = $siteSettings['contact_phone'] ?? '+62 813-4278-9071';
    $email = $siteSettings['contact_email'] ?? 'arthabuana.timika@gmail.com';
    $address = ab_tr($siteSettings['office_address'] ?? 'Kuala Kencana, Kabupaten Mimika, Papua Tengah');
    $copyright = ab_tr($siteSettings['footer_copyright'] ?? ('© ' . date('Y') . ' PT Artha Buana Primacoal.'));
    $sbuBadge = ab_tr($siteSettings['footer_sbu_badge'] ?? 'SBU Terdaftar LPJK');
    $comproPdf = $siteSettings['company_profile_pdf'] ?? 'docs/company-profile-pt-artha-buana-primacoal.pdf';
@endphp

<!-- 14. FOOTER (Deep Forest Green #0B1526) -->
<footer class="bg-[#0B1526] text-slate-300/90 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-24 sm:pb-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
            <!-- Col 1: Logo & Deskripsi -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    @if($companyLogo)
                        <img src="{{ asset($companyLogo) }}" alt="{{ $companyShort }}" class="h-12 w-auto max-w-[140px] object-contain rounded-xl bg-white p-1.5 shadow-sm">
                    @else
                        <div class="w-11 h-11 rounded-xl bg-white/10 border border-white/15 flex items-center justify-center text-emerald-400">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21" />
                            </svg>
                        </div>
                    @endif
                    <div class="leading-none">
                        <span class="block text-lg font-extrabold text-white tracking-tight">{{ $companyShort }}</span>
                        <span class="block mt-0.5 text-xs font-bold tracking-normal text-emerald-400">{{ $companyTagline }}</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-300/75">
                    {{ $footerDesc }}
                </p>
                @if($comproPdf)
                    <a href="{{ asset($comproPdf) }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-emerald-600 text-white text-xs font-bold border border-white/15 transition-colors">
                        <svg class="w-4 h-4 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                        </svg>
                        {{ __('ui.buttons.download_company_profile') }}
                    </a>
                @endif
            </div>

            <!-- Col 2: Navigasi Profil -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-widest text-white mb-5">{{ __('ui.footer.nav_title') }}</h3>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ route('home') }}" class="hover:text-emerald-400 transition-colors">{{ __('ui.nav.home') }}</a></li>
                    <li><a href="{{ route('profile.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('ui.nav.profile') }}</a></li>
                    <li><a href="{{ route('equipments.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('ui.nav.equipment') }}</a></li>
                    <li><a href="{{ route('careers.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('ui.nav.careers') }}</a></li>
                    <li><a href="{{ route('hse.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('ui.nav.hse') }}</a></li>
                    <li><a href="{{ route('projects.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('ui.nav.projects') }}</a></li>
                    <li><a href="{{ route('articles.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('ui.nav.articles') }}</a></li>
                    <li><a href="{{ route('contact.index') }}" class="hover:text-emerald-400 transition-colors">{{ __('ui.nav.contact_faq') }}</a></li>
                </ul>
            </div>

            <!-- Col 3: Layanan Konstruksi -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-widest text-white mb-5">{{ __('ui.footer.services_title') }}</h3>
                <ul class="space-y-3 text-sm">
                    @forelse($footerServices ?? [] as $footerService)
                        <li>
                            <a href="{{ route('services.show', $footerService) }}" class="hover:text-emerald-400 transition-colors line-clamp-1">
                                {{ ab_tr($footerService->title) }}
                            </a>
                        </li>
                    @empty
                        <li><a href="{{ route('services.index') }}" class="hover:text-emerald-400 transition-colors">Rekayasa Konstruksi Baja</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-emerald-400 transition-colors">Instalasi Elektrikal & Gardu</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-emerald-400 transition-colors">Infrastruktur Jalan & Drainase</a></li>
                        <li><a href="{{ route('services.index') }}" class="hover:text-emerald-400 transition-colors">Fabrikasi Pipeline</a></li>
                    @endforelse
                </ul>
            </div>

            <!-- Col 4: Alamat & Kontak Korespondensi -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-widest text-white mb-5">{{ __('ui.footer.address_title') }}</h3>
                <ul class="space-y-4 text-sm text-slate-300/75">
                    <li class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                        </svg>
                        <span>{{ $address }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                        </svg>
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="hover:text-white transition-colors">{{ $phone }}</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                        </svg>
                        <a href="mailto:{{ $email }}" class="hover:text-white transition-colors">{{ $email }}</a>
                    </li>
                </ul>

                <div class="mt-5">
                    <x-social-links variant="dark" :settings="$siteSettings ?? []" />
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div id="ab-footer-bottom" class="mt-12 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-4 sm:pr-20 xl:pr-24 2xl:pr-0 text-xs text-slate-300/70">
            <p>{{ $copyright }}</p>
            <div class="flex flex-wrap items-center justify-center sm:justify-end gap-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800/80 border border-slate-700 text-emerald-300 font-semibold">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    {{ $sbuBadge }}
                </span>
                <a href="{{ route('admin.login') }}" class="inline-flex items-center px-3 py-1 rounded-full bg-white/5 hover:bg-emerald-500/20 border border-white/10 text-emerald-300/80 hover:text-white font-semibold transition-colors">ABP Log</a>
            </div>
        </div>
    </div>
</footer>
