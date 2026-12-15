<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $equipments = Equipment::ordered()->paginate(12);

        return view('admin.equipments.index', compact('equipments'));
    }

    public function create(): View
    {
        return view('admin.equipments.form', ['equipment' => new Equipment(['quantity' => 1, 'condition_status' => 'Siap Operasi'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateEquipment($request);
        $data['slug'] = $this->generateUniqueSlug(Equipment::class, $data['name']);
        $data['image'] = $this->replacePublicFile($request->file('image'), 'equipments');

        Equipment::create($data);

        return redirect()->route('admin.equipments.index')
            ->with('success', 'Data peralatan / workshop berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('admin.equipments.form', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $data = $this->validateEquipment($request);
        $data['slug'] = $this->generateUniqueSlug(Equipment::class, $data['name'], $equipment->id);
        $data['image'] = $this->replacePublicFile($request->file('image'), 'equipments', $equipment->image);

        $equipment->update($data);

        return redirect()->route('admin.equipments.index')
            ->with('success', 'Data peralatan / workshop berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $this->deletePublicFile($equipment->image);
        $equipment->delete();

        return redirect()->route('admin.equipments.index')
            ->with('success', 'Data peralatan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateEquipment(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:80'],
            'capacity_spec' => ['required', 'string', 'max:180'],
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
            'condition_status' => ['required', 'string', 'max:60'],
            'image' => $this->imageUploadRules(),
            'description' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
