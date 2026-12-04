<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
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
        Paginator::useBootstrapFour();

        // Сбрасываем кэш категорий, когда меняются категории или посты (от постов зависит posts_count)
        $forget = function () {
            Cache::forget('cats');
        };
        Category::saved($forget);
        Category::deleted($forget);
        Post::saved($forget);
        Post::deleted($forget);

        // Категории в сайдбаре (с количеством постов)
        view()->composer('layouts.sidebar', function ($view) {
            // В кэш кладём ПРОСТОЙ МАССИВ, а не коллекцию моделей: в Laravel 13
            // (config/cache.php, serializable_classes = false) объекты из кэша
            // не восстанавливаются, и $cat превращался в строку/«неполный класс».
            $cats = Cache::remember('cats', 1800, function () {
                return Category::withCount('posts')
                    ->orderBy('posts_count', 'desc')
                    ->get(['id', 'title', 'slug'])
                    ->map(fn ($c) => [
                        'title' => $c->title,
                        'slug' => $c->slug,
                        'posts_count' => $c->posts_count,
                    ])
                    ->all();
            });

            // обратно превращаем массивы в объекты, чтобы в шаблоне работало $cat->slug
            $view->with('cats', collect($cats)->map(fn ($c) => (object) $c));
            $view->with('popular_posts', Post::orderBy('views', 'desc')->limit(3)->get());
        });

    }
}
