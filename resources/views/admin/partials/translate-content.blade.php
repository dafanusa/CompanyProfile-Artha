<div id="ab-translation" hidden class="rounded-xl bg-white border border-slate-200 p-4 text-sm text-slate-700">
    <span role="status" aria-live="polite"></span>
    <button type="button" hidden class="ml-2 font-bold text-emerald-700 hover:underline cursor-pointer"></button>
</div>
<script>
(() => {
    const box = document.getElementById('ab-translation');
    const status = box.querySelector('span');
    const button = box.querySelector('button');
    const url = @js(route('admin.translations.index', $module));
    const languages = { sourceLanguage: 'id', targetLanguage: 'en' };
    let pending;

    function show(message, action = '', callback = null) {
        box.hidden = false;
        status.textContent = message;
        button.hidden = !action;
        button.textContent = action;
        button.onclick = callback;
    }

    async function request(translations) {
        const response = await fetch(url, {
            method: translations ? 'POST' : 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: translations ? JSON.stringify({ translations }) : undefined
        });
        if (!response.ok) throw new Error('Translation request failed');
        return response.json();
    }

    async function run() {
        let translator;
        try {
            show('Menyiapkan terjemahan bahasa Inggris…');
            translator = await Translator.create({
                ...languages,
                monitor(monitor) {
                    monitor.addEventListener('downloadprogress', event => {
                        show('Mengunduh paket bahasa di perangkat ini ' + Math.round(event.loaded * 100) + '%');
                    });
                }
            });
            let total = 0;
            while (pending.length) {
                const batch = {};
                for (const [key, source] of pending) {
                    show('Menerjemahkan konten ke bahasa Inggris… ' + total + ' teks selesai. Tunggu sebelum menutup halaman.');
                    const chunks = source.match(/[\s\S]{1,1600}(?:\s+|$)|[\s\S]{1,1600}/gu);
                    const parts = [];
                    for (const chunk of chunks) {
                        if (!chunk.trim()) continue;
                        parts.push((await translator.translate(chunk.trim())).trim());
                    }
                    batch[key] = parts.join(' ').trim();
                    if (!batch[key]) throw new Error('Empty translation');
                    total++;
                }
                const { saved } = await request(batch);
                pending = Object.entries(await request());
                if (!saved && pending.some(([key]) => key in batch)) throw new Error('Translation not saved');
            }
            show('Terjemahan bahasa Inggris sudah tersimpan.');
        } catch (error) {
            show('Terjemahan belum selesai. Teks Indonesia tetap tersimpan.', 'Coba lagi', check);
        } finally {
            translator?.destroy();
        }
    }

    async function check() {
        try {
            pending = Object.entries(await request());
            if (!pending.length) {
                box.hidden = true;
                return;
            }
            const availability = window.Translator ? await Translator.availability(languages) : 'unavailable';
            if (availability === 'unavailable') {
                show('Ada konten yang belum diterjemahkan. Buka menu ini di Chrome desktop yang mendukung penerjemah lokal.');
            } else if (availability === 'available') {
                await run();
            } else {
                show('Chrome perlu menyiapkan paket bahasa Indonesia–Inggris untuk konten ini.', 'Aktifkan terjemahan', run);
            }
        } catch (error) {
            show('Status terjemahan belum dapat diperiksa.', 'Coba lagi', check);
        }
    }
    check();
})();
</script>
