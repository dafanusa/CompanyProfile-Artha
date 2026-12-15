@extends('admin.layouts.app')

@section('title', 'Kelola FAQ')
@section('header', 'Tanya Jawab Umum (FAQ)')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">Pertanyaan dan jawaban interaktif pada accordion FAQ.</p>
        <a href="{{ route('admin.faqs.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">+ Tambah FAQ</a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Urutan</th>
                    <th class="px-5 py-3.5">Pertanyaan</th>
                    <th class="px-5 py-3.5">Kategori</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($faqs as $faq)
                    <tr>
                        <td class="px-5 py-3.5 font-bold">{{ $faq->sort_order }}</td>
                        <td class="px-5 py-3.5">
                            <div class="font-bold text-slate-900">{{ $faq->question }}</div>
                            <div class="text-xs text-slate-500 line-clamp-1">{{ $faq->answer }}</div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-semibold text-emerald-700">{{ $faq->category }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="inline" data-confirm="Hapus FAQ ini?" data-confirm-title="Hapus FAQ">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $faqs->links() }}
@endsection
