<!-- Reusable Adaptive Lightbox Modal (Fits Viewport Cleanly for Any Aspect Ratio) -->
<div x-show="lightboxOpen"
     x-cloak
     x-transition.opacity.duration.200ms
     class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 backdrop-blur-sm p-3 sm:p-6">
    <div @click.outside="closeGallery()"
         class="relative w-full max-w-4xl rounded-2xl bg-[#132036] border border-slate-700/90 shadow-2xl overflow-hidden text-white">
        <!-- Modal Header -->
        <div class="flex items-center justify-between gap-4 px-5 py-3.5 border-b border-slate-800">
            <div class="min-w-0">
                <span class="block text-[11px] font-bold uppercase tracking-widest text-emerald-400" x-text="activeGallery?.category"></span>
                <h3 class="text-sm sm:text-lg font-bold text-white truncate" x-text="activeGallery?.title"></h3>
            </div>
            <button type="button"
                    @click="closeGallery()"
                    aria-label="{{ __('ui.buttons.close_gallery') }}"
                    class="w-9 h-9 rounded-xl bg-slate-800/80 hover:bg-emerald-600 text-white flex items-center justify-center shrink-0 transition-colors cursor-pointer">
                ✕
            </button>
        </div>

        <!-- Uniform Fixed-Size Stage (Full-Bleed Auto Crop for Any Image Dimension) -->
        <div class="relative w-full aspect-[16/10] max-h-[70vh] bg-[#070E1A] overflow-hidden">
            <template x-if="activeGallery && activeGallery.images.length">
                <img :src="activeGallery.images[activeIndex].url"
                     :alt="activeGallery.images[activeIndex].caption"
                     class="w-full h-full object-cover object-center select-none">
            </template>

            <button type="button"
                    x-show="activeGallery && activeGallery.images.length > 1"
                    @click="prevPhoto()"
                    aria-label="Foto sebelumnya"
                    class="absolute left-3 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-black/60 hover:bg-emerald-600 text-white text-xl flex items-center justify-center backdrop-blur-xs transition-colors cursor-pointer">
                ‹
            </button>
            <button type="button"
                    x-show="activeGallery && activeGallery.images.length > 1"
                    @click="nextPhoto()"
                    aria-label="Foto berikutnya"
                    class="absolute right-3 top-1/2 -translate-y-1/2 w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-black/60 hover:bg-emerald-600 text-white text-xl flex items-center justify-center backdrop-blur-xs transition-colors cursor-pointer">
                ›
            </button>
        </div>

        <!-- Bottom Bar: Thumbnails + Photo Counter -->
        <div class="px-5 py-3.5 bg-[#0B1526] border-t border-slate-800 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2 overflow-x-auto max-w-full" x-show="activeGallery && activeGallery.images.length > 1">
                <template x-for="(img, idx) in (activeGallery?.images || [])" :key="idx">
                    <button type="button"
                            @click="activeIndex = idx"
                            :class="activeIndex === idx ? 'border-emerald-400 ring-2 ring-emerald-500/40 opacity-100' : 'border-slate-700 opacity-55 hover:opacity-100'"
                            class="w-12 h-8 sm:w-14 sm:h-9 rounded-lg overflow-hidden border-2 shrink-0 transition-all cursor-pointer bg-slate-900">
                        <img :src="img.url" :alt="img.caption" class="w-full h-full object-cover">
                    </button>
                </template>
            </div>

            <span class="text-xs sm:text-sm text-emerald-400 font-extrabold ml-auto"
                  x-text="activeGallery ? `${activeIndex + 1} / ${activeGallery.images.length}` : ''"></span>
        </div>
    </div>
</div>
