@extends('admin.layouts.app')

@section('title', 'Pengaturan Akun Admin')
@section('header', 'Profil & Kata Sandi Admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <form action="{{ route('admin.account.update') }}" method="POST" class="rounded-2xl bg-white border border-slate-200 p-6 shadow-2xs space-y-4">
            @csrf @method('PUT')
            <h2 class="text-base font-extrabold text-[#0B1526] border-b border-slate-100 pb-3">Informasi Akun</h2>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Nama Lengkap *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Jabatan</label>
                <input type="text" name="job_title" value="{{ old('job_title', $user->job_title) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Email Login *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">
                Simpan Profil
            </button>
        </form>

        <form action="{{ route('admin.account.password') }}" method="POST" class="rounded-2xl bg-white border border-slate-200 p-6 shadow-2xs space-y-4">
            @csrf @method('PUT')
            <h2 class="text-base font-extrabold text-[#0B1526] border-b border-slate-100 pb-3">Ubah Kata Sandi</h2>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kata Sandi Saat Ini *</label>
                <input type="password" name="current_password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kata Sandi Baru (min. 8 karakter) *</label>
                <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Konfirmasi Kata Sandi Baru *</label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>

            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#0B1526] hover:bg-emerald-600 text-white text-sm font-bold cursor-pointer transition-colors">
                Perbarui Kata Sandi
            </button>
        </form>
    </div>
@endsection
