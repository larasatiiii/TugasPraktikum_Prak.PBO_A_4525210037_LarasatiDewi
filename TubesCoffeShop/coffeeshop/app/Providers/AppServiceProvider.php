<?php

namespace App\Providers;

use App\Contracts\MenuRepositoryInterface;
use App\Contracts\PesananRepositoryInterface;
use App\Contracts\TransactionManagerInterface;
use App\Repositories\EloquentMenuRepository;
use App\Repositories\EloquentPesananRepository;
use App\Support\DatabaseTransactionManager;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(MenuRepositoryInterface::class, EloquentMenuRepository::class);
        $this->app->bind(PesananRepositoryInterface::class, EloquentPesananRepository::class);
        $this->app->bind(TransactionManagerInterface::class, DatabaseTransactionManager::class);
    }

    public function boot(): void
    {
        //
    }
}