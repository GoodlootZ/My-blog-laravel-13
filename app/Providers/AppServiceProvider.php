<?php

namespace App\Providers;

use App\Repositories\AuthRepository;
use App\Repositories\Interface\AuthRepositoryInterface;
use App\Repositories\Interface\AuthServiceInterface;
use App\Repositories\Interface\PostRepositoryInterface;
use App\Repositories\Interface\UserServiceInterface;
use App\Repositories\PostRepository;
use App\Service\AuthService;
use App\Service\UserService;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //При подключении интерфейса будет использоваться сам репозиторий
        $this->app->bind(PostRepositoryInterface::class, PostRepository::class);
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(UserServiceInterface::class,UserService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('components.paginator');
        Paginator::defaultSimpleView('components.paginator');
    }
}
