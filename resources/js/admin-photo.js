// Resize before uploading so high-resolution originals need less bandwidth and
// server memory. PHP always encodes the final WebP from the uploaded pixels.
async function preparePhoto(file, maxEdge) {
    const heif = /\.(heic|heif)$/i.test(file.name) || /^image\/hei[cf]/.test(file.type);
    const url = URL.createObjectURL(file);
    let image = new Image();
    try {
        image.src = url;
        try {
            await image.decode();
        } catch (error) {
            if (!heif) throw error;
            const { heicTo } = await import('heic-to');
            image = await heicTo({ blob: file, type: 'bitmap' });
        }

        const width = image.naturalWidth || image.width;
        const height = image.naturalHeight || image.height;
        const scale = Math.min(1, maxEdge / Math.max(width, height));
        if (scale === 1 && file.size <= 2 * 1024 * 1024 && /\.(png|gif|bmp)$/i.test(file.name)) {
            return file;
        }

        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(width * scale));
        canvas.height = Math.max(1, Math.round(height * scale));
        const context = canvas.getContext('2d');
        context.imageSmoothingQuality = 'high';
        context.drawImage(image, 0, 0, canvas.width, canvas.height);

        // Preserve transparency for logos. JPEG photos are already oriented by the browser.
        const jpeg = heif || /\.(jpe?g|jfif|pjpeg|pjp)$/i.test(file.name);
        const blob = await new Promise(resolve => canvas.toBlob(resolve, jpeg ? 'image/jpeg' : 'image/png', 0.96));
        if (!blob) throw new Error('Unable to resize image');

        return new File([blob], jpeg ? 'foto.jpg' : 'foto.png', { type: blob.type });
    } finally {
        image.close?.();
        URL.revokeObjectURL(url);
    }
}

export default function adminPhoto(current = null) {
    return {
        previewUrl: current,
        fileName: '',
        markedRemove: false,
        busy: false,
        error: '',
        destroy() {
            if (this.previewUrl?.startsWith('blob:')) URL.revokeObjectURL(this.previewUrl);
        },
        async handleFile(event, autoSubmit = false) {
            const input = event.target;
            const file = input.files[0];
            if (!file || this.busy) return;

            this.destroy();
            this.previewUrl = current;
            this.fileName = '';
            this.markedRemove = false;
            this.error = '';
            const maxMB = Number(input.dataset.maxMb);
            if (file.size > maxMB * 1024 * 1024) {
                input.value = '';
                this.error = 'Ukuran foto maksimal ' + maxMB + ' MB.';
                return;
            }

            this.busy = true;
            let submitAfterProcessing = autoSubmit;
            const wait = event => {
                event.preventDefault();
                submitAfterProcessing = true;
            };
            input.form.addEventListener('submit', wait);
            try {
                const prepared = await preparePhoto(file, Number(input.dataset.maxEdge));
                if (prepared !== file) {
                    const transfer = new DataTransfer();
                    transfer.items.add(prepared);
                    input.files = transfer.files;
                }
                this.fileName = file.name;
                this.previewUrl = URL.createObjectURL(prepared);
            } catch {
                input.value = '';
                this.error = 'Foto tidak dapat diproses. Coba pilih ulang atau simpan sebagai JPG atau PNG.';
                return;
            } finally {
                this.busy = false;
                input.form.removeEventListener('submit', wait);
            }
            if (submitAfterProcessing) input.form.requestSubmit();
        },
    };
}
