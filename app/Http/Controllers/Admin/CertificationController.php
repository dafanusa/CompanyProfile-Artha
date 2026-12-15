<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CertificationController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $certifications = Certification::ordered()->paginate(12);

        return view('admin.certifications.index', compact('certifications'));
    }

    public function create(): View
    {
        return view('admin.certifications.form', ['certification' => new Certification()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCertification($request);
        $data['badge_image'] = $this->replacePublicFile($request->file('badge_image'), 'certifications');

        Certification::create($data);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Sertifikasi berhasil ditambahkan.');
    }

    public function edit(Certification $certification): View
    {
        return view('admin.certifications.form', compact('certification'));
    }

    public function update(Request $request, Certification $certification): RedirectResponse
    {
        $data = $this->validateCertification($request);
        $data['badge_image'] = $this->replacePublicFile($request->file('badge_image'), 'certifications', $certification->badge_image);

        $certification->update($data);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Sertifikasi berhasil diperbarui.');
    }

    public function destroy(Certification $certification): RedirectResponse
    {
        $this->deletePublicFile($certification->badge_image);
        $certification->delete();

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Sertifikasi berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateCertification(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['nullable', 'string', 'max:100'],
            'issuer' => ['nullable', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:1000'],
            'badge_image' => $this->imageUploadRules(),
            'valid_until' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
