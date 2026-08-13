<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Support\Auditor;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::query()
            ->with('category')
            ->when($request->string('q')->toString(), fn ($q, $search) => $q->where('title', 'like', '%'.$search.'%'))
            ->when($request->string('status')->toString(), fn ($q, $status) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.articles.index', compact('articles'));
    }

    public function create(): View
    {
        $article = new Article(['status' => 'draft', 'author' => auth()->user()?->name]);
        $article->setRelation('tags', collect());

        return $this->form($article);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $article = Article::query()->create($this->payload($request));
        $this->syncTags($article, $request->input('tags_text'));
        Auditor::record('article.created', $article);

        return redirect()->route('admin.articles.edit', $article)->with('success', 'Article créé.');
    }

    public function edit(Article $article): View
    {
        $article->load(['tags', 'cover']);

        return $this->form($article);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $article->update($this->payload($request));
        $this->syncTags($article, $request->input('tags_text'));
        Auditor::record('article.updated', $article);

        return back()->with('success', 'Article mis à jour.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        Auditor::record('article.deleted', $article, ['title' => $article->title]);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Article supprimé.');
    }

    private function form(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'categories' => Category::query()->ofType('article')->orderBy('name')->get(),
        ]);
    }

    private function payload(ArticleRequest $request): array
    {
        $data = $request->safe()->except(['tags_text']);
        $data['content'] = HtmlSanitizer::clean($data['content'] ?? null);

        return $data;
    }

    private function syncTags(Article $article, ?string $tagsText): void
    {
        $names = collect(explode(',', (string) $tagsText))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->unique();

        $ids = $names->map(function (string $name) {
            return Tag::query()->firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            )->id;
        });

        $article->tags()->sync($ids->all());
    }
}
