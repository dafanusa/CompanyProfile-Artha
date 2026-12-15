<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\ClientPartner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientPartnerController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $partners = ClientPartner::ordered()->paginate(12);

        return view('admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        return view('admin.partners.form', ['partner' => new ClientPartner()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePartner($request);
        $data['logo'] = $this->replacePublicFile($request->file('logo'), 'partners');

        ClientPartner::create($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Mitra / klien berhasil ditambahkan.');
    }

    public function edit(ClientPartner $partner): View
    {
        return view('admin.partners.form', compact('partner'));
    }

    public function update(Request $request, ClientPartner $partner): RedirectResponse
    {
        $data = $this->validatePartner($request);
        $data['logo'] = $this->replacePublicFile($request->file('logo'), 'partners', $partner->logo);

        $partner->update($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Data mitra / klien berhasil diperbarui.');
    }

    public function destroy(ClientPartner $partner): RedirectResponse
    {
        $this->deletePublicFile($partner->logo);
        $partner->delete();

        return redirect()->route('admin.partners.index')
            ->with('success', 'Mitra / klien berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePartner(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sector' => ['nullable', 'string', 'max:120'],
            'divisions_text' => ['nullable', 'string'],
            'logo' => $this->imageUploadRules(),
            'website_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $divisions = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) ($validated['divisions_text'] ?? ''))),
            fn (string $line): bool => $line !== ''
        ));
        unset($validated['divisions_text']);

        $validated['divisions'] = $divisions !== [] ? $divisions : null;
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
