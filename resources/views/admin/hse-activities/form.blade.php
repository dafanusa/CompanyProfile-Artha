@extends('admin.layouts.app')

@section('title', $activity->exists ? 'Edit K3L' : 'Tambah K3L')
@section('header', $activity->exists ? 'Edit Aktivitas K3L' : 'Tambah Aktivitas K3L')

@section('content')
    <form action="{{ $activity->exists ? route('admin.hse-activities.update', $activity) : route('admin.hse-activities.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($activity->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Judul Kegiatan *</label>
                <input type="text" name="title" value="{{ old('title', $activity->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Badge Label *</label>
                <input type="text" name="badge_label" value="{{ old('badge_label', $activity->badge_label ?: 'AKTIF & PREVENTIF') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $activity->location) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $activity->sort_order ?? 0) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Deskripsi Singkat *</label>
            <textarea name="description" rows="3" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('description', $activity->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <x-admin.image-upload name="image" label="Foto Dokumentasi K3L" :current="$activity->image" />
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $activity->exists ? $activity->is_active : true))>
                <span>Aktif</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">Simpan</button>
            <a href="{{ route('admin.hse-activities.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold">Batal</a>
        </div>
    </form>
@endsection
