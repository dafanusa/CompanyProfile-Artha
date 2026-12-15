<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesUploadsAndSlugs;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ArticleController extends Controller
{
    use ManagesUploadsAndSlugs;

    public function index(Request $request): View
    {
        $categories = ArticleCategory::ordered()->get();
        $categoryId = $request->query('category_id');

        $articles = Article::with('category')
            ->when($categoryId, fn ($q) => $q->where('article_category_id', $categoryId))
            ->latest('published_at')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.articles.index', compact('articles', 'categories', 'categoryId'));
    }

    public function create(): View
    {
        $categories = ArticleCategory::active()->ordered()->get();

        return view('admin.articles.form', [
            'article' => new Article(['published_at' => now(), 'reading_time_minutes' => 4]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateArticle($request);
        $data['slug'] = $this->generateUniqueSlug(Article::class, ($data['slug'] ?? null) ?: $data['title']);
        $data['author_id'] = Auth::id();
        $data['featured_image'] = $this->replacePublicFile($request->file('featured_image'), 'articles');

        if ($data['is_featured']) {
            Article::where('is_featured', true)->update(['is_featured' => false]);
        }

        Article::create($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diterbitkan.');
    }

    public function edit(Article $article): View
    {
        $categories = ArticleCategory::active()->ordered()->get();

        return view('admin.articles.form', compact('article', 'categories'));
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $data = $this->validateArticle($request);
        $data['slug'] = $this->generateUniqueSlug(Article::class, ($data['slug'] ?? null) ?: $data['title'], $article->id);
        $data['featured_image'] = $this->replacePublicFile($request->file('featured_image'), 'articles', $article->featured_image);

        if ($data['is_featured']) {
            Article::where('id', '!=', $article->id)
                ->where('is_featured', true)
                ->update(['is_featured' => false]);
        }

        $article->update($data);

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->deletePublicFile($article->featured_image);
        $article->delete();

        return redirect()->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateArticle(Request $request): array
    {
        $validated = $request->validate([
            'article_category_id' => ['required', 'integer', 'exists:article_categories,id'],
            'author_name' => ['required', 'string', 'max:150'],
            'title' => ['required', 'string', 'max:220'],
            'slug' => ['nullable', 'string', 'max:240'],
            'content' => ['required', 'string'],
            'featured_image' => $this->imageUploadRules(),
            'reading_time_minutes' => ['nullable', 'integer', 'min:1', 'max:60'],
            'published_at' => ['nullable', 'date'],
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['published_at'] = $validated['published_at'] ?? now();
        $validated['reading_time_minutes'] = $validated['reading_time_minutes']
            ?? max(1, (int) ceil(str_word_count(strip_tags($validated['content'])) / 200));

        return $validated;
    }
}
