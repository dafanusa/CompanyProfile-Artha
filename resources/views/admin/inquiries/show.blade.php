@extends('admin.layouts.app')

@section('title', 'Detail Pengajuan Penawaran')
@section('header', 'Detail Pengajuan: ' . $inquiry->full_name)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="block text-xs font-bold uppercase text-slate-400">Nama Lengkap</span>
                    <span class="font-bold text-slate-900">{{ $inquiry->full_name }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold uppercase text-slate-400">Perusahaan / Instansi</span>
                    <span class="font-bold text-slate-900">{{ $inquiry->company_name ?: '-' }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold uppercase text-slate-400">Nomor HP / WhatsApp</span>
                    <span class="font-bold text-emerald-700">{{ $inquiry->phone }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold uppercase text-slate-400">Alamat Email</span>
                    @if($inquiry->email)
                        <a href="mailto:{{ $inquiry->email }}" class="font-bold text-[#0B1526] hover:text-emerald-600 underline">{{ $inquiry->email }}</a>
                    @else
                        <span class="font-bold text-slate-500">-</span>
                    @endif
                </div>
                <div class="sm:col-span-2">
                    <span class="block text-xs font-bold uppercase text-slate-400">Layanan Diminati</span>
                    <span class="font-bold text-emerald-700">{{ $inquiry->service->title ?? ($inquiry->service_interest ?: '-') }}</span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100">
                <span class="block text-xs font-bold uppercase text-slate-400 mb-2">Uraian Singkat Proyek</span>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-800 leading-relaxed whitespace-pre-line">
                    {{ $inquiry->project_brief }}
                </div>
            </div>

            @if($inquiry->attachment_path)
                <div class="pt-4 border-t border-slate-100">
                    <span class="block text-xs font-bold uppercase text-slate-400 mb-2">Lampiran Dokumen BoQ / Gambar Teknis</span>
                    <a href="{{ asset($inquiry->attachment_path) }}" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-xs font-bold">
                        <span>Unduh / Buka: {{ $inquiry->attachment_original_name ?: basename($inquiry->attachment_path) }} ↗</span>
                    </a>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            <h2 class="text-base font-extrabold text-slate-900 mb-4">Tindak Lanjut Estimator</h2>
            <form action="{{ route('admin.inquiries.update', $inquiry) }}" method="POST" class="space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Status Penanganan</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                        @foreach(['new' => 'Baru', 'contacted' => 'Sudah Dihubungi', 'quoted' => 'RAB Terkirim', 'closed' => 'Selesai / Ditutup'] as $val => $lbl)
                            <option value="{{ $val }}" @selected($inquiry->status === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Catatan Internal</label>
                    <textarea name="admin_notes" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('admin_notes', $inquiry->admin_notes) }}</textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">
                    Simpan Status
                </button>
            </form>
        </div>
    </div>
@endsection
