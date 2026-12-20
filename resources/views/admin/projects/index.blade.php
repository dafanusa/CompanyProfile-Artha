@extends('admin.layouts.app')

@section('title', 'Kelola Proyek & Galeri')
@section('header', 'Aktivitas Proyek & Galeri')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.projects.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ empty($categoryId) ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-white text-slate-700 border-slate-200' }}">Semua</a>
            @foreach($categories as $cat)
                <a href="{{ route('admin.projects.index', ['category_id' => $cat->id]) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ (int)$categoryId === $cat->id ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-white text-slate-700 border-slate-200' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
        <a href="{{ route('admin.projects.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">
            + Tambah Proyek
        </a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Proyek</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Jenis Pekerjaan</th>
                    <th class="px-5 py-3.5">Galeri</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($projects as $project)
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $project->title }}</div>
                            <div class="text-xs text-slate-500">{{ $project->location }} ({{ $project->completion_year }})</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-slate-600">{{ $project->category->name ?? '-' }}</td>
                        <td class="px-5 py-3.5">
                            <x-work-type-badge :type="$project->work_type" locale="id" class="text-xs font-bold" />
                        </td>
                        <td class="px-5 py-3.5 text-xs font-bold text-emerald-600">{{ $project->images_count }} Foto</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $project->status === 'ongoing' ? 'bg-emerald-100 text-emerald-800' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $project->status === 'ongoing' ? 'Berjalan' : 'Selesai' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit & Galeri</a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST" class="inline" data-confirm="Hapus proyek beserta seluruh fotonya?" data-confirm-title="Hapus Proyek">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $projects->links() }}
@endsection
