<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $articles = Article::query()
            ->published()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                        ->orWhere('excerpt', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->paginate(6)
            ->withQueryString();

        return view('articles.index', compact('articles', 'search'));
    }

    public function show(Article $article): View
    {
        abort_unless(
            $article->is_published && $article->published_at !== null && $article->published_at->lte(now()),
            404
        );

        $recentArticles = Article::query()
            ->published()
            ->where('id', '!=', $article->id)
            ->take(4)
            ->get();

        return view('articles.show', compact('article', 'recentArticles'));
    }
}
