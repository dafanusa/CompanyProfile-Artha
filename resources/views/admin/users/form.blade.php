@extends('admin.layouts.app')

@section('title', $user->exists ? 'Edit Pengguna' : 'Tambah Pengguna')
@section('header', $user->exists ? 'Edit Akun Pengguna' : 'Tambah Akun Pengguna')

@section('content')
    <div class="max-w-2xl rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm">
        <form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="space-y-5">
            @csrf
            @if($user->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Email Login *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('email') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Role Hak Akses *</label>
                    <select name="role" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin (6 Menu Operasional)</option>
                        <option value="super_admin" @selected(old('role', $user->role) === 'super_admin')>Super Admin (Akses Penuh)</option>
                    </select>
                    @error('role') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Jabatan</label>
                    <input type="text" name="job_title" value="{{ old('job_title', $user->job_title) }}" placeholder="Contoh: Admin Operasional"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('job_title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">
                        {{ $user->exists ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi *' }}
                    </label>
                    <input type="password" name="password" {{ $user->exists ? '' : 'required' }}
                           placeholder="{{ $user->exists ? 'Kosongkan jika tidak diganti' : 'Minimal 8 karakter' }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" {{ $user->exists ? '' : 'required' }}
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 text-sm font-semibold text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->is_active ?? true))
                       class="w-4 h-4 rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                <span>Akun Aktif (diizinkan login ke panel ABP)</span>
            </label>

            <div class="pt-4 flex items-center gap-3 border-t border-slate-100">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">
                    {{ $user->exists ? 'Simpan Perubahan' : 'Buat Akun' }}
                </button>
                <a href="{{ route('admin.users.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
