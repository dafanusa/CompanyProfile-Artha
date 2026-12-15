@extends('admin.layouts.app')

@section('title', 'Aktivitas Komitmen K3L')
@section('header', 'Dokumentasi Komitmen K3L')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">Kartu dokumentasi keselamatan kerja di section Komitmen K3L.</p>
        <a href="{{ route('admin.hse-activities.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">+ Tambah Dokumentasi</a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Judul</th>
                    <th class="px-5 py-3.5">Badge</th>
                    <th class="px-5 py-3.5">Lokasi</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($activities as $act)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-slate-900">{{ $act->title }}</td>
                        <td class="px-5 py-3.5"><span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">{{ $act->badge_label }}</span></td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">{{ $act->location }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.hse-activities.edit', $act) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.hse-activities.destroy', $act) }}" method="POST" class="inline" data-confirm="Hapus aktivitas K3L ini?" data-confirm-title="Hapus Aktivitas K3L">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $activities->links() }}
@endsection
