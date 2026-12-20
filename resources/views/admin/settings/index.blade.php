@extends('admin.layouts.app')

@section('title', 'Website Settings')
@section('header', 'Pengaturan Logo, Tema & Konten Global')

@section('content')
    @php
        $tabLabels = [
            'general' => 'Identitas, Logo & Warna',
            'hero' => 'Hero Beranda',
            'about' => 'KPI, Sertifikasi & Workshop',
            'k3l' => 'Komitmen K3L',
            'contact' => 'Kontak, WA & Peta',
            'footer' => 'Footer',
        ];
        $firstGroup = $groupedSettings->keys()->first() ?? 'general';
    @endphp

    <form action="{{ route('admin.settings.update') }}"
          method="POST"
          enctype="multipart/form-data"
          x-data="{ activeGroup: @js($firstGroup) }"
          class="space-y-6">
        @csrf @method('PUT')

        <!-- Tab Pills -->
        <div class="rounded-2xl bg-white border border-slate-200 p-3 shadow-2xs flex flex-wrap gap-2">
            @foreach($groupedSettings as $group => $items)
                <button type="button"
                        @click="activeGroup = @js($group)"
                        :class="activeGroup === @js($group)
                            ? 'bg-[#0B1526] text-white shadow-sm'
                            : 'bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700'"
                        class="px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition-all cursor-pointer">
                    {{ $tabLabels[$group] ?? strtoupper($group) }}
                </button>
            @endforeach
        </div>

        @foreach($groupedSettings as $group => $items)
            <div x-show="activeGroup === @js($group)"
                 x-cloak
                 class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-2xs space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-600">Grup Pengaturan</span>
                        <h2 class="text-lg font-extrabold text-[#0B1526]">{{ $tabLabels[$group] ?? strtoupper($group) }}</h2>
                    </div>
                    <span class="text-xs text-slate-400">{{ $items->count() }} item</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($items as $setting)
                        <div class="{{ in_array($setting->type, ['textarea', 'json', 'image', 'file', 'video'], true) ? 'md:col-span-2' : '' }}">
                            @if($setting->type === 'image')
                                <x-admin.image-upload
                                    name="files[{{ $setting->key }}]"
                                    removeName="remove_files[{{ $setting->key }}]"
                                    :label="$setting->label"
                                    :current="$setting->value"
                                    hint="Perubahan langsung tampil di website."
                                    :previewClass="$setting->key === 'company_logo' ? 'h-20 w-auto max-w-[200px] object-contain p-2' : 'h-36 w-auto max-w-full object-cover'"
                                />
                            @elseif($setting->type === 'video')
                                @php
                                    $encodedCurrentVideo = $setting->value
                                        ? collect(explode('/', ltrim($setting->value, '/')))->map(fn (string $seg) => rawurlencode($seg))->implode('/')
                                        : null;
                                @endphp
                                <div class="space-y-2">
                                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">{{ $setting->label }}</label>
                                    <div class="rounded-2xl border border-dashed border-slate-300 bg-[#F8FAFC] p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                        <div class="space-y-1.5">
                                            <input type="file" name="files[{{ $setting->key }}]" accept="video/mp4,video/webm,video/ogg" class="text-xs sm:text-sm">
                                            <p class="text-[11px] text-slate-500">Format MP4, WebM, atau OGG. File aktif saat ini: <span class="font-mono font-semibold text-slate-700">{{ $setting->value ?: 'Belum diatur' }}</span></p>
                                        </div>
                                        @if($encodedCurrentVideo)
                                            <video controls preload="metadata" class="w-full max-w-[260px] aspect-video rounded-xl border border-slate-300 bg-black shrink-0">
                                                <source src="{{ asset($encodedCurrentVideo) }}" type="video/mp4">
                                            </video>
                                        @endif
                                    </div>
                                </div>
                            @elseif($setting->key === 'company_profile_pdf')
                                <div class="space-y-2">
                                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">{{ $setting->label }}</h3>
                                    <div class="rounded-2xl border border-slate-300 bg-[#F8FAFC] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                        <p class="text-sm text-slate-600">Saat dibuka, PDF otomatis mengikuti isi website dan menampilkan hingga 6 proyek aktif yang terakhir diperbarui.</p>
                                        <a href="{{ route('profile.pdf') }}" target="_blank" rel="noopener" class="px-4 py-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold shrink-0">
                                            Lihat PDF ↗
                                        </a>
                                    </div>
                                    <details class="text-xs text-slate-600">
                                        <summary class="cursor-pointer font-semibold">Salinan manual (opsional)</summary>
                                        <p class="my-2">Unggahan ini punya tautan publik terpisah. Tombol unduh di website tetap memakai PDF otomatis.</p>
                                        <input type="file" name="files[company_profile_pdf]" accept="application/pdf" aria-label="Unggah salinan PDF, maksimal 10 MB">
                                        <span>Maks. 10 MB</span>
                                        @if(Str::startsWith($setting->value ?? '', 'storage/'))
                                            <a href="{{ asset($setting->value) }}" target="_blank" rel="noopener" class="ml-2 font-bold text-emerald-700">Buka salinan manual ↗</a>
                                        @endif
                                    </details>
                                </div>
                            @elseif($setting->type === 'textarea')
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">{{ $setting->label }}</label>
                                <textarea name="settings[{{ $setting->key }}]" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">{{ $setting->value }}</textarea>
                            @elseif($setting->type === 'color')
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">{{ $setting->label }}</label>
                                <div class="flex items-center gap-3 p-2.5 rounded-xl bg-[#F8FAFC] border border-slate-200" x-data="{ hex: @js($setting->value) }">
                                    <input type="color" x-model="hex" class="h-10 w-14 rounded-lg border border-slate-300 cursor-pointer shrink-0">
                                    <input type="text" name="settings[{{ $setting->key }}]" x-model="hex" class="flex-1 px-3 py-2 rounded-lg border border-slate-300 bg-white font-mono text-xs font-bold uppercase">
                                </div>
                            @elseif($setting->type === 'json')
                                @php $itemsJson = json_decode($setting->value, true) ?: []; @endphp
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">{{ $setting->label }}</label>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    @foreach($itemsJson as $idx => $entry)
                                        <div class="p-4 rounded-2xl bg-[#F8FAFC] border border-slate-200 space-y-2.5">
                                            @if($setting->key === 'kpi_stats')
                                                <input type="text" name="json_settings[{{ $setting->key }}][{{ $idx }}][value]" value="{{ $entry['value'] ?? '' }}" placeholder="Angka (cth: 45+)" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-extrabold">
                                                <input type="text" name="json_settings[{{ $setting->key }}][{{ $idx }}][label]" value="{{ $entry['label'] ?? '' }}" placeholder="Label" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold">
                                                <input type="text" name="json_settings[{{ $setting->key }}][{{ $idx }}][sublabel]" value="{{ $entry['sublabel'] ?? '' }}" placeholder="Sublabel" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                                            @elseif($setting->key === 'workshop_equipments')
                                                <input type="text" name="json_settings[{{ $setting->key }}][{{ $idx }}][name]" value="{{ $entry['name'] ?? '' }}" placeholder="Nama Fasilitas / Alat" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold">
                                                <input type="text" name="json_settings[{{ $setting->key }}][{{ $idx }}][capacity]" value="{{ $entry['capacity'] ?? '' }}" placeholder="Kapasitas / Deskripsi" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                                            @else
                                                <input type="text" name="json_settings[{{ $setting->key }}][{{ $idx }}][icon]" value="{{ $entry['icon'] ?? 'shield-check' }}" placeholder="Icon" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">
                                                <input type="text" name="json_settings[{{ $setting->key }}][{{ $idx }}][title]" value="{{ $entry['title'] ?? '' }}" placeholder="Judul" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs font-bold">
                                                <textarea name="json_settings[{{ $setting->key }}][{{ $idx }}][description]" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-xs">{{ $entry['description'] ?? '' }}</textarea>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">{{ $setting->label }}</label>
                                <input type="text" name="settings[{{ $setting->key }}]" value="{{ $setting->value }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <!-- Sticky Save Bar -->
        <div class="sticky bottom-4 z-10 rounded-2xl bg-[#0B1526] text-white p-4 sm:px-6 shadow-2xl border border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <p class="text-xs text-slate-300">Simpan perubahan untuk langsung memperbarui seluruh halaman website publik.</p>
            <button type="submit" class="px-7 py-3 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-[#0B1526] text-sm font-extrabold shadow cursor-pointer transition-colors shrink-0">
                Simpan & Terapkan Sekarang
            </button>
        </div>
    </form>
@endsection
