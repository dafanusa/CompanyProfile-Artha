<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\HseActivity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HseActivityController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $activities = HseActivity::ordered()->paginate(12);

        return view('admin.hse-activities.index', compact('activities'));
    }

    public function create(): View
    {
        return view('admin.hse-activities.form', [
            'activity' => new HseActivity(['badge_label' => 'AKTIF & PREVENTIF']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateActivity($request);
        $data['slug'] = $this->generateUniqueSlug(HseActivity::class, $data['title']);
        $data['image'] = $this->replacePublicFile($request->file('image'), 'hse');

        HseActivity::create($data);

        return redirect()->route('admin.hse-activities.index')
            ->with('success', 'Dokumentasi K3L berhasil ditambahkan.');
    }

    public function edit(HseActivity $hseActivity): View
    {
        return view('admin.hse-activities.form', ['activity' => $hseActivity]);
    }

    public function update(Request $request, HseActivity $hseActivity): RedirectResponse
    {
        $data = $this->validateActivity($request);
        $data['slug'] = $this->generateUniqueSlug(HseActivity::class, $data['title'], $hseActivity->id);
        $data['image'] = $this->replacePublicFile($request->file('image'), 'hse', $hseActivity->image);

        $hseActivity->update($data);

        return redirect()->route('admin.hse-activities.index')
            ->with('success', 'Dokumentasi K3L berhasil diperbarui.');
    }

    public function destroy(HseActivity $hseActivity): RedirectResponse
    {
        $this->deletePublicFile($hseActivity->image);
        $hseActivity->delete();

        return redirect()->route('admin.hse-activities.index')
            ->with('success', 'Dokumentasi K3L berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateActivity(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'badge_label' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:800'],
            'image' => $this->imageUploadRules(),
            'location' => ['nullable', 'string', 'max:150'],
            'activity_date' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
