@extends('admin.layouts.app')

@section('title', 'Legalitas Perusahaan')
@section('header', 'Legalitas Perusahaan')

@section('content')
    <style>
        .legal-editor .document {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 2fr) auto;
            align-items: end;
            gap: 1rem;
            padding: 1.125rem 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }
        .legal-editor .document input {
            display: block;
            margin-top: .375rem;
            width: 100%;
            min-height: 44px;
            padding: .625rem .875rem;
            font-size: .875rem;
            font-weight: 500;
            border-radius: .75rem;
            border: 1px solid #cbd5e1;
        }
        .legal-editor input:focus { outline: 2px solid #059669; outline-offset: 1px; }
        .legal-editor .actions { display: flex; gap: .375rem; }
        .legal-editor .actions button {
            display: grid;
            place-items: center;
            height: 44px;
            min-width: 44px;
            border-radius: .75rem;
            background: #f1f5f9;
            cursor: pointer;
        }
        .legal-editor .actions button:disabled { opacity: .35; cursor: default; }
        .legal-editor .actions button:enabled:hover { background: #e2e8f0; }
        .legal-editor .actions .remove { color: #be123c; background: #fff1f2; padding-inline: .875rem; }
        .legal-editor .actions .remove:hover:enabled { background: #ffe4e6; }
        .legal-editor .toolbar {
            position: sticky;
            bottom: 0;
            padding: 1rem 1.5rem;
            border-radius: 0 0 1rem 1rem;
            box-shadow: 0 -1px 0 #e2e8f0, 0 -6px 14px #0b152609;
        }
        .legal-editor input, .legal-editor button { scroll-margin-block: 6rem; }
        @media (max-width: 480px) {
            .legal-editor .toolbar { padding: .875rem 1rem; }
            .legal-editor .toolbar span { display: none; }
        }
        @media (max-width: 819px), (min-width: 1024px) and (max-width: 1140px) {
            .legal-editor .document { grid-template-columns: minmax(0, 1fr); gap: .75rem; padding: 1rem; }
            .legal-editor .remove { margin-left: auto; }
            .legal-editor .document input { font-size: 1rem; }
        }
    </style>
    @php
        $rows = old('legalities', $legalities);
        $rows = is_array($rows) ? array_values($rows) : $legalities;
    @endphp
    <form method="POST" action="{{ route('admin.legalities.update') }}"
          x-data="{
              rows: @js($rows).map((row, id) => ({ ...row, id })),
              nextId: {{ count($rows) }},
              add() {
                  this.rows.push({ id: this.nextId++, label: '', value: '' });
                  this.$nextTick(() => this.$refs.list.lastElementChild.querySelector('input').focus());
              },
              move(index, offset) {
                  const [row] = this.rows.splice(index, 1);
                  this.rows.splice(index + offset, 0, row);
              }
          }"
          class="legal-editor rounded-2xl bg-white border border-slate-200 shadow-sm">
        @csrf
        @method('PUT')
        <div class="flex flex-wrap items-center justify-between gap-3 p-5 sm:p-6 border-b border-slate-200">
            <div>
                <h2 class="text-lg font-extrabold text-[#0B1526]">Dokumen legalitas</h2>
                <p class="mt-1 text-sm text-slate-600">Gunakan panah untuk mengatur urutan di profil. Nomor dan keterangan tetap sama dalam kedua bahasa.</p>
            </div>
            @if($legalities)
                <a href="{{ route('profile.index', ['tab' => 'legalitas']) }}#profil-perusahaan" target="_blank" rel="noopener"
                   class="text-sm font-bold text-emerald-700 hover:underline">Lihat di profil ↗</a>
            @endif
        </div>
        <noscript><p class="p-5">Aktifkan JavaScript untuk mengubah daftar dokumen.</p></noscript>
        <div x-cloak>
            <template x-if="!rows.length">
                <div class="p-5 text-sm text-slate-600 border-b border-slate-200">
                    <input type="hidden" name="clear_all" value="1">
                    Daftar kosong. Jika disimpan, tab Legalitas akan disembunyikan dari halaman Profil.
                </div>
            </template>
            <div x-ref="list">
                <template x-for="(row, index) in rows" :key="row.id">
                    <div class="document text-xs font-bold text-slate-700">
                        <label>Nama dokumen
                            <input type="text" :name="'legalities[' + index + '][label]'" x-model="row.label"
                                   required maxlength="120" placeholder="Contoh NIB">
                        </label>
                        <label>Nomor atau keterangan
                            <input type="text" :name="'legalities[' + index + '][value]'" x-model="row.value"
                                   required maxlength="500" placeholder="Nomor dokumen atau nama notaris">
                        </label>
                        <div class="actions">
                            <button type="button" title="Naikkan" :aria-label="'Naikkan ' + row.label"
                                    :disabled="index === 0" @click="move(index, -1)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 7-7 7 7M12 5v15"/></svg>
                            </button>
                            <button type="button" title="Turunkan" :aria-label="'Turunkan ' + row.label"
                                    :disabled="index === rows.length - 1" @click="move(index, 1)">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m5 12 7 7 7-7M12 19V4"/></svg>
                            </button>
                            <button type="button" class="remove" :aria-label="'Hapus ' + row.label"
                                    @click="if ((!row.label && !row.value) || confirm('Hapus dokumen ini dari daftar? Perubahan berlaku setelah disimpan.')) rows.splice(index, 1)">Hapus</button>
                        </div>
                    </div>
                </template>
            </div>
            <div class="toolbar flex flex-wrap items-center justify-between gap-3 bg-white">
                <button type="button" @click="add()" class="rounded-xl px-4 py-3 text-sm font-bold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 cursor-pointer">+ Tambah<span> dokumen</span></button>
                <button type="submit" class="rounded-xl px-5 py-3 text-sm font-extrabold text-white bg-emerald-600 hover:bg-emerald-700 cursor-pointer">Simpan<span> perubahan</span></button>
            </div>
        </div>
    </form>
@endsection
