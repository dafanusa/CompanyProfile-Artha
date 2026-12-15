<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $services = Service::ordered()->paginate(12);

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateService($request);
        $data['slug'] = $this->generateUniqueSlug(Service::class, ($data['slug'] ?? null) ?: $data['title']);
        $data['scope_of_work'] = $this->parseLines($request->input('scope_of_work_text'));
        $data['technical_standards'] = $this->parseLines($request->input('technical_standards_text'));
        $data['image'] = $this->replacePublicFile($request->file('image'), 'services');

        Service::create($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan spesialis berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $data = $this->validateService($request, $service->id);
        $data['slug'] = $this->generateUniqueSlug(Service::class, ($data['slug'] ?? null) ?: $data['title'], $service->id);
        $data['scope_of_work'] = $this->parseLines($request->input('scope_of_work_text'));
        $data['technical_standards'] = $this->parseLines($request->input('technical_standards_text'));
        $data['image'] = $this->replacePublicFile($request->file('image'), 'services', $service->image);

        $service->update($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->deletePublicFile($service->image);
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateService(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200'],
            'category_label' => ['nullable', 'string', 'max:100'],
            'short_description' => ['required', 'string', 'max:600'],
            'description' => ['required', 'string'],
            'icon' => ['nullable', 'string', 'max:100'],
            'image' => $this->imageUploadRules(),
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
