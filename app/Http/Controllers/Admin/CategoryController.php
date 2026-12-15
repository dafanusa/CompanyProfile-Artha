<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\ArticleCategory;
use App\Models\ProjectCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(): View
    {
        $projectCategories = ProjectCategory::withCount('projects')->ordered()->get();
        $articleCategories = ArticleCategory::withCount('articles')->ordered()->get();

        return view('admin.categories.index', compact('projectCategories', 'articleCategories'));
    }

    public function storeProjectCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        ProjectCategory::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug(ProjectCategory::class, $validated['name']),
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Kategori proyek berhasil ditambahkan.');
    }

    public function destroyProjectCategory(ProjectCategory $category): RedirectResponse
    {
        if ($category->projects()->exists()) {
            return back()->with('error', 'Kategori masih memiliki proyek terkait. Pindahkan atau hapus proyek terlebih dahulu.');
        }

        $category->delete();

        return back()->with('success', 'Kategori proyek berhasil dihapus.');
    }

    public function storeArticleCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        ArticleCategory::create([
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug(ArticleCategory::class, $validated['name']),
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => true,
        ]);

        return back()->with('success', 'Kategori artikel berhasil ditambahkan.');
    }

    public function destroyArticleCategory(ArticleCategory $category): RedirectResponse
    {
        if ($category->articles()->exists()) {
            return back()->with('error', 'Kategori masih memiliki artikel terkait.');
        }

        $category->delete();

        return back()->with('success', 'Kategori artikel berhasil dihapus.');
    }
}
