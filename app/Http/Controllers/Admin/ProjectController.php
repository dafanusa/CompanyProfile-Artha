<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(Request $request): View
    {
        $categories = ProjectCategory::ordered()->get();
        $categoryId = $request->query('category_id');

        $projects = Project::with('category')
            ->withCount('images')
            ->when($categoryId, fn ($q) => $q->where('project_category_id', $categoryId))
            ->ordered()
            ->paginate(10)
            ->withQueryString();

        return view('admin.projects.index', compact('projects', 'categories', 'categoryId'));
    }

    public function create(): View
    {
        $categories = ProjectCategory::active()->ordered()->get();

        return view('admin.projects.form', [
            'project' => new Project(),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['slug'] = $this->generateUniqueSlug(Project::class, ($data['slug'] ?? null) ?: $data['title']);
        $data['scope_highlights'] = $this->parseLines($request->input('scope_highlights_text'));
        $data['featured_image'] = $this->replacePublicFile($request->file('featured_image'), 'projects');

        $project = Project::create($data);

        // Foto #1 otomatis mengikuti Thumbnail Utama saat proyek dibuat
        if ($project->featured_image) {
            $project->images()->create([
                'image_path' => $project->featured_image,
                'is_cover' => true,
                'sort_order' => 1,
            ]);
        }

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Proyek berhasil ditambahkan. Thumbnail Utama otomatis terpasang sebagai Foto #1.');
    }

    public function edit(Project $project): View
    {
        $project->load('images');
        $categories = ProjectCategory::active()->ordered()->get();

        return view('admin.projects.form', compact('project', 'categories'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['slug'] = $this->generateUniqueSlug(Project::class, ($data['slug'] ?? null) ?: $data['title'], $project->id);
        $data['scope_highlights'] = $this->parseLines($request->input('scope_highlights_text'));

        $oldFeatured = $project->featured_image;
        $hasNewFeatured = $request->hasFile('featured_image');
        $data['featured_image'] = $this->replacePublicFile($request->file('featured_image'), 'projects', $oldFeatured);

        $project->update($data);

        // Sinkronkan Foto #1 otomatis saat Thumbnail Utama (featured_image) baru diupload
        if ($hasNewFeatured && $data['featured_image']) {
            $firstImage = $project->images()->first();
            if ($firstImage) {
                if ($firstImage->image_path !== $oldFeatured) {
                    $this->deletePublicFile($firstImage->image_path);
                }
                $project->images()->where('id', '!=', $firstImage->id)->update(['is_cover' => false]);
                $firstImage->update([
                    'image_path' => $data['featured_image'],
                    'is_cover' => true,
                ]);
            } else {
                $project->images()->create([
                    'image_path' => $data['featured_image'],
                    'is_cover' => true,
                    'sort_order' => 1,
                ]);
            }
        }

        $msg = $hasNewFeatured
            ? 'Data proyek diperbarui dan Foto #1 otomatis mengikuti Thumbnail Utama.'
            : 'Data proyek berhasil diperbarui.';

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', $msg);
    }

    public function destroy(Project $project): RedirectResponse
    {
        $this->deletePublicFile($project->featured_image);
        foreach ($project->images as $img) {
            if ($img->image_path !== $project->featured_image) {
                $this->deletePublicFile($img->image_path);
            }
        }
        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Proyek berhasil dihapus.');
    }

    /**
     * Add one photo directly to a project's gallery.
     */
    public function storeImage(Request $request, Project $project): RedirectResponse
    {
        $request->validate([
            'image' => $this->imageUploadRules(required: true),
        ], [
            'image.required' => 'Pilih foto untuk ditambahkan ke galeri.',
            'image.max' => 'Ukuran foto maksimal 10 MB.',
        ]);

        $path = $this->replacePublicFile($request->file('image'), 'projects/gallery');
        if ($path) {
            $nextOrder = (int) $project->images()->max('sort_order') + 1;
            $isFirstCover = ! $project->featured_image && $project->images()->count() === 0;

            $project->images()->create([
                'image_path' => $path,
                'is_cover' => $isFirstCover,
                'sort_order' => $nextOrder,
            ]);

            if ($isFirstCover) {
                $project->update(['featured_image' => $path]);
            }
        }

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Foto berhasil ditambahkan ke galeri proyek.');
    }

    /**
     * Replace a specific gallery photo in place.
     */
    public function replaceImage(Request $request, Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $request->validate([
            'image' => $this->imageUploadRules(required: true),
        ], [
            'image.required' => 'Pilih file foto pengganti terlebih dahulu.',
            'image.max' => 'Ukuran foto maksimal 10 MB.',
        ]);

        $oldPath = $image->image_path;
        $firstId = $project->images()->value('id');
        $isFirstOrCover = $image->is_cover || $image->id === $firstId || $project->featured_image === $oldPath;

        $newPath = $this->replacePublicFile($request->file('image'), 'projects/gallery', $oldPath);

        if ($newPath) {
            $image->update(['image_path' => $newPath]);
            if ($isFirstOrCover) {
                if ($project->featured_image && $project->featured_image !== $oldPath) {
                    $this->deletePublicFile($project->featured_image);
                }
                $project->update(['featured_image' => $newPath]);
            }
        }

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', $isFirstOrCover
                ? 'Foto #1 dan Thumbnail Utama berhasil diganti.'
                : 'Foto galeri berhasil diganti.');
    }

    /**
     * Set a specific gallery photo as the project's primary cover image.
     */
    public function setCoverImage(Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $project->images()->update(['is_cover' => false]);
        $image->update(['is_cover' => true]);
        $project->update(['featured_image' => $image->image_path]);

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Cover Utama (Thumbnail) berhasil diperbarui.');
    }

    /**
     * Move a gallery photo earlier or later in sort order.
     */
    public function moveImage(Request $request, Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $direction = $request->input('direction', 'up');
        $ordered = $project->images()->get()->values();
        $currentIndex = $ordered->search(fn (ProjectImage $item) => $item->id === $image->id);

        if ($currentIndex === false) {
            return back();
        }

        $swapIndex = $direction === 'up' ? $currentIndex - 1 : $currentIndex + 1;
        if (isset($ordered[$swapIndex])) {
            $temp = $ordered[$currentIndex];
            $ordered[$currentIndex] = $ordered[$swapIndex];
            $ordered[$swapIndex] = $temp;

            foreach ($ordered->values() as $idx => $item) {
                $item->update(['sort_order' => $idx + 1]);
            }
        }

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Urutan foto galeri berhasil diubah.');
    }

    /**
     * Delete a single image from a project's gallery.
     */
    public function destroyImage(Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $wasCover = $image->is_cover || $project->featured_image === $image->image_path;
        $this->deletePublicFile($image->image_path);
        $image->delete();

        if ($wasCover) {
            $nextImage = $project->images()->first();
            if ($nextImage) {
                $nextImage->update(['is_cover' => true]);
                $project->update(['featured_image' => $nextImage->image_path]);
            } else {
                $project->update(['featured_image' => null]);
            }
        }

        return redirect()->route('admin.projects.edit', $project)
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProject(Request $request): array
    {
        $validated = $request->validate([
            'project_category_id' => ['required', 'integer', 'exists:project_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'short_description' => ['required', 'string', 'max:600'],
            'description' => ['nullable', 'string'],
            'client_name' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:150'],
            'completion_year' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'in:completed,ongoing'],
            'featured_image' => $this->imageUploadRules(),
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ], [
            'featured_image.max' => 'Ukuran thumbnail maksimal 10 MB.',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_active'] = $request->boolean('is_active', true);
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
