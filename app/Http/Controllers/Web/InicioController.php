<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Queries\InicioQuery;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(InicioQuery $consulta): View
    {
        return view('inicio', $consulta->resumen());
    }
}
