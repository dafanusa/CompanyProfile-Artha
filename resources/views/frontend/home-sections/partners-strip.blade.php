<!-- STRIP MITRA INDUSTRI -->
@if(isset($clientPartners) && $clientPartners->count() > 0)
    <section class="py-12 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-6">
                <span class="text-xs uppercase tracking-widest font-bold text-slate-500">{{ __('ui.sections.trusted_clients') }}</span>
            </div>
            @include('frontend.sections._partners-grid')
        </div>
    </section>
@endif
