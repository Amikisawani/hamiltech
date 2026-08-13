<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->toString();
        $categorySlug = $request->string('categorie')->toString();

        $articles = Article::query()
            ->published()
            ->with(['cover', 'category', 'tags'])
            ->when($search, fn ($q) => $q->where(function ($inner) use ($search) {
                $inner->where('title', 'like', '%'.$search.'%')
                    ->orWhere('excerpt', 'like', '%'.$search.'%');
            }))
            ->when($categorySlug, fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('site.articles.index', [
            'articles' => $articles,
            'categories' => Category::query()->ofType('article')->orderBy('sort_order')->get(),
            'search' => $search,
            'activeCategory' => $categorySlug,
        ]);
    }

    public function show(string $slug): View
    {
        $query = Article::query()
            ->with(['cover', 'category', 'tags'])
            ->where('slug', $slug);

        if (! (auth()->check() && auth()->user()?->canAccessAdmin())) {
            $query->published();
        }

        $article = $query->firstOrFail();

        $related = Article::query()
            ->published()
            ->with('cover')
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('site.articles.show', compact('article', 'related'));
    }
}
