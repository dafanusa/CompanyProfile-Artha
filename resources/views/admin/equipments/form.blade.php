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
@endsection
