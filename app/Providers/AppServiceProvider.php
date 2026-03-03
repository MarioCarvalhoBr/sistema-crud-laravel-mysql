<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator; // 1. IMPORTAÇÃO OBRIGATÓRIA AQUI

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
        // 2. DIZ AO LARAVEL PARA USAR O BOOTSTRAP 5 NA PAGINAÇÃO
        Paginator::useBootstrapFive();
    }
}
