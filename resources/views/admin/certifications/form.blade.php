@extends('admin.layouts.app')

@section('title', $certification->exists ? 'Edit Sertifikasi' : 'Tambah Sertifikasi')
@section('header', $certification->exists ? 'Edit Sertifikasi' : 'Tambah Sertifikasi')

@section('content')
    <form action="{{ $certification->exists ? route('admin.certifications.update', $certification) : route('admin.certifications.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($certification->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Nama Sertifikasi *</label>
                <input type="text" name="name" value="{{ old('name', $certification->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kode / Nomor</label>
                <input type="text" name="code" value="{{ old('code', $certification->code) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Penerbit / Keterangan</label>
                <input type="text" name="issuer" value="{{ old('issuer', $certification->issuer) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kategori *</label>
                <select name="category" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    @foreach(['mutu' => 'Mutu', 'k3' => 'K3L', 'kompetensi' => 'Kompetensi', 'badan_usaha' => 'Badan Usaha (SBU)'] as $val => $lbl)
                        <option value="{{ $val }}" @selected(old('category', $certification->category) === $val)>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('description', $certification->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <x-admin.image-upload name="badge_image" label="Logo Badge Sertifikasi (opsional)" :current="$certification->badge_image" previewClass="h-16 w-16 object-contain p-1" />
            <div class="flex flex-wrap items-center gap-6">
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $certification->exists ? $certification->is_active : true))>
                <span>Aktif</span>
            </label>
            <div class="flex items-center gap-2 text-sm">
                <span class="font-semibold">Urutan:</span>
                <input type="number" name="sort_order" value="{{ old('sort_order', $certification->sort_order ?? 0) }}" class="w-20 px-3 py-1.5 rounded-lg border border-slate-300 text-sm">
            </div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">Simpan</button>
            <a href="{{ route('admin.certifications.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold">Batal</a>
        </div>
    </form>
@endsection
