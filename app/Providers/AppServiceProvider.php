<?php

namespace App\Providers;

use App\Queries\InicioQuery;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as Vista;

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

        View::composer('layouts._menu', function (Vista $vista) {
            // Inicio ya entrega estos datos; en las demás páginas se consultan al mostrar el menú.
            $contadores = $vista->getData()['contadoresMenu'] ?? app(InicioQuery::class)->contadores();
            $vista->with('contadoresMenu', $contadores);
        });
    }
}
