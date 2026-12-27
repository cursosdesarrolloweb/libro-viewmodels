<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Facades\View::composer('menu', function (View $view) {
            $view->with('menuCategories', Category::options());
        });
    }
}
