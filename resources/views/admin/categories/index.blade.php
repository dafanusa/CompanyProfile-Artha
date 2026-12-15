@extends('admin.layouts.app')

@section('title', 'Kategori Proyek & Artikel')
@section('header', 'Kelola Kategori Proyek & Artikel')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Kategori Proyek -->
        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-2xs space-y-5">
            <div>
                <h2 class="text-base font-extrabold text-[#0B1526]">Kategori Proyek</h2>
                <p class="text-xs text-slate-500">Digunakan sebagai filter portofolio di halaman Aktivitas Proyek.</p>
            </div>

            <form action="{{ route('admin.categories.projects.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2.5">
                @csrf
                <input type="text" name="name" required placeholder="Nama kategori proyek baru..." class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer shrink-0">+ Tambah</button>
            </form>

            <div class="divide-y divide-slate-100">
                @foreach($projectCategories as $cat)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-bold text-[#0B1526]">{{ $cat->name }}</div>
                            <div class="text-[11px] text-slate-500">{{ $cat->projects_count }} proyek • slug: {{ $cat->slug }}</div>
                        </div>
                        <form action="{{ route('admin.categories.projects.destroy', $cat) }}" method="POST" data-confirm="Hapus kategori proyek ini?" data-confirm-title="Hapus Kategori Proyek">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Kategori Artikel -->
        <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-2xs space-y-5">
            <div>
                <h2 class="text-base font-extrabold text-[#0B1526]">Kategori Artikel & Insights</h2>
                <p class="text-xs text-slate-500">Digunakan pada filter artikel editorial.</p>
            </div>

            <form action="{{ route('admin.categories.articles.store') }}" method="POST" class="flex flex-col sm:flex-row gap-2.5">
                @csrf
                <input type="text" name="name" required placeholder="Nama kategori artikel baru..." class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold cursor-pointer shrink-0">+ Tambah</button>
            </form>

            <div class="divide-y divide-slate-100">
                @foreach($articleCategories as $cat)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div>
                            <div class="text-sm font-bold text-[#0B1526]">{{ $cat->name }}</div>
                            <div class="text-[11px] text-slate-500">{{ $cat->articles_count }} artikel • slug: {{ $cat->slug }}</div>
                        </div>
                        <form action="{{ route('admin.categories.articles.destroy', $cat) }}" method="POST" data-confirm="Hapus kategori artikel ini?" data-confirm-title="Hapus Kategori Artikel">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
