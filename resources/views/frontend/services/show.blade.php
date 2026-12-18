@extends('layouts.app')

@section('title', ab_tr($service->title) . ' — ' . ($siteSettings['company_name'] ?? 'PT Artha Buana Primacoal'))
@section('meta_description', ab_tr($service->short_description))

@section('content')
    <!-- Breadcrumb & Hero Banner -->
    <section class="bg-[#0B1526] text-white py-14 sm:py-20 border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-2 text-xs text-slate-400 mb-6">
                <a href="{{ route('home') }}" class="hover:text-emerald-400">{{ __('ui.nav.home') }}</a>
                <span>/</span>
                <a href="{{ route('services.index') }}" class="hover:text-emerald-400">{{ __('ui.nav.services') }}</a>
                <span>/</span>
                <span class="text-emerald-400 font-semibold">{{ ab_tr($service->title) }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7">
                    @if($service->category_label)
                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-600/20 border border-emerald-500/40 text-emerald-400 text-xs font-bold uppercase tracking-widest mb-4">
                            {{ ab_tr($service->category_label) }}
                        </span>
                    @endif
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                        {{ ab_tr($service->title) }}
                    </h1>
                    <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed">
                        {{ ab_tr($service->short_description) }}
                    </p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('contact.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold transition-colors">
                            {{ __('ui.buttons.request_quote_consult') }}
                        </a>
                        <a href="{{ route('projects.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white text-sm font-bold border border-white/20 transition-colors">
                            {{ __('ui.buttons.view_project_portfolio') }}
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl overflow-hidden border border-white/15 shadow-2xl aspect-[4/3] bg-[#0B1526]">
                        <img src="{{ asset($service->image ?: 'images/services/steel-structure.svg') }}"
                             alt="{{ ab_tr($service->title) }}"
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Detail Content -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                <div class="lg:col-span-8 space-y-8">
                    <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-7 sm:p-9">
                        <h2 class="text-2xl font-extrabold text-slate-900 mb-4">{{ __('ui.labels.technical_desc') }}</h2>
                        <div class="text-slate-700 leading-relaxed space-y-4 text-sm sm:text-base">
                            @foreach(preg_split('/\r\n\r\n|\n\n/', trim(ab_tr($service->description))) as $p)
                                <p>{{ $p }}</p>
                            @endforeach
                        </div>
                    </div>

                    @if(is_array($service->scope_of_work) && count($service->scope_of_work) > 0)
                        <div class="rounded-2xl border border-slate-200 bg-white p-7 sm:p-9 shadow-sm">
                            <h2 class="text-xl font-extrabold text-slate-900 mb-5">{{ __('ui.labels.scope_of_work') }}</h2>
                            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach($service->scope_of_work as $item)
                                    <li class="flex items-start gap-3 p-4 rounded-xl bg-[#F8FAFC] border border-slate-200">
                                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                        </span>
                                        <span class="text-sm font-medium text-slate-800">{{ ab_tr($item) }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(is_array($service->technical_standards) && count($service->technical_standards) > 0)
                        <div class="rounded-2xl border border-slate-200 bg-white p-7 sm:p-9 shadow-sm">
                            <h2 class="text-xl font-extrabold text-slate-900 mb-4">{{ __('ui.labels.technical_standards') }}</h2>
                            <div class="flex flex-wrap gap-2.5">
                                @foreach($service->technical_standards as $std)
                                    <span class="px-4 py-2 rounded-xl bg-[#0B1526] text-emerald-400 text-xs font-bold uppercase tracking-wider">
                                        {{ ab_tr($std) }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Sidebar Other Services -->
                <aside class="lg:col-span-4 space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-6">
                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-900 mb-4">{{ __('ui.labels.other_services') }}</h3>
                        <div class="space-y-2.5">
                            @foreach($otherServices as $other)
                                <a href="{{ route('services.show', $other) }}"
                                   class="flex items-center justify-between gap-3 p-3.5 rounded-xl bg-white border border-slate-200 hover:border-emerald-400 text-sm font-bold text-slate-800 hover:text-emerald-700 transition-all">
                                    <span>{{ ab_tr($other->title) }}</span>
                                    <span aria-hidden="true">→</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#0B1526] text-white p-6">
                        <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-400">{{ __('ui.sections.cta_eyebrow') }}</span>
                        <h3 class="mt-1.5 text-lg font-extrabold">{{ ab_tr($service->title) }}</h3>
                        <p class="mt-2 text-xs text-slate-300 leading-relaxed">
                            {{ __('ui.labels.similar_project_desc') }}
                        </p>
                        <a href="{{ route('contact.index') }}"
                           class="mt-5 inline-flex items-center justify-center w-full px-4 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-bold transition-colors">
                            {{ __('ui.buttons.submit_consultation') }}
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
