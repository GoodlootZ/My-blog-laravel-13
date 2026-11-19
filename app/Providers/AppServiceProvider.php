<?php

namespace App\Providers;

use App\Perositories\Interface\PostRepositoryInterface;
use App\Repositories\PostRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PostRepositoryInterface::class, PostRepository::class);
        //При подключении интерфейса будет использоваться сам репозиторий
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
