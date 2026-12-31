<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Service;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latestArticles = Article::query()
            ->published()
            ->take(3)
            ->get();

        $activeServicesCount = Service::query()
            ->active()
            ->count();

        return view('home', compact('latestArticles', 'activeServicesCount'));
    }
}
