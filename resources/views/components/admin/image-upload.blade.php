@props([
    'name' => 'image',
    'label' => 'Upload Gambar',
    'current' => null,
    'hint' => null,
    'removeName' => null,
    'previewClass' => 'h-32 w-auto max-w-full object-cover',
])

<div x-data="(typeof adminPhoto === 'function' ? adminPhoto : basicAdminPhoto)(@js($current ? asset($current) : null))" class="space-y-2.5">
    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">{{ $label }}</label>

    <div class="rounded-2xl border border-dashed border-slate-300 bg-[#F8FAFC] p-4 flex flex-col sm:flex-row sm:items-center gap-4 hover:border-emerald-500 transition-colors">
        <div class="shrink-0">
            <template x-if="previewUrl && !markedRemove">
                <img :src="previewUrl" alt="Preview" class="{{ $previewClass }} rounded-xl border border-slate-200 bg-white shadow-2xs">
            </template>
            <template x-if="!previewUrl || markedRemove">
                <div class="h-24 w-32 rounded-xl bg-slate-200/70 border border-slate-300 flex flex-col items-center justify-center text-slate-400 text-[11px] font-semibold">
                    <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Z" />
                    </svg>
                    Belum ada foto
                </div>
            </template>
        </div>

        <div class="flex-1 min-w-0 space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <label class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#0B1526] hover:bg-emerald-600 text-white text-xs font-bold cursor-pointer transition-colors">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                    </svg>
                    <span x-text="busy ? 'Memproses foto…' : (previewUrl && !markedRemove ? 'Ganti Gambar' : 'Pilih Gambar')"></span>
                    <x-admin.photo-input :name="$name" />
                </label>

                @if($removeName && $current)
                    <label class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold cursor-pointer">
                        <input type="checkbox" name="{{ $removeName }}" value="1" x-model="markedRemove" :disabled="busy" class="rounded text-rose-600">
                        <span>Hapus / Reset</span>
                    </label>
                @endif
            </div>

            <p class="text-[11px] text-slate-500">JPG, JFIF, PNG, WebP, HEIC, HEIF, AVIF, GIF, BMP, SVG atau ICO. Maks. {{ \App\Support\AdminPhoto::MAX_MB }} MB per foto. Disimpan sebagai WebP statis hingga {{ \App\Support\AdminPhoto::MAX_EDGE }} piksel. {{ $hint }}</p>
            <p class="text-xs text-slate-600 truncate" x-show="fileName" x-text="fileName"></p>
            <p class="text-xs text-rose-700" role="alert" x-show="error" x-text="error"></p>
        </div>
    </div>
</div>
