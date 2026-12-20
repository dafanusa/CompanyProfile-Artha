@extends('admin.layouts.app')

@section('title', $project->exists ? 'Edit Proyek' : 'Tambah Proyek')
@section('header', $project->exists ? 'Edit Proyek & Galeri Foto' : 'Tambah Proyek Baru')

@section('content')
    <form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
          method="POST" enctype="multipart/form-data"
          class="rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
        @csrf
        @if($project->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Judul Proyek *</label>
                <input type="text" name="title" value="{{ old('title', $project->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Kategori Proyek *</label>
                <select name="project_category_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" @selected(old('project_category_id', $project->project_category_id) == $cat->id)>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Nama Klien</label>
                <input type="text" name="client_name" value="{{ old('client_name', $project->client_name) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location', $project->location) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Tahun</label>
                    <input type="text" name="completion_year" value="{{ old('completion_year', $project->completion_year) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label for="work_type" class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Jenis Pekerjaan *</label>
                <select id="work_type" name="work_type" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    @foreach(\App\Models\Project::WORK_TYPES as $type)
                        <option value="{{ $type }}" @selected(old('work_type', $project->work_type) === $type)>{{ __('ui.labels.work_types.'.$type, [], 'id') }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status" class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Status *</label>
                <select id="status" name="status" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="completed" @selected(old('status', $project->status) === 'completed')>Selesai</option>
                    <option value="ongoing" @selected(old('status', $project->status) === 'ongoing')>Progres</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Ringkasan Singkat *</label>
            <textarea name="short_description" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm">{{ old('short_description', $project->short_description) }}</textarea>
        </div>

        @if($project->exists)
            @php
                $coverPath = $project->coverPath();
            @endphp
            @if($coverPath)
                <div class="flex flex-wrap items-center gap-4 pt-4 border-t border-slate-100">
                    <img src="{{ asset($coverPath) }}" alt="Cover proyek saat ini"
                         class="h-24 w-40 rounded-xl border border-slate-200 object-cover">
                    <div class="space-y-1">
                        <p class="text-xs font-bold uppercase text-slate-700">Cover Proyek</p>
                        <a href="#galeri-proyek" class="text-sm font-semibold text-emerald-700 hover:underline">
                            Pilih cover lain di galeri
                        </a>
                    </div>
                </div>
            @endif
        @else
            <div class="pt-2 border-t border-slate-100">
                <x-admin.image-upload
                    name="featured_image"
                    label="Foto pertama (opsional)"
                    hint="Foto pertama otomatis menjadi cover. Foto juga bisa ditambahkan setelah proyek disimpan."
                />
            </div>
        @endif

        <div class="flex flex-wrap items-center gap-6">
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $project->exists ? $project->is_active : true))>
                <span>Aktif</span>
            </label>
            <label class="flex items-center gap-2 text-sm font-semibold">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->exists ? $project->is_featured : true))>
                <span>Featured</span>
            </label>
            <div class="flex items-center gap-2 text-sm">
                <span class="font-semibold">Urutan:</span>
                <input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" class="w-20 px-3 py-1.5 rounded-lg border border-slate-300 text-sm">
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100 flex items-center gap-3">
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm transition-colors cursor-pointer">
                Simpan Proyek
            </button>
            <a href="{{ route('admin.projects.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-bold transition-colors">
                Kembali
            </a>
        </div>
    </form>

    @if($project->exists)
        <!-- Panel Manajemen Galeri Foto (Tambah Satuan, Ganti Foto, Jadikan Cover, Urutan, Hapus) -->
        <div id="galeri-proyek" class="scroll-mt-24 rounded-2xl bg-white border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-slate-100">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-widest text-emerald-600">Manajemen Galeri Proyek</span>
                    <h2 class="text-lg font-extrabold text-[#0B1526]">
                        Galeri Foto Saat Ini ({{ $project->images->count() }} Foto)
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        @if($project->images->isNotEmpty())
                            Klik <strong>Jadikan Cover</strong> agar foto tampil pertama di website. Urutan di panel admin tetap sama.
                        @endif
                        Maksimal {{ \App\Support\AdminPhoto::MAX_MB }} MB per foto. Foto otomatis disimpan sebagai WebP statis.
                    </p>
                </div>

                <!-- Upload Tambah 1 Foto Langsung -->
                <form x-data="galleryPhoto(typeof adminPhoto === 'function' ? adminPhoto : basicAdminPhoto)"
                      @submit="startUpload($event)" @pageshow.window="uploading = false"
                      action="{{ route('admin.projects.images.store', $project) }}" class="shrink-0"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    <label for="tambah-foto" class="inline-flex items-center justify-center gap-2 whitespace-nowrap px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm cursor-pointer transition-colors">
                        <svg aria-hidden="true" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Foto
                    </label>
                    <x-admin.photo-input id="tambah-foto" :auto-submit="true" />
                    <p class="text-xs text-rose-700" role="alert" x-show="error" x-text="error"></p>
                </form>
            </div>

            @if($project->images->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach($project->images as $idx => $img)
                        @php
                            $isCover = $coverPath === $img->image_path;
                        @endphp
                        <div class="rounded-2xl border {{ $isCover ? 'border-emerald-400 ring-2 ring-emerald-500/20' : 'border-slate-200' }} overflow-hidden bg-[#F8FAFC] flex flex-col">
                            <div class="relative h-40 bg-[#0B1526] overflow-hidden">
                                <img src="{{ asset($img->image_path) }}" alt="Foto #{{ $idx + 1 }}" class="w-full h-full object-cover">
                                <span class="absolute top-2.5 left-2.5 px-2.5 py-1 rounded-lg bg-[#0B1526]/85 text-white text-[10px] font-bold">
                                    Foto #{{ $idx + 1 }}
                                </span>
                                @if($isCover)
                                    <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-[10px] font-extrabold shadow">
                                        Cover Utama
                                    </span>
                                @endif
                            </div>

                            <div class="p-3 space-y-2.5 bg-white flex-1 flex flex-col justify-between">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <!-- Ganti Foto -->
                                    <form x-data="galleryPhoto(typeof adminPhoto === 'function' ? adminPhoto : basicAdminPhoto)"
                                          @submit="startUpload($event)" @pageshow.window="uploading = false"
                                          action="{{ route('admin.projects.images.replace', [$project, $img]) }}" method="POST" enctype="multipart/form-data">
                                        @csrf @method('PATCH')
                                        <label for="ganti-foto-{{ $img->id }}" class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-[#0B1526] text-[#0B1526] hover:text-white text-xs font-bold cursor-pointer transition-colors">
                                            <svg aria-hidden="true" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h17m-5-5 5 5-5 5m6 5H4m5-5-5 5 5 5" />
                                            </svg>
                                            Ganti Foto
                                        </label>
                                        <x-admin.photo-input id="ganti-foto-{{ $img->id }}" :auto-submit="true" />
                                        <p class="text-xs text-rose-700" role="alert" x-show="error" x-text="error"></p>
                                    </form>

                                    <!-- Jadikan Cover -->
                                    @unless($isCover)
                                        <form action="{{ route('admin.projects.images.cover', [$project, $img]) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-600 text-emerald-700 hover:text-white border border-emerald-200 text-[11px] font-bold cursor-pointer transition-colors">
                                                Jadikan Cover
                                            </button>
                                        </form>
                                    @endunless
                                </div>

                                <div class="pt-2 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <!-- Urutan Kiri / Kanan -->
                                    <div class="flex items-center gap-1">
                                        @if(! $loop->first)
                                            <form action="{{ route('admin.projects.images.move', [$project, $img]) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="direction" value="up">
                                                <button type="submit" title="Geser ke kiri" class="px-2 py-1 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer">
                                                    ←
                                                </button>
                                            </form>
                                        @endif
                                        @if(! $loop->last)
                                            <form action="{{ route('admin.projects.images.move', [$project, $img]) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="direction" value="down">
                                                <button type="submit" title="Geser ke kanan" class="px-2 py-1 rounded-md bg-slate-100 hover:bg-slate-200 text-slate-700 text-[11px] font-bold cursor-pointer">
                                                    →
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    <!-- Hapus -->
                                    <form action="{{ route('admin.projects.images.destroy', [$project, $img]) }}" method="POST" data-confirm="Hapus foto ini dari galeri proyek?" data-confirm-title="Hapus Foto Galeri">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-md text-[11px] font-bold text-rose-600 hover:bg-rose-50 cursor-pointer transition-colors">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-xl border border-dashed border-slate-300 bg-[#F8FAFC] p-8 text-center text-sm text-slate-500">
                    Belum ada foto galeri. Klik <strong>Tambah Foto</strong> untuk menambahkan foto pertama.
                    @unless($coverPath)
                        Foto pertama otomatis menjadi cover.
                    @endunless
                </div>
            @endif
        </div>
    @endif
@endsection
