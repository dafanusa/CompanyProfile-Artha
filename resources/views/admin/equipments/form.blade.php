@extends('admin.layouts.app')

@section('title', $equipment->exists ? 'Edit Peralatan' : 'Tambah Peralatan')
@section('header', $equipment->exists ? 'Edit Alat / Workshop' : 'Tambah Alat / Workshop')

@section('content')
    <form action="{{ $equipment->exists ? route('admin.equipments.update', $equipment) : route('admin.equipments.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($equipment->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Nama Alat / Workshop *</label>
                <input type="text" name="name" value="{{ old('name', $equipment->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kategori *</label>
                <input type="text" name="category" value="{{ old('category', $equipment->category ?: 'Alat Berat') }}" required placeholder="Alat Berat / Fabrikasi & Las / Pengujian & QA/QC" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kapasitas / Spesifikasi Ringkas *</label>
                <input type="text" name="capacity_spec" value="{{ old('capacity_spec', $equipment->capacity_spec) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Jumlah *</label>
                    <input type="number" name="quantity" min="1" value="{{ old('quantity', $equipment->quantity ?? 1) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Status Kondisi *</label>
                    <input type="text" name="condition_status" value="{{ old('condition_status', $equipment->condition_status ?: 'Siap Operasi') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Urutan</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $equipment->sort_order ?? 0) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Deskripsi Fungsi</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('description', $equipment->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <x-admin.image-upload name="image" label="Foto Unit / Workshop" :current="$equipment->image" />
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $equipment->exists ? $equipment->is_active : true))>
                <span>Aktif</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">Simpan</button>
            <a href="{{ route('admin.equipments.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold">Batal</a>
        </div>
    </form>

    @if($equipment->exists)
        <div class="mt-6 rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#0B1526]">Galeri Foto Alat ({{ $equipment->images->count() }})</h2>
                    <p class="text-xs text-slate-500">Tambah foto satu per satu. Pilih cover dan atur urutan tampil di website.</p>
                </div>
                <form x-data="galleryPhoto(typeof adminPhoto === 'function' ? adminPhoto : basicAdminPhoto)"
                      @submit="startUpload($event)" @pageshow.window="uploading = false"
                      action="{{ route('admin.equipments.images.store', $equipment) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <label for="tambah-foto-alat" class="inline-flex px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold cursor-pointer">+ Tambah Foto</label>
                    <x-admin.photo-input id="tambah-foto-alat" :auto-submit="true" />
                    <p class="text-xs text-rose-700" role="alert" x-show="error" x-text="error"></p>
                </form>
            </div>
            @if($equipment->images->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($equipment->images as $index => $image)
                        <div class="rounded-2xl border {{ $equipment->image === $image->image_path ? 'border-emerald-400 ring-2 ring-emerald-500/20' : 'border-slate-200' }} overflow-hidden bg-[#F8FAFC] flex flex-col">
                            <div class="relative h-40 bg-[#0B1526] overflow-hidden">
                                <img src="{{ asset($image->image_path) }}" alt="Foto alat {{ $index + 1 }}" class="w-full h-full object-cover">
                                <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-[#0B1526]/85 text-white text-[10px] font-bold">Foto #{{ $index + 1 }}</span>
                                @if($equipment->image === $image->image_path)
                                    <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[10px] font-extrabold shadow">Cover Utama</span>
                                @endif
                            </div>
                            <div class="p-3 space-y-2.5 bg-white flex-1 flex flex-col justify-between">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <form x-data="galleryPhoto(typeof adminPhoto === 'function' ? adminPhoto : basicAdminPhoto)" @submit="startUpload($event)" @pageshow.window="uploading = false" action="{{ route('admin.equipments.images.replace', [$equipment, $image]) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PATCH')
                                        <label for="ganti-foto-alat-{{ $image->id }}" class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-[#0B1526] text-[#0B1526] hover:text-white text-xs font-bold cursor-pointer">Ganti Foto</label>
                                        <x-admin.photo-input id="ganti-foto-alat-{{ $image->id }}" :auto-submit="true" />
                                        <p class="text-xs text-rose-700" role="alert" x-show="error" x-text="error"></p>
                                    </form>
                                    @if($equipment->image !== $image->image_path)
                                        <form action="{{ route('admin.equipments.images.cover', [$equipment, $image]) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 text-[11px] font-bold cursor-pointer">Jadikan Cover</button>
                                        </form>
                                    @endif
                                </div>
                                <div class="flex items-center justify-between gap-2 border-t border-slate-100 pt-2">
                                    <div class="flex items-center gap-1">
                                    @unless($loop->first)
                                        <form action="{{ route('admin.equipments.images.move', [$equipment, $image]) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="direction" value="up"><button class="px-2 py-1 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer" aria-label="Geser ke kiri">←</button></form>
                                    @endunless
                                    @unless($loop->last)
                                        <form action="{{ route('admin.equipments.images.move', [$equipment, $image]) }}" method="POST">@csrf @method('PATCH')<input type="hidden" name="direction" value="down"><button class="px-2 py-1 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer" aria-label="Geser ke kanan">→</button></form>
                                    @endunless
                                    </div>
                                    <form action="{{ route('admin.equipments.images.destroy', [$equipment, $image]) }}" method="POST" data-confirm="Hapus foto ini?" data-confirm-title="Hapus Foto Alat">
                                        @csrf @method('DELETE')
                                        <button class="px-2.5 py-1 rounded-md text-[11px] font-bold text-rose-600 hover:bg-rose-50 cursor-pointer">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-slate-500">Belum ada foto. Foto pertama otomatis menjadi cover.</p>
            @endif
        </div>
    @endif
@endsection
