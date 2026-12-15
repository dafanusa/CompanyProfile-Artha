@extends('admin.layouts.app')

@section('title', 'Kelola Artikel')
@section('header', 'Insights & Artikel')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.articles.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ empty($categoryId) ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-white text-slate-700 border-slate-200' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('admin.articles.index', ['category_id' => $cat->id]) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ (int)$categoryId === $cat->id ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-white text-slate-700 border-slate-200' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.articles.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">+ Tulis Artikel</a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Judul</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Views</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($articles as $article)
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">
                                {{ $article->title }}
                                @if($article->is_featured)
                                    <span class="ml-1.5 px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase">Featured</span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500">{{ $article->author_name }} • {{ optional($article->published_at)->format('d M Y') }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-slate-600">{{ $article->category->name ?? '-' }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $article->is_published ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $article->is_published ? 'Terbit' : 'Draft' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-bold text-slate-600">{{ $article->views_count }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="inline" data-confirm="Hapus artikel ini?" data-confirm-title="Hapus Artikel">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $articles->links() }}
@endsection
