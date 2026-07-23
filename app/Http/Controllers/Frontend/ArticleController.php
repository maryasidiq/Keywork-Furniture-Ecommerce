<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Tag;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display blog article listing.
     */
    public function index(Request $request)
    {
        $query = Article::published()->with(['articleCategory', 'tags']);

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('articleCategory', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by tag
        if ($request->filled('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('slug', $request->tag);
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles   = $query->latestPublished()->paginate(9)->withQueryString();
        $categories = ArticleCategory::active()->withCount('articles')->get();
        $tags       = Tag::withCount('articles')->orderByDesc('articles_count')->take(15)->get();

        return view('frontend.blog.index', compact('articles', 'categories', 'tags'));
    }

    /**
     * Display a single article.
     */
    public function show(string $slug)
    {
        $article = Article::published()
            ->with(['articleCategory', 'tags'])
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Article::published()
            ->where('article_category_id', $article->article_category_id)
            ->where('id', '!=', $article->id)
            ->take(3)
            ->get();

        return view('frontend.blog.show', compact('article', 'related'));
    }
}
