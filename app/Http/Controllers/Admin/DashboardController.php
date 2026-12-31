<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'services_total' => Service::query()->count(),
            'services_active' => Service::query()->where('is_active', true)->count(),
            'articles_total' => Article::query()->count(),
            'articles_published' => Article::query()->where('is_published', true)->count(),
            'google_form_configured' => trim((string) Setting::getValue('google_form_url', '')) !== '',
        ];

        $latestArticles = Article::query()->latest('updated_at')->take(5)->get();
        $latestServices = Service::query()->orderBy('sort_order')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latestArticles', 'latestServices'));
    }
}
