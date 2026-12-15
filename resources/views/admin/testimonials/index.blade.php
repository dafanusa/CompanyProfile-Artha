@extends('admin.layouts.app')

@section('title', 'Testimoni Rekanan')
@section('header', 'Testimoni Rekanan & Klien')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">Testimoni mitra dan pemilik proyek.</p>
        <a href="{{ route('admin.testimonials.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">+ Tambah Testimoni</a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Klien</th>
                    <th class="px-5 py-3.5">Kutipan</th>
                    <th class="px-5 py-3.5">Rating</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($testimonials as $item)
                    <tr>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $item->client_name }}</div>
                            <div class="text-xs text-slate-500">{{ $item->client_position }} — {{ $item->company_name }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs text-slate-600 max-w-md line-clamp-2">{{ $item->quote }}</td>
                        <td class="px-5 py-3.5 text-xs font-bold text-emerald-600">{{ $item->rating }}/5</td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.testimonials.edit', $item) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" class="inline" data-confirm="Hapus testimoni ini?" data-confirm-title="Hapus Testimoni">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $testimonials->links() }}
@endsection
