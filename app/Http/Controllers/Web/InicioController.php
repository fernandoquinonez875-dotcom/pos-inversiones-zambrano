<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inicio\IndexInicioRequest;
use App\Queries\InicioQuery;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(IndexInicioRequest $request, InicioQuery $consulta): View
    {
        return view('inicio', $consulta->resumen($request->validated('mes')));
    }
}
