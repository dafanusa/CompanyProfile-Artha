@extends('admin.layouts.app')

@section('title', $article->exists ? 'Edit Artikel' : 'Tulis Artikel')
@section('header', $article->exists ? 'Edit Artikel' : 'Tulis Artikel Baru')

@section('content')
    <form action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($article->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Judul Artikel *</label>
                <input type="text" name="title" value="{{ old('title', $article->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kategori *</label>
                <select name="article_category_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('article_category_id', $article->article_category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Nama Penulis *</label>
                <input type="text" name="author_name" value="{{ old('author_name', $article->author_name ?: auth()->user()->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Estimasi Baca (menit)</label>
                    <input type="number" name="reading_time_minutes" value="{{ old('reading_time_minutes', $article->reading_time_minutes ?? 4) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Tanggal Terbit</label>
                    <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Isi Artikel *</label>
            <textarea name="content" rows="8" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('content', $article->content) }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center">
            <x-admin.image-upload name="featured_image" label="Gambar Utama Artikel" :current="$article->featured_image" />
            <div class="flex items-center gap-6">
                <label class="flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->exists ? $article->is_published : true))>
                    <span>Terbitkan</span>
                </label>
                <label class="flex items-center gap-2 text-sm font-semibold">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured))>
                    <span>Jadikan Artikel Pilihan (Featured)</span>
                </label>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">Simpan Artikel</button>
            <a href="{{ route('admin.articles.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold">Batal</a>
        </div>
    </form>
@endsection
