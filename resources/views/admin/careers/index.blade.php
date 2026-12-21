@extends('admin.layouts.app')

@section('title', 'Kelola Karir & Pelamar')
@section('header', 'Lowongan Karir & Pelamar Masuk')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <p class="text-sm text-slate-600">Kelola daftar lowongan pekerjaan serta lamaran &amp; CV kandidat yang masuk.</p>
        <a href="{{ route('admin.careers.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shrink-0 self-start sm:self-auto">
            + Tambah Lowongan
        </a>
    </div>

    <!-- Daftar Lowongan -->
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1526]">Daftar Lowongan Kerja</h2>
            <span class="text-xs font-bold text-slate-500">{{ $careers->total() }} lowongan</span>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Urutan</th>
                    <th class="px-5 py-3">Posisi &amp; Lokasi</th>
                    <th class="px-5 py-3">Divisi &amp; Tipe</th>
                    <th class="px-5 py-3">Pelamar</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($careers as $career)
                    @php($displayTitle = $career->isFileOnly() ? ($career->hasPdfAttachment() ? 'PDF' : 'Poster').' lowongan #'.$career->id : $career->title)
                    <tr>
                        <td class="px-5 py-3.5 font-bold">{{ $career->sort_order }}</td>
                        @if($career->isFileOnly())
                            <td colspan="3" class="px-5 py-3.5">
                                <a href="{{ route('careers.attachment', $career) }}" target="_blank" rel="noopener"
                                   class="font-bold text-emerald-700 hover:underline">{{ $displayTitle }} ↗</a>
                                <div class="text-xs text-slate-500">{{ $career->created_at?->format('d/m/Y H:i') }}</div>
                            </td>
                        @else
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $career->title }}</div>
                            <div class="text-xs text-slate-500">{{ $career->location }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs">
                            <div class="font-bold text-slate-700">{{ $career->department }}</div>
                            <div class="text-slate-500">{{ $career->employment_type }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-bold text-emerald-700">{{ $career->applications_count }} pelamar</td>
                        @endif
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $career->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                {{ $career->is_active ? 'Aktif' : 'Ditutup' }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.careers.edit', $career) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.careers.destroy', $career) }}" method="POST" class="inline" data-confirm="Hapus {{ $displayTitle }}?" data-confirm-title="Hapus Lowongan Karir">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-slate-500">Belum ada lowongan karir.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $careers->links() }}

    <!-- Daftar Lamaran Masuk -->
    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto mt-6">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1526]">Lamaran &amp; CV Pelamar Masuk</h2>
            <span class="text-xs font-bold text-slate-500">{{ $applications->total() }} lamaran</span>
        </div>
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3">Kandidat</th>
                    <th class="px-5 py-3">Posisi Dilamar</th>
                    <th class="px-5 py-3">Pengalaman</th>
                    <th class="px-5 py-3">CV</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($applications as $app)
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $app->full_name }}</div>
                            <div class="text-xs text-slate-500">{{ $app->phone }} • {{ $app->email }}</div>
                            @if($app->domicile)
                                <div class="text-[11px] text-slate-400">{{ $app->domicile }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-xs font-bold text-[#0B1526]">{{ $app->position_title }}</td>
                        <td class="px-5 py-3.5 text-xs text-slate-600 max-w-xs">{{ \Illuminate\Support\Str::limit($app->experience_summary, 110) }}</td>
                        <td class="px-5 py-3.5">
                            <div class="flex flex-wrap items-center gap-1.5">
                                @if($app->cv_path)
                                    <a href="{{ asset($app->cv_path) }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold hover:bg-emerald-100">
                                        Unduh CV ↗
                                    </a>
                                @endif
                                @if($app->drive_file_url)
                                    <a href="{{ $app->drive_file_url }}" target="_blank" rel="noopener"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-sky-50 text-sky-700 border border-sky-200 text-xs font-bold hover:bg-sky-100">
                                        Drive ↗
                                    </a>
                                @endif
                                @if(!$app->cv_path && !$app->drive_file_url)
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-5 py-3.5">
                            <form action="{{ route('admin.careers.applications.update', $app) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="px-2.5 py-1 rounded-lg border border-slate-300 text-xs font-bold bg-white">
                                    <option value="new" @selected($app->status === 'new')>Baru</option>
                                    <option value="reviewed" @selected($app->status === 'reviewed')>Ditinjau</option>
                                    <option value="shortlisted" @selected($app->status === 'shortlisted')>Wawancara</option>
                                    <option value="rejected" @selected($app->status === 'rejected')>Ditolak</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <form action="{{ route('admin.careers.applications.destroy', $app) }}" method="POST" class="inline" data-confirm="Hapus data lamaran {{ $app->full_name }}?" data-confirm-title="Hapus Lamaran Pelamar">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-5 py-6 text-center text-slate-500">Belum ada lamaran kandidat masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $applications->links() }}
@endsection
