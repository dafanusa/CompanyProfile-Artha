@php
    $attachmentUrl = route('careers.attachment', $job);
    $isPdf = $job->hasPdfAttachment();
    $label = $isPdf
        ? ($isEn ? 'Job announcement (PDF)' : 'Pengumuman lowongan (PDF)')
        : ($isEn ? 'Job poster' : 'Poster lowongan');
    $standalone = $job->isFileOnly();
    $description = $standalone ? $label : $label.' — '.$jobTitle;
    $action = $isPdf ? ($isEn ? 'View PDF' : 'Lihat PDF') : ($isEn ? 'View Poster' : 'Lihat Poster');
    $error = $isEn ? 'Preview unavailable. Please try again later.' : 'Pratinjau tidak tersedia. Silakan coba lagi nanti.';
@endphp

<div data-career-attachment
     x-data="{
         zoomed: false,
         openPoster(clickedPage) {
             const preview = this.$refs.preview;
             const thumbnail = this.$refs.thumbnail;
             this.$refs.dialog.showModal();
             const page = clickedPage || (thumbnail && Array.from(thumbnail.children).find(slot =>
                 slot.offsetTop + slot.offsetHeight > thumbnail.scrollTop + thumbnail.clientHeight / 2
             )?.dataset.page) || 1;
             preview.dataset.startPage = page;
             preview.scrollLeft = 0;
             preview.scrollTop = preview.children[page - 1]?.offsetTop || 0;
         }
     }"
     @class([
         'relative',
         'border-b border-slate-200 bg-slate-50 p-3 sm:p-5' => $standalone,
         'career-poster min-w-0' => ! $standalone,
     ])>
    @if($standalone)
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3 text-xs sm:text-sm font-bold">
            <span class="text-slate-700">{{ $label }}</span>
            <button type="button" aria-haspopup="dialog" @click="openPoster()"
                    @class(['text-emerald-700 hover:underline cursor-pointer', 'career-poster-trigger' => ! $isPdf])>
                {{ $action }}
            </button>
        </div>
    @endif
    @if($isPdf)
        <div x-ref="thumbnail" data-career-pdf="{{ $attachmentUrl }}" role="region" aria-label="{{ $description }}" tabindex="0"
             @unless($standalone)
                 @click="if ($event.target.closest('[data-page]')) openPoster($event.target.closest('[data-page]').dataset.page)"
             @endunless
             @class([
                 'relative overflow-auto focus-visible:outline-emerald-600',
                 'rounded-xl border border-slate-200 bg-slate-200 p-2 sm:p-4 max-h-[70vh]' => $standalone,
                 'career-pdf-scroll rounded-lg shadow-md ring-1 ring-slate-900/10 bg-slate-100' => ! $standalone,
             ])>
            <p role="status" @class([
                   'text-center text-slate-700',
                   'py-6 text-sm' => $standalone,
                   'grid place-items-center aspect-[210/297] p-2 text-xs sm:text-sm' => ! $standalone,
               ])
               data-error="{{ $error }}">
                {{ $isEn ? 'Loading PDF…' : 'Memuat PDF…' }}
            </p>
        </div>
    @else
        <img src="{{ $attachmentUrl }}" alt="{{ $description }}" loading="lazy" decoding="async"
             @class([
                 'block mx-auto max-w-full h-auto rounded-lg',
                 'max-h-[85vh] shadow-sm' => $standalone,
                 'max-h-[30rem] shadow-md ring-1 ring-slate-900/10' => ! $standalone,
             ])>
    @endif
    @unless($standalone)
        <button type="button" aria-haspopup="dialog" aria-label="{{ $action }} — {{ $jobTitle }}"
                @click="openPoster()" @class(['career-poster-button mt-2 font-bold', 'career-poster-trigger' => ! $isPdf])>
            <svg aria-hidden="true" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            {{ $action }}
        </button>
    @endunless

    <dialog x-ref="dialog" class="career-preview rounded-2xl bg-white shadow-2xl"
            aria-label="{{ $description }}" @click.self="$el.close()" @close="zoomed = false">
        <div class="flex items-center gap-3 px-4 py-3 bg-[#0B1526] text-white">
            <span class="flex-1 min-w-0 truncate text-sm sm:text-base font-bold">{{ $standalone ? $label : $jobTitle }}</span>
            @unless($isPdf)
                <button type="button" @click="zoomed = !zoomed" :aria-pressed="zoomed"
                        class="text-xs font-bold rounded-lg bg-white/10 hover:bg-white/20 px-3 py-2 cursor-pointer"
                        x-text="zoomed ? '{{ $isEn ? 'Zoom out' : 'Perkecil' }}' : '{{ $isEn ? 'Zoom in' : 'Perbesar' }}'"></button>
            @endunless
            <button type="button" autofocus aria-label="{{ $isEn ? 'Close' : 'Tutup' }}" @click="$refs.dialog.close()"
                    class="shrink-0 rounded-lg bg-white/10 hover:bg-white/20 p-2 cursor-pointer">
                <svg aria-hidden="true" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" />
                </svg>
            </button>
        </div>
        @if($isPdf)
            <div x-ref="preview" data-career-pdf="{{ $attachmentUrl }}" class="career-preview-content bg-slate-100"
                 role="region" aria-label="{{ $description }}" tabindex="0">
                <p role="status" class="py-6 text-center text-sm text-slate-700" data-error="{{ $error }}">
                    {{ $isEn ? 'Loading PDF…' : 'Memuat PDF…' }}
                </p>
            </div>
        @else
            <div x-ref="preview" class="career-preview-content" tabindex="0">
                <img src="{{ $attachmentUrl }}" alt="{{ $description }}" loading="lazy"
                     :class="{ 'is-zoomed': zoomed }" @click="zoomed = !zoomed">
            </div>
        @endif
    </dialog>
</div>
