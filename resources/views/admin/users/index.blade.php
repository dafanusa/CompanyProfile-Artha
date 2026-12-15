@extends('admin.layouts.app')

@section('title', 'Kelola Pengguna & Role')
@section('header', 'Kelola Pengguna & Hak Akses')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-sm text-slate-600">Atur akun <strong>Super Admin</strong> (akses penuh semua menu) dan <strong>Admin</strong> (hanya Layanan, Alat Berat, Kotak Masuk Penawaran, Artikel, dan Aktivitas Proyek).</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shrink-0 self-start sm:self-auto">
            + Tambah Akun Admin
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-2xl bg-[#0B1526] text-white p-5 border border-slate-800">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-1 rounded-lg bg-emerald-500/20 border border-emerald-400/35 text-emerald-300 text-xs font-extrabold uppercase tracking-wider">Super Admin</span>
                <span class="text-xs text-slate-400 font-semibold">Akses Penuh</span>
            </div>
            <p class="mt-2.5 text-xs text-slate-300 leading-relaxed">
                Dapat mengakses seluruh menu portal ABP termasuk Pengaturan Website/Logo, Profil &amp; Sejarah, K3L, Sertifikasi, Struktur Organisasi, Mitra, Testimoni, FAQ, dan Pengelolaan Akun.
            </p>
        </div>

        <div class="rounded-2xl bg-white p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="px-2.5 py-1 rounded-lg bg-sky-100 border border-sky-200 text-sky-800 text-xs font-extrabold uppercase tracking-wider">Admin</span>
                <span class="text-xs text-slate-500 font-semibold">5 Menu Operasional</span>
            </div>
            <p class="mt-2.5 text-xs text-slate-600 leading-relaxed">
                Hanya dapat mengakses menu <strong>Layanan Spesialis</strong>, <strong>Alat Berat &amp; Workshop</strong>, <strong>Kotak Masuk Penawaran</strong>, <strong>Artikel &amp; Insights</strong>, dan <strong>Aktivitas Proyek</strong> (+ akun pribadinya).
            </p>
        </div>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Pengguna</th>
                    <th class="px-5 py-3.5">Jabatan</th>
                    <th class="px-5 py-3.5">Role</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $item)
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">
                                {{ $item->name }}
                                @if($item->id === auth()->id())
                                    <span class="ml-1.5 px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-bold">Anda</span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500">{{ $item->email }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-slate-600">{{ $item->job_title ?: '-' }}</td>
                        <td class="px-5 py-3.5">
                            @if($item->isSuperAdmin())
                                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-[#0B1526] text-emerald-400">
                                    Super Admin
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-sky-100 text-sky-800">
                                    Admin
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $item->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.users.edit', $item) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            @if($item->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $item) }}" method="POST" class="inline" data-confirm="Hapus akun pengguna {{ $item->name }}?" data-confirm-title="Hapus Akun Pengguna">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links() }}
@endsection
