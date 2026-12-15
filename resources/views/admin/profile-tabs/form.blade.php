@extends('admin.layouts.app')

@section('title', 'Edit Tab Profil')
@section('header', 'Edit Tab: ' . $profileTab->tab_label)

@section('content')
    <form action="{{ route('admin.profile-tabs.update', $profileTab) }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Label Tab *</label>
                <input type="text" name="tab_label" value="{{ old('tab_label', $profileTab->tab_label) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Highlight / Tahun</label>
                <input type="text" name="highlight_metric" value="{{ old('highlight_metric', $profileTab->highlight_metric) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Subjudul Highlight</label>
                <input type="text" name="highlight_subtitle" value="{{ old('highlight_subtitle', $profileTab->highlight_subtitle) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Judul Utama *</label>
            <input type="text" name="title" value="{{ old('title', $profileTab->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Narasi *</label>
            <textarea name="narrative" rows="5" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('narrative', $profileTab->narrative) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Pencapaian Utama (1 per baris)</label>
            <textarea name="achievements_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('achievements_text', implode("\n", $profileTab->achievements ?? [])) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
            <x-admin.image-upload name="media_path" label="Gambar Tab Profil" :current="$profileTab->media_path" />
            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Tipe Media</label>
                    <select name="media_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="image" @selected(old('media_type', $profileTab->media_type) === 'image')>Gambar</option>
                        <option value="video" @selected(old('media_type', $profileTab->media_type) === 'video')>Video Embed URL</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Video Embed URL (opsional)</label>
                    <input type="url" name="video_url" value="{{ old('video_url', $profileTab->video_url) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Caption Kutipan Media</label>
            <textarea name="quote_caption" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('quote_caption', $profileTab->quote_caption) }}</textarea>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">Simpan Perubahan</button>
            <a href="{{ route('admin.profile-tabs.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold">Kembali</a>
        </div>
    </form>
@endsection
