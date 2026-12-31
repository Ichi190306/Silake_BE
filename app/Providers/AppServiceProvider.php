<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Paginator::useTailwind();

        View::composer('*', function ($view): void {
            static $settings = null;

            if ($settings === null) {
                try {
                    $settings = Schema::hasTable('settings') ? Setting::allMap() : [];
                } catch (\Throwable) {
                    $settings = [];
                }
            }

            $view->with('siteSettings', $settings);
        });
    }
}
