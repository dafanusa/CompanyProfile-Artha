@extends('admin.layouts.app')

@section('title', 'Kelola Layanan Spesialis')
@section('header', 'Layanan Spesialis EPC')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">Daftar bidang pelayanan spesialis yang tampil di halaman depan.</p>
        <a href="{{ route('admin.services.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">
            + Tambah Layanan
        </a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Urutan</th>
                    <th class="px-5 py-3.5">Layanan</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($services as $service)
                    <tr>
                        <td class="px-5 py-3.5 font-bold">{{ $service->sort_order }}</td>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $service->title }}</div>
                            <div class="text-xs text-slate-500 line-clamp-1">{{ $service->short_description }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-bold text-slate-600">{{ $service->category_label }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $service->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.services.edit', $service) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline" data-confirm="Hapus layanan ini?" data-confirm-title="Hapus Layanan Spesialis">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $services->links() }}
@endsection
