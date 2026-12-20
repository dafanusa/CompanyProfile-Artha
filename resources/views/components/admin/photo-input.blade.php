@props(['name' => 'image', 'autoSubmit' => false])

@once
    <script>
        function galleryPhoto(createPhoto) {
            return {
                ...createPhoto(),
                uploading: false,
                startUpload(event) {
                    if (this.uploading || this.busy) {
                        event.preventDefault();
                        return;
                    }
                    this.uploading = true;
                },
            };
        }

        // Older bundles include Alpine but do not register the adminPhoto component.
        function basicAdminPhoto(current = null) {
            return {
                previewUrl: current,
                fileName: '',
                markedRemove: false,
                busy: false,
                error: '',
                handleFile(event, autoSubmit) {
                    const input = event.target;
                    const file = input.files[0];
                    if (!file || this.busy) return;

                    this.error = '';
                    if (this.previewUrl?.startsWith('blob:')) URL.revokeObjectURL(this.previewUrl);
                    this.previewUrl = current;
                    this.fileName = '';
                    if (file.size > Number(input.dataset.maxMb) * 1024 * 1024) {
                        this.error = 'Ukuran foto maksimal ' + input.dataset.maxMb + ' MB.';
                    } else if (/\.(heic|heif|svg|ico)$/i.test(file.name)) {
                        this.error = 'Konversi belum tersedia. Muat ulang halaman atau pilih foto JPG atau PNG.';
                    }
                    if (this.error) {
                        input.value = '';
                        return;
                    }
                    if (autoSubmit) {
                        input.form.requestSubmit();
                        return;
                    }
                    this.markedRemove = false;
                    this.fileName = file.name;
                    this.previewUrl = URL.createObjectURL(file);
                },
            };
        }
    </script>
@endonce

<input {{ $attributes->only('id') }} type="file" name="{{ $name }}"
       accept="{{ \App\Support\AdminPhoto::ACCEPT }}"
       data-max-mb="{{ \App\Support\AdminPhoto::MAX_MB }}"
       data-max-edge="{{ \App\Support\AdminPhoto::MAX_EDGE }}"
       @click="if (busy @if($autoSubmit) || uploading @endif) $event.preventDefault()"
       @change="handleFile($event, @js($autoSubmit))"
       class="hidden">
@if($autoSubmit)
    <p x-cloak x-show="busy || uploading" class="mt-1 text-xs text-slate-600" role="status"
       x-text="uploading ? 'Mengunggah foto…' : 'Memproses foto…'"></p>
@endif
