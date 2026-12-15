@extends('admin.layouts.app')

@section('title', 'Mitra & Klien')
@section('header', 'Mitra Industri & Klien')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">Daftar mitra dan klien yang tampil pada strip kepercayaan.</p>
        <a href="{{ route('admin.partners.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">+ Tambah Mitra</a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Urutan</th>
                    <th class="px-5 py-3.5">Nama Mitra / Klien</th>
                    <th class="px-5 py-3.5">Sektor</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($partners as $partner)
                    <tr>
                        <td class="px-5 py-3.5 font-bold">{{ $partner->sort_order }}</td>
                        <td class="px-5 py-3.5 font-bold text-slate-900">
                            <div class="flex items-center gap-3">
                                @if($partner->logo)
                                    <div class="w-12 h-9 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center p-1 shrink-0">
                                        <img src="{{ asset($partner->logo) }}" alt="{{ $partner->name }}" class="max-h-7 max-w-10 object-contain">
                                    </div>
                                @endif
                                <div>{{ $partner->name }}</div>
                            </div>
                            @if(!empty($partner->divisions))
                                <div class="mt-1 flex flex-wrap gap-1">
                                    @foreach($partner->divisions as $div)
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 text-[10px] font-semibold">{{ $div }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">{{ $partner->sector ?: '-' }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $partner->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $partner->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.partners.edit', $partner) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" class="inline" data-confirm="Hapus mitra ini?" data-confirm-title="Hapus Mitra Strategis">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $partners->links() }}
@endsection
