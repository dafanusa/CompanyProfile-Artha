@extends('admin.layouts.app')

@section('title', $career->exists ? 'Edit Lowongan Karir' : 'Tambah Lowongan Karir')
@section('header', $career->exists ? 'Edit Lowongan Karir' : 'Tambah Lowongan Karir')

@section('content')
    <div class="max-w-3xl rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
        <form action="{{ $career->exists ? route('admin.careers.update', $career) : route('admin.careers.store') }}" method="POST" class="space-y-5">
            @csrf
            @if($career->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Judul Posisi *</label>
                    <input type="text" name="title" value="{{ old('title', $career->title) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Divisi / Departemen *</label>
                    <input type="text" name="department" value="{{ old('department', $career->department) }}" required placeholder="Contoh: Engineering & Konstruksi"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('department') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Tipe Pekerjaan *</label>
                    <select name="employment_type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="Full-Time" @selected(old('employment_type', $career->employment_type) === 'Full-Time')>Full-Time</option>
                        <option value="Kontrak Proyek" @selected(old('employment_type', $career->employment_type) === 'Kontrak Proyek')>Kontrak Proyek</option>
                        <option value="Magang / OAP Training" @selected(old('employment_type', $career->employment_type) === 'Magang / OAP Training')>Magang / OAP Training</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Lokasi Penempatan *</label>
                    <input type="text" name="location" value="{{ old('location', $career->location ?: 'Kuala Kencana, Timika') }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Pengalaman</label>
                    <input type="text" name="experience_level" value="{{ old('experience_level', $career->experience_level) }}" placeholder="Contoh: Min. 2 Tahun"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Batas Lamaran</label>
                    <input type="date" name="closing_date" value="{{ old('closing_date', optional($career->closing_date)->format('Y-m-d')) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Urutan Tampil</label>
                    <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $career->sort_order ?? 0) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <div>
                <label for="application_documents_text" class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Persyaratan Berkas Lamaran (1 berkas per baris)</label>
                <textarea id="application_documents_text" name="application_documents_text" rows="4"
                          placeholder="Surat lamaran kerja&#10;CV terbaru&#10;Salinan ijazah terakhir"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('application_documents_text', implode("\n", $career->application_documents ?? [])) }}</textarea>
                @error('application_documents_text') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Ringkasan Pekerjaan</label>
                <textarea name="summary" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('summary', $career->summary) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kualifikasi &amp; Persyaratan (1 poin per baris)</label>
                <textarea name="requirements_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">{{ old('requirements_text', is_array($career->requirements) ? implode("\n", $career->requirements) : '') }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $career->is_active ?? true))
                       class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span>Tampilkan Lowongan di Halaman Karir</span>
            </label>

            <div class="pt-4 flex items-center gap-3 border-t border-slate-100">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">
                    {{ $career->exists ? 'Simpan Perubahan' : 'Terbitkan Lowongan' }}
                </button>
                <a href="{{ route('admin.careers.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
