@extends('admin.layouts.app')

@section('title', $faq->exists ? 'Edit FAQ' : 'Tambah FAQ')
@section('header', $faq->exists ? 'Edit FAQ' : 'Tambah FAQ Baru')

@section('content')
    <form action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}"
          method="POST"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($faq->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="md:col-span-2">
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Pertanyaan *</label>
                <input type="text" name="question" value="{{ old('question', $faq->question) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kategori *</label>
                <input type="text" name="category" value="{{ old('category', $faq->category ?: 'Umum') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Jawaban *</label>
            <textarea name="answer" rows="4" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('answer', $faq->answer) }}</textarea>
        </div>

        <div class="flex items-center gap-6">
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $faq->exists ? $faq->is_active : true))>
                <span>Aktif</span>
            </label>
            <div class="flex items-center gap-2 text-sm">
                <span class="font-semibold">Urutan:</span>
                <input type="number" name="sort_order" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" class="w-20 px-3 py-1.5 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">Simpan</button>
            <a href="{{ route('admin.faqs.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold">Batal</a>
        </div>
    </form>
@endsection
