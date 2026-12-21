import { getDocument, GlobalWorkerOptions } from 'pdfjs-dist/legacy/build/pdf.mjs';
import workerUrl from 'pdfjs-dist/legacy/build/pdf.worker.min.mjs?worker&url';

GlobalWorkerOptions.workerSrc = workerUrl;

function setupPagination(viewer, controls) {
    const pages = viewer.children;
    if (pages.length < 2) return;

    const prev = controls.querySelector('[data-pdf-prev]');
    const next = controls.querySelector('[data-pdf-next]');
    const count = controls.querySelector('[data-pdf-count]');
    const link = viewer.parentElement.querySelector('[data-attachment-link]');
    let current = 0;

    function goTo(index) {
        pages[current].hidden = true;
        current = index;
        pages[current].hidden = false;
        link.hash = `page=${current + 1}`;
        count.textContent = `${current + 1}/${pages.length}`;
        prev.disabled = current === 0;
        next.disabled = current === pages.length - 1;
    }

    prev.addEventListener('click', () => goTo(current - 1));
    next.addEventListener('click', () => goTo(current + 1));
    goTo(0);
    controls.hidden = false;
}

export async function showPdf(viewer) {
    const status = viewer.querySelector('[role="status"]');
    if (!status) return;
    const pdf = await getDocument({ url: viewer.dataset.careerPdf }).promise;
    const firstPage = await pdf.getPage(1);
    if (!viewer.contains(status)) {
        await pdf.destroy();
        return;
    }
    const size = firstPage.getViewport({ scale: 1 });
    const tasks = new Map();

    async function paint(slot) {
        const page = await pdf.getPage(Number(slot.dataset.page));
        if (!tasks.has(slot) || !slot.clientWidth) return;

        const { width, height } = page.getViewport({ scale: 1 });
        slot.style.aspectRatio = width + ' / ' + height;
        const scale = Math.min(slot.clientWidth * 2 / width, Math.sqrt(4000000 / (width * height)));
        const viewport = page.getViewport({ scale });
        const canvas = document.createElement('canvas');
        canvas.width = Math.ceil(viewport.width);
        canvas.height = Math.ceil(viewport.height);
        canvas.className = 'block w-full h-full';
        slot.replaceChildren(canvas);

        const task = page.render({ canvas, viewport });
        tasks.set(slot, task);
        await task.promise;
    }

    // Keep only visible pages in memory, including when a department filter hides the job.
    const observer = new IntersectionObserver(entries => {
        for (const { target, isIntersecting } of entries) {
            if (!isIntersecting) {
                tasks.get(target)?.cancel();
                tasks.delete(target);
                target.replaceChildren();
                continue;
            }

            tasks.set(target, null);
            paint(target).catch(error => {
                if (error.name !== 'RenderingCancelledException') {
                    target.textContent = status.dataset.error;
                }
            });
        }
    });

    const controls = viewer.parentElement.querySelector('[data-pdf-controls]');
    const pages = document.createDocumentFragment();
    for (let i = 1; i <= pdf.numPages; i++) {
        const slot = document.createElement('div');
        slot.dataset.page = i;
        slot.className = controls ? 'w-full bg-white' : 'bg-white shadow-sm mx-auto max-w-4xl mb-3 last:mb-0';
        slot.hidden = !!controls && i > 1;
        slot.style.aspectRatio = size.width + ' / ' + size.height;
        pages.append(slot);
        observer.observe(slot);
    }
    viewer.replaceChildren(pages);
    if (controls) setupPagination(viewer, controls);
}
