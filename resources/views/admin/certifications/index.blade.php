@extends('admin.layouts.app')

@section('title', 'Kelola Sertifikasi')
@section('header', 'Sertifikasi & Kualifikasi')

@section('content')
    <div class="flex items-center justify-between">
        <p class="text-sm text-slate-600">Daftar sertifikasi mutu, K3, dan legalitas SBU LPJK.</p>
        <a href="{{ route('admin.certifications.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold">+ Tambah Sertifikasi</a>
    </div>

    <div class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                <tr>
                    <th class="px-5 py-3.5">Sertifikasi</th>
                    <th class="px-5 py-3.5">Kode</th>
                    <th class="px-5 py-3.5">Penerbit</th>
                    <th class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($certifications as $cert)
                    <tr>
                        <td class="px-5 py-3.5 font-bold text-slate-900">
                            <div class="flex items-center gap-3">
                                @if($cert->badge_image)
                                    <img src="{{ asset($cert->badge_image) }}" alt="{{ $cert->name }}" class="w-9 h-9 rounded-lg border border-slate-200 bg-white p-0.5 object-contain shrink-0">
                                @endif
                                <span>{{ $cert->name }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-xs font-bold text-slate-600">{{ $cert->code }}</td>
                        <td class="px-5 py-3.5 text-xs text-slate-600">{{ $cert->issuer }}</td>
                        <td class="px-5 py-3.5 text-right space-x-2">
                            <a href="{{ route('admin.certifications.edit', $cert) }}" class="text-xs font-bold text-emerald-600 hover:underline">Edit</a>
                            <form action="{{ route('admin.certifications.destroy', $cert) }}" method="POST" class="inline" data-confirm="Hapus sertifikasi ini?" data-confirm-title="Hapus Sertifikasi">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $certifications->links() }}
@endsection
