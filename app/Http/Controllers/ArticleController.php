<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Display editorial articles archive with search and category filtering.
     */
    public function index(Request $request): View
    {
        $categorySlug = $request->query('kategori');
        $search = trim((string) $request->query('q', ''));

        $categories = ArticleCategory::active()
            ->ordered()
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->get();

        $articles = Article::published()
            ->with('category')
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($cat) => $cat->where('slug', $categorySlug)))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $latestArticles = Article::published()
            ->with('category')
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('frontend.articles.index', compact(
            'articles',
            'categories',
            'categorySlug',
            'search',
            'latestArticles'
        ));
    }

    /**
     * Display a single published article and increment its view counter.
     */
    public function show(Article $article): View
    {
        abort_unless(
            $article->is_published && (! $article->published_at || $article->published_at->isPast()),
            404
        );

        $article->increment('views_count');
        $article->load('category');

        $categories = ArticleCategory::active()
            ->ordered()
            ->withCount(['articles' => fn ($q) => $q->published()])
            ->get();

        $relatedArticles = Article::published()
            ->with('category')
            ->where('id', '!=', $article->id)
            ->where('article_category_id', $article->article_category_id)
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestArticles = Article::published()
            ->with('category')
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('frontend.articles.show', compact(
            'article',
            'categories',
            'relatedArticles',
            'latestArticles'
        ));
    }
}
