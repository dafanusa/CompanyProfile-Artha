@php
    $phone = $settings['contact_phone'] ?? '+62 813-4278-9071';
    $waRaw = $settings['contact_whatsapp_raw'] ?? '6281342789071';
    $email = $settings['contact_email'] ?? 'arthabuana.timika@gmail.com';
    $address = ab_tr($settings['office_address'] ?? 'Kawasan Kuala Kencana, Kabupaten Mimika, Papua Tengah');
    $mapsDirectUrl = $settings['google_maps_direct_url'] ?? 'https://maps.app.goo.gl/a4zw4h8JJwPmG2Dv6';
    $overlapTop = request()->routeIs('contact.*');
@endphp

<!-- 13. SECTION HUBUNGI KAMI & FORM PENGAJUAN PENAWARAN (CLEAN WHITE + NAVY TEXT) -->
<section id="hubungi-kami" class="{{ $overlapTop ? 'relative z-20 -mt-12 pb-16 bg-transparent' : 'py-20 bg-[#F8FAFC] border-t border-slate-200' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 lg:items-stretch">
            <!-- Kiri: Kartu Info Kontak Putih -->
            <div class="lg:col-span-5 flex">
                <div class="w-full h-full rounded-2xl bg-white border border-slate-200 hover:border-emerald-300 p-7 sm:p-8 shadow-xl shadow-slate-900/5 hover:shadow-2xl transition-all duration-300 flex flex-col justify-between gap-6">
                    <div class="space-y-6">
                        <div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[11px] uppercase tracking-widest font-bold text-emerald-700">
                                {{ __('ui.sections.contact_eyebrow') }}
                            </span>
                            <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight leading-tight text-[#0B1526]">
                                {{ __('ui.sections.contact_heading_line1') }}
                                <span class="block text-emerald-600">{{ __('ui.sections.contact_heading_line2') }}</span>
                            </h2>
                            <p class="mt-2.5 text-sm text-slate-600 leading-relaxed">
                                {{ __('ui.sections.contact_intro') }}
                            </p>
                        </div>

                        <div class="space-y-4 pt-3 border-t border-slate-100">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waRaw) }}" target="_blank" rel="noopener noreferrer"
                               class="group flex items-center gap-4 p-4 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:bg-white hover:border-emerald-400 hover:-translate-y-0.5 hover:shadow-md active:scale-[0.985] transition-all duration-200">
                                <div class="w-11 h-11 rounded-xl bg-[#0B1526] text-emerald-400 group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-105 flex items-center justify-center shrink-0 transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('ui.sections.contact_phone_label') }}</span>
                                    <span class="text-sm sm:text-base font-extrabold text-[#0B1526] group-hover:text-emerald-700 transition-colors">{{ $phone }}</span>
                                </div>
                            </a>

                            <a href="mailto:{{ $email }}"
                               class="group flex items-center gap-4 p-4 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:bg-white hover:border-emerald-400 hover:-translate-y-0.5 hover:shadow-md active:scale-[0.985] transition-all duration-200">
                                <div class="w-11 h-11 rounded-xl bg-[#0B1526] text-emerald-400 group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-105 flex items-center justify-center shrink-0 transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('ui.sections.contact_email_label') }}</span>
                                    <span class="text-sm sm:text-base font-extrabold text-[#0B1526] group-hover:text-emerald-700 transition-colors">{{ $email }}</span>
                                </div>
                            </a>

                            <a href="{{ $mapsDirectUrl }}" target="_blank" rel="noopener noreferrer"
                               class="group flex items-start gap-4 p-4 rounded-xl bg-[#F8FAFC] border border-slate-200 hover:bg-white hover:border-emerald-400 hover:-translate-y-0.5 hover:shadow-md active:scale-[0.985] transition-all duration-200">
                                <div class="w-11 h-11 rounded-xl bg-[#0B1526] text-emerald-400 group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-105 flex items-center justify-center shrink-0 transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500">{{ __('ui.sections.contact_address_label') }}</span>
                                    <span class="text-xs sm:text-sm font-semibold text-slate-700 group-hover:text-[#0B1526] leading-relaxed transition-colors">{{ $address }}</span>
                                </div>
                            </a>
                        </div>

                        <x-social-links variant="light" :settings="$settings ?? ($siteSettings ?? [])" />
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center gap-3 text-xs text-slate-600 font-medium">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span>{{ __('ui.sections.contact_lpjk_note') }}</span>
                    </div>
                </div>
            </div>

            <!-- Kanan: Kartu Form Putih + BoQ Upload -->
            <div class="lg:col-span-7 flex" x-data="{ fileName: '' }">
                <div class="w-full h-full rounded-2xl bg-white border border-slate-200 hover:border-emerald-300 p-7 sm:p-9 shadow-xl shadow-slate-900/5 hover:shadow-2xl transition-all duration-300 flex flex-col justify-between">
                    <h3 class="text-xl sm:text-2xl font-extrabold text-[#0B1526]">{{ __('ui.form.title') }}</h3>
                    <p class="mt-1 text-xs sm:text-sm text-slate-500">
                        {{ __('ui.form.subtitle') }}
                    </p>

                    @if(session('inquiry_success'))
                        <div class="mt-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-start gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <span>{{ session('inquiry_success') }}</span>
                        </div>
                    @endif

                    @if($errors->hasAny(['full_name', 'company_name', 'phone', 'email', 'service_id', 'project_brief', 'attachment']))
                        <div class="mt-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm space-y-1">
                            <p class="font-bold">{{ __('ui.form.check_errors') }}</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach(collect($errors->getMessages())->only(['full_name', 'company_name', 'phone', 'email', 'service_id', 'project_brief', 'attachment'])->flatten() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('inquiries.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="full_name" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-2">
                                    {{ __('ui.form.full_name') }} <span class="text-emerald-600">*</span>
                                </label>
                                <input type="text"
                                       id="full_name"
                                       name="full_name"
                                       required
                                       value="{{ old('full_name') }}"
                                       placeholder="{{ __('ui.form.full_name_placeholder') }}"
                                       class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>

                            <div>
                                <label for="company_name" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-2">
                                    {{ __('ui.form.company_name') }}
                                </label>
                                <input type="text"
                                       id="company_name"
                                       name="company_name"
                                       value="{{ old('company_name') }}"
                                       placeholder="{{ __('ui.form.company_name_placeholder') }}"
                                       class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="phone" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-2">
                                    {{ __('ui.form.phone') }} <span class="text-emerald-600">*</span>
                                </label>
                                <input type="text"
                                       id="phone"
                                       name="phone"
                                       required
                                       value="{{ old('phone') }}"
                                       placeholder="{{ __('ui.form.phone_placeholder') }}"
                                       class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>

                            <div>
                                <label for="inquiry_email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-2">
                                    {{ __('ui.form.email') }} <span class="text-emerald-600">*</span>
                                </label>
                                <input type="email"
                                       id="inquiry_email"
                                       name="email"
                                       required
                                       value="{{ old('email') }}"
                                       placeholder="{{ __('ui.form.email_placeholder') }}"
                                       class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            </div>
                        </div>

                        <div>
                            <label for="service_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-2">
                                {{ __('ui.form.service') }}
                            </label>
                            <select id="service_id"
                                    name="service_id"
                                    class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="">{{ __('ui.form.select_service') }}</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>
                                        {{ ab_tr($service->title) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="project_brief" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-2">
                                {{ __('ui.form.project_brief') }} <span class="text-emerald-600">*</span>
                            </label>
                            <textarea id="project_brief"
                                      name="project_brief"
                                      rows="4"
                                      required
                                      placeholder="{{ __('ui.form.project_brief_placeholder') }}"
                                      class="w-full px-4 py-3 rounded-xl bg-[#F8FAFC] border border-slate-300 text-sm text-[#0B1526] placeholder-slate-400 focus:outline-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ old('project_brief') }}</textarea>
                        </div>

                        <div>
                            <label for="attachment" class="block text-[11px] font-bold uppercase tracking-wider text-slate-700 mb-2">
                                {{ __('ui.form.attachment') }}
                            </label>
                            <label for="attachment"
                                   class="flex items-center justify-between gap-3 px-4 py-3 rounded-xl bg-[#F8FAFC] border border-dashed border-slate-300 hover:bg-white hover:border-emerald-500 hover:-translate-y-0.5 hover:shadow-sm active:scale-[0.99] transition-all duration-200 cursor-pointer">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-9 h-9 rounded-lg bg-[#0B1526] text-emerald-400 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="m18.375 12.739-7.693 7.693a4.5 4.5 0 0 1-6.364-6.364l10.94-10.94A3 3 0 1 1 19.5 7.372L8.552 18.32m.009-.01-.01.01m5.699-9.941-7.81 7.81a1.5 1.5 0 0 0 2.112 2.13" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <span class="block text-xs sm:text-sm font-bold text-[#0B1526] truncate"
                                              x-text="fileName || @js(__('ui.form.attachment_placeholder'))"></span>
                                        <span class="block text-[11px] text-slate-500">{{ __('ui.form.attachment_hint') }}</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1.5 rounded-lg bg-emerald-100 text-emerald-800 text-xs font-bold shrink-0">Browse</span>
                            </label>
                            <input type="file"
                                   id="attachment"
                                   name="attachment"
                                   accept=".pdf,.xls,.xlsx,.dwg,.zip,.jpg,.jpeg,.png"
                                   @change="fileName = $event.target.files[0]?.name || ''"
                                   class="hidden">
                        </div>

                        <button type="submit"
                                class="w-full py-4 px-6 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm sm:text-base shadow-md hover:shadow-xl hover:shadow-emerald-600/20 hover:-translate-y-0.5 active:scale-[0.985] transition-all duration-200 cursor-pointer flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                            </svg>
                            <span>{{ __('ui.buttons.submit_quote') }}</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
