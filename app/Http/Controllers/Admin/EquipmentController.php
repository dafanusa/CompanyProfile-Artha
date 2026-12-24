<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\EquipmentImage;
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

        $equipment = Equipment::create($data);
        if ($equipment->image) {
            $equipment->images()->create(['image_path' => $equipment->image, 'sort_order' => 1]);
        }

        return redirect()->route('admin.equipments.index')
            ->with('success', 'Data peralatan / workshop berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        $equipment->load('images');
        return view('admin.equipments.form', compact('equipment'));
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $data = $this->validateEquipment($request);
        $data['slug'] = $this->generateUniqueSlug(Equipment::class, $data['name'], $equipment->id);
        $oldImage = $equipment->image;
        $data['image'] = $request->hasFile('image')
            ? $this->replacePublicFile($request->file('image'), 'equipments')
            : $oldImage;

        $equipment->update($data);
        if ($request->hasFile('image')) {
            $existing = $equipment->images()->where('image_path', $oldImage)->first();
            if ($existing) {
                $existing->update(['image_path' => $data['image']]);
            } else {
                $equipment->images()->create([
                    'image_path' => $data['image'],
                    'sort_order' => (int) $equipment->images()->max('sort_order') + 1,
                ]);
            }
            if ($oldImage && ! $equipment->images()->where('image_path', $oldImage)->exists()) {
                $this->deletePublicFile($oldImage);
            }
        }

        return redirect()->route('admin.equipments.index')
            ->with('success', 'Data peralatan / workshop berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        $this->deletePublicFile($equipment->image);
        foreach ($equipment->images as $image) {
            if ($image->image_path !== $equipment->image) {
                $this->deletePublicFile($image->image_path);
            }
        }
        $equipment->delete();

        return redirect()->route('admin.equipments.index')
            ->with('success', 'Data peralatan berhasil dihapus.');
    }

    public function storeImage(Request $request, Equipment $equipment): RedirectResponse
    {
        $request->validate(['image' => $this->imageUploadRules(required: true)]);
        $path = $this->replacePublicFile($request->file('image'), 'equipments/gallery');
        $equipment->images()->create([
            'image_path' => $path,
            'sort_order' => (int) $equipment->images()->max('sort_order') + 1,
        ]);
        if (! $equipment->image) {
            $equipment->update(['image' => $path]);
        }

        return back()->with('success', 'Foto alat berhasil ditambahkan.');
    }

    public function replaceImage(Request $request, Equipment $equipment, EquipmentImage $image): RedirectResponse
    {
        abort_unless($image->equipment_id === $equipment->id, 404);
        $request->validate(['image' => $this->imageUploadRules(required: true)]);
        $oldPath = $image->image_path;
        $newPath = $this->replacePublicFile($request->file('image'), 'equipments/gallery');
        $image->update(['image_path' => $newPath]);
        if ($equipment->image === $oldPath) {
            $equipment->update(['image' => $newPath]);
        }
        if ($equipment->image !== $oldPath && ! $equipment->images()->where('image_path', $oldPath)->exists()) {
            $this->deletePublicFile($oldPath);
        }

        return back()->with('success', 'Foto alat berhasil diganti.');
    }

    public function setCoverImage(Equipment $equipment, EquipmentImage $image): RedirectResponse
    {
        abort_unless($image->equipment_id === $equipment->id, 404);
        $equipment->update(['image' => $image->image_path]);

        return back()->with('success', 'Cover alat berhasil diubah.');
    }

    public function moveImage(Request $request, Equipment $equipment, EquipmentImage $image): RedirectResponse
    {
        abort_unless($image->equipment_id === $equipment->id, 404);
        $ordered = $equipment->images()->get()->values();
        $index = $ordered->search(fn (EquipmentImage $item) => $item->id === $image->id);
        $swap = $index + ($request->input('direction') === 'down' ? 1 : -1);
        if ($index !== false && isset($ordered[$swap])) {
            [$ordered[$index], $ordered[$swap]] = [$ordered[$swap], $ordered[$index]];
            foreach ($ordered as $position => $item) {
                $item->update(['sort_order' => $position + 1]);
            }
        }

        return back()->with('success', 'Urutan foto berhasil diubah.');
    }

    public function destroyImage(Equipment $equipment, EquipmentImage $image): RedirectResponse
    {
        abort_unless($image->equipment_id === $equipment->id, 404);
        $path = $image->image_path;
        $wasCover = $equipment->image === $path;
        $image->delete();
        if ($wasCover) {
            $equipment->update(['image' => $equipment->images()->first()?->image_path]);
        }
        if ($equipment->image !== $path && ! $equipment->images()->where('image_path', $path)->exists()) {
            $this->deletePublicFile($path);
        }

        return back()->with('success', 'Foto alat berhasil dihapus.');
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
