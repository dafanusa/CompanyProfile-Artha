@extends('admin.layouts.app')

@section('title', 'Kotak Masuk Penawaran')
@section('header', 'Kotak Masuk Pengajuan Penawaran')

@section('content')
    <div class="flex flex-wrap gap-2">
        @foreach(['' => 'Semua', 'new' => 'Baru', 'contacted' => 'Dihubungi', 'quoted' => 'Terkirim RAB', 'closed' => 'Selesai'] as $val => $lbl)
            <a href="{{ route('admin.inquiries.index', $val ? ['status' => $val] : []) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ ($status ?? '') === $val ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-white text-slate-700 border-slate-200' }}">
                {{ $lbl }}
            </a>
        @endforeach
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Pemohon</th>
                    <th class="px-5 py-3.5">Layanan</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Tanggal</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($inquiries as $inq)
                    <tr class="{{ is_null($inq->read_at) ? 'bg-emerald-50/40' : '' }}">
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">
                                {{ $inq->full_name }}
                                @if(is_null($inq->read_at))
                                    <span class="ml-1.5 px-2 py-0.5 rounded bg-emerald-500 text-[#0B1526] text-[10px] font-extrabold">BARU</span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500">{{ $inq->company_name ?: '-' }} • {{ $inq->phone }}@if($inq->email) • {{ $inq->email }}@endif</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-slate-700">{{ $inq->service->title ?? ($inq->service_interest ?: 'Umum') }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold uppercase bg-slate-100 text-slate-700">{{ $inq->status }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-500">{{ $inq->created_at->format('d M Y H:i') }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.inquiries.show', $inq) }}" class="text-xs font-bold text-emerald-600 hover:underline">Buka</a>
                            <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" class="inline" data-confirm="Hapus pengajuan ini?" data-confirm-title="Hapus Pengajuan Penawaran">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $inquiries->links() }}
@endsection
