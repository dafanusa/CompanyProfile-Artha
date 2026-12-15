@php
    $waRaw = $siteSettings['contact_whatsapp_raw'] ?? '6281342789071';
    $waMessage = ab_tr($siteSettings['whatsapp_prefill_message'] ?? 'Halo PT Artha Buana Primacoal, saya ingin berkonsultasi mengenai proyek konstruksi.');
    $waUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $waRaw) . '?text=' . urlencode($waMessage);
@endphp

<!-- Floating Scroll-to-Top + WhatsApp Buttons (Compact & Unobtrusive) -->
<div x-data="{ showTop: false }"
     x-init="showTop = window.scrollY > 420; window.addEventListener('scroll', () => { showTop = window.scrollY > 420 }, { passive: true })"
     class="fixed bottom-3 right-3 sm:bottom-4 sm:right-4 z-40 flex flex-col items-center gap-1.5">
    <!-- Scroll to Top Circular Button -->
    <button type="button"
            x-show="showTop"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-90"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-90"
            @click="window.scrollTo({ top: 0, behavior: 'smooth' })"
            aria-label="Kembali ke atas"
            title="Kembali ke atas"
            class="ab-touchable w-8 h-8 rounded-full bg-[#0B1526]/90 hover:bg-emerald-600 text-white border border-white/20 shadow-md flex items-center justify-center transition-all duration-200 hover:-translate-y-0.5 cursor-pointer">
        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
        </svg>
    </button>

    <div id="ab-floating-wa" class="flex items-center transition-transform duration-300">
        <a href="{{ $waUrl }}"
           target="_blank"
           rel="noopener noreferrer"
           aria-label="WhatsApp PT Artha Buana Primacoal"
           title="WhatsApp"
           class="relative w-9 h-9 rounded-full bg-emerald-600/95 hover:bg-emerald-500 text-white shadow-md shadow-emerald-950/30 ring-[1.5px] ring-white/75 flex items-center justify-center transition-all duration-200 hover:scale-105">
            <svg class="relative w-4.5 h-4.5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M20.52 3.48A11.86 11.86 0 0 0 12.06 0C5.46 0 .1 5.36.1 11.96c0 2.11.55 4.17 1.6 5.98L0 24l6.24-1.64a11.93 11.93 0 0 0 5.82 1.49h.01c6.6 0 11.96-5.36 11.96-11.96 0-3.19-1.24-6.19-3.51-8.41ZM12.07 21.82h-.01a9.9 9.9 0 0 1-5.04-1.38l-.36-.21-3.7.97.99-3.61-.24-.37a9.89 9.89 0 0 1-1.52-5.26c0-5.47 4.45-9.92 9.93-9.92 2.65 0 5.14 1.03 7.01 2.9a9.86 9.86 0 0 1 2.9 7.02c0 5.47-4.45 9.92-9.96 9.92Zm5.44-7.43c-.3-.15-1.76-.87-2.04-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.3.17-1.42-.07-.12-.27-.2-.57-.35Z"/>
            </svg>
        </a>
    </div>
</div>
