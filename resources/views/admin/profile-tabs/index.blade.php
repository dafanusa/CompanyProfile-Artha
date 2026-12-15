@extends('admin.layouts.app')

@section('title', 'Tab Profil Perusahaan')
@section('header', 'Sejarah, Visi-Misi & Struktur')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        @foreach($tabs as $tab)
            <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-600">{{ $tab->tab_label }}</span>
                    <h2 class="mt-2 text-lg font-extrabold text-slate-900">{{ $tab->title }}</h2>
                    <p class="mt-2 text-xs text-slate-600 line-clamp-3">{{ $tab->narrative }}</p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-100">
                    <a href="{{ route('admin.profile-tabs.edit', $tab) }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-600 hover:underline">
                        Edit Konten Tab →
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endsection
