@extends('admin.layouts.app')

@section('title', 'Struktur Organisasi')
@section('header', 'Struktur Organisasi / Pimpinan')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">Daftar jajaran pimpinan pada grid Struktur Organisasi.</p>
        <a href="{{ route('admin.team-members.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">+ Tambah Pimpinan</a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Urutan</th>
                    <th class="px-5 py-3.5">Nama</th>
                    <th class="px-5 py-3.5">Jabatan</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($members as $member)
                    <tr>
                        <td class="px-5 py-3.5 font-bold">{{ $member->sort_order }}</td>
                        <td class="px-5 py-3.5 font-bold text-slate-900">{{ $member->name }}</td>
                        <td class="px-5 py-3.5 text-emerald-700 font-semibold">{{ $member->position }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $member->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.team-members.edit', $member) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.team-members.destroy', $member) }}" method="POST" class="inline" data-confirm="Hapus anggota tim ini?" data-confirm-title="Hapus Anggota Tim">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $members->links() }}
@endsection
