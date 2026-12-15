@extends('admin.layouts.app')

@section('title', $service->exists ? 'Edit Layanan' : 'Tambah Layanan')
@section('header', $service->exists ? 'Edit Layanan: ' . $service->title : 'Tambah Layanan Baru')

@section('content')
    <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($service->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Judul Layanan *</label>
                <input type="text" name="title" value="{{ old('title', $service->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Label Kategori</label>
                <input type="text" name="category_label" value="{{ old('category_label', $service->category_label) }}" placeholder="STRUCTURAL STEEL" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Slug (opsional)</label>
                <input type="text" name="slug" value="{{ old('slug', $service->slug) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Ikon</label>
                    <select name="icon" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        @foreach(['building-office-2', 'bolt', 'map', 'wrench-screwdriver', 'cube', 'cog-6-tooth', 'shield-check'] as $ic)
                            <option value="{{ $ic }}" @selected(old('icon', $service->icon) === $ic)>{{ $ic }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Urutan</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Deskripsi Singkat *</label>
            <textarea name="short_description" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('short_description', $service->short_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Deskripsi Lengkap *</label>
            <textarea name="description" rows="5" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Lingkup Pekerjaan (1 per baris)</label>
                <textarea name="scope_of_work_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('scope_of_work_text', implode("\n", $service->scope_of_work ?? [])) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Standar Teknis (1 per baris)</label>
                <textarea name="technical_standards_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('technical_standards_text', implode("\n", $service->technical_standards ?? [])) }}</textarea>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <x-admin.image-upload name="image" label="Foto Layanan" :current="$service->image" />
            <div class="flex items-center gap-6">
                <label class="flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->exists ? $service->is_active : true))>
                    <span>Aktif</span>
                </label>
                <label class="flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->exists ? $service->is_featured : true))>
                    <span>Featured</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">Simpan Layanan</button>
            <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold">Batal</a>
        </div>
    </form>
@endsection
