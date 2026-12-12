<?php

namespace App\Providers;

use App\Queries\InicioQuery;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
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

        // Un contador de intentos por pantalla. Sin nombre, todas las rutas que usan
        // throttle:6,1 comparten el mismo contador, y crear una cuenta gastaría
        // los intentos de inicio de sesión.
        RateLimiter::for('registro', fn (Request $p) => Limit::perMinute(6)->by($p->ip()));
        RateLimiter::for('contrasena', fn (Request $p) => Limit::perMinute(6)->by($p->ip()));

        View::composer('layouts._menu', function (Vista $vista) {
            // Inicio ya entrega estos datos; en las demás páginas se consultan al mostrar el menú.
            $contadores = $vista->getData()['contadoresMenu'] ?? app(InicioQuery::class)->contadores();
            $vista->with('contadoresMenu', $contadores);
        });
    }
}
