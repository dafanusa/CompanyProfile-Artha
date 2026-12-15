@extends('admin.layouts.app')

@section('title', 'Newsletter Subscribers')
@section('header', 'Pelanggan Newsletter')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex gap-2">
            <a href="{{ route('admin.subscribers.index') }}" class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ empty($status) ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-white text-slate-700 border-slate-200' }}">Semua</a>
            <a href="{{ route('admin.subscribers.index', ['status' => 'active']) }}" class="px-3.5 py-2 rounded-xl text-xs font-bold border {{ $status === 'active' ? 'bg-[#0B1526] text-white border-[#0B1526]' : 'bg-white text-slate-700 border-slate-200' }}">Aktif</a>
        </div>
        <a href="{{ route('admin.subscribers.export') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">
            Ekspor CSV Aktif
        </a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Email</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Tanggal Langganan</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($subscribers as $sub)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-slate-900">{{ $sub->email }}</td>
                        <td class="px-5 py-3.5">
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold {{ $sub->status === 'active' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $sub->status }}</span>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-500">{{ optional($sub->subscribed_at)->format('d M Y H:i') }}</td>
                        <td class="px-5 py-3.5 text-right">
                            <form action="{{ route('admin.subscribers.destroy', $sub) }}" method="POST" class="inline" data-confirm="Hapus subscriber ini?" data-confirm-title="Hapus Subscriber">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $subscribers->links() }}
@endsection
