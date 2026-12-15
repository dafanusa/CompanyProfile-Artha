@extends('admin.layouts.app')

@section('title', $member->exists ? 'Edit Pimpinan' : 'Tambah Pimpinan')
@section('header', $member->exists ? 'Edit Pimpinan' : 'Tambah Pimpinan Baru')

@section('content')
    <form action="{{ $member->exists ? route('admin.team-members.update', $member) : route('admin.team-members.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($member->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $member->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Jabatan *</label>
                <input type="text" name="position" value="{{ old('position', $member->position) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Departemen</label>
                <input type="text" name="department" value="{{ old('department', $member->department) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Urutan</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $member->sort_order ?? 0) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Bio Singkat</label>
            <textarea name="bio" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('bio', $member->bio) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <x-admin.image-upload name="photo" label="Foto Portrait Pimpinan" :current="$member->photo" previewClass="h-28 w-24 object-cover" />
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $member->exists ? $member->is_active : true))>
                <span>Tampilkan di Struktur Organisasi</span>
            </label>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">Simpan</button>
            <a href="{{ route('admin.team-members.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold">Batal</a>
        </div>
    </form>
@endsection
