<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\CompanyLegalities;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LegalitiesController extends Controller
{
    public function index(): View
    {
        return view('admin.legalities.index', ['legalities' => CompanyLegalities::rows()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'legalities' => ['required_unless:clear_all,1', 'array', 'list'],
            'legalities.*' => ['array:label,value'],
            'legalities.*.label' => ['required', 'string', 'max:120'],
            'legalities.*.value' => ['required', 'string', 'max:500'],
        ], [
            'legalities.required_unless' => 'Daftar legalitas belum dimuat. Muat ulang halaman dan coba lagi.',
            'legalities.*.label.required' => 'Isi nama dokumen pada baris :position.',
            'legalities.*.value.required' => 'Isi nomor atau keterangan pada baris :position.',
            'legalities.*.label.max' => 'Nama dokumen pada baris :position maksimal 120 karakter.',
            'legalities.*.value.max' => 'Nomor atau keterangan pada baris :position maksimal 500 karakter.',
        ]);

        CompanyLegalities::save($data['legalities'] ?? []);

        return to_route('admin.legalities.index')->with('success', 'Legalitas perusahaan berhasil diperbarui di halaman Profil.');
    }
}
