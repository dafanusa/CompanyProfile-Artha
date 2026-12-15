@extends('admin.layouts.app')

@section('title', $partner->exists ? 'Edit Mitra' : 'Tambah Mitra')
@section('header', $partner->exists ? 'Edit Mitra / Klien' : 'Tambah Mitra / Klien')

@section('content')
    <form action="{{ $partner->exists ? route('admin.partners.update', $partner) : route('admin.partners.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($partner->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Nama Mitra / Perusahaan *</label>
                <input type="text" name="name" value="{{ old('name', $partner->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Sektor Industri</label>
                <input type="text" name="sector" value="{{ old('sector', $partner->sector) }}" placeholder="Logistik & Pergudangan" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Website URL (opsional)</label>
                <input type="url" name="website_url" value="{{ old('website_url', $partner->website_url) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $partner->sort_order ?? 0) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Divisi / Departemen Terkait (Opsional — 1 baris per item)</label>
            <textarea name="divisions_text" rows="4" placeholder="Facilities and Town Management Department&#10;General Construction & Special Project&#10;Geo Engineering&#10;Power Generation & Transmission (PGT)" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('divisions_text', is_array($partner->divisions) ? implode("\n", $partner->divisions) : '') }}</textarea>
            <p class="text-[11px] text-slate-500 mt-1">Jika diisi, daftar departemen/divisi akan ditampilkan rapi di bawah nama mitra pada halaman Beranda &amp; Profil.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <x-admin.image-upload name="logo" label="Logo Mitra (opsional)" :current="$partner->logo" previewClass="h-16 w-auto max-w-[160px] object-contain p-2" />
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $partner->exists ? $partner->is_active : true))>
                <span>Aktif</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">Simpan</button>
            <a href="{{ route('admin.partners.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold">Batal</a>
        </div>
    </form>
@endsection
