<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Vista propia de paginación (en español, sin depender de Tailwind).
        Paginator::defaultView('pagination.paginacion');
    }
}
