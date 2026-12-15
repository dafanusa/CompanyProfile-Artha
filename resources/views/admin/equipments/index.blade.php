@extends('admin.layouts.app')

@section('title', 'Katalog Alat & Workshop')
@section('header', 'Katalog Alat Berat & Workshop')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">Daftar armada alat berat, mesin las, workshop fabrikasi, dan perangkat QA/QC.</p>
        <a href="{{ route('admin.equipments.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">+ Tambah Peralatan</a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Unit / Fasilitas</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5">Jumlah</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($equipments as $eq)
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $eq->name }}</div>
                            <div class="text-xs text-slate-500">{{ $eq->capacity_spec }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-slate-600">{{ $eq->category }}</td>
                        <td class="px-5 py-3.5 text-xs font-bold text-emerald-700">{{ $eq->quantity }} Unit</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">{{ $eq->condition_status }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.equipments.edit', $eq) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.equipments.destroy', $eq) }}" method="POST" class="inline" data-confirm="Hapus peralatan ini?" data-confirm-title="Hapus Peralatan">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $equipments->links() }}
@endsection
