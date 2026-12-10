<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Categoria\StoreCategoriaRequest;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        return response()->json(Categoria::orderBy('nombre')->get());
    }

    public function store(StoreCategoriaRequest $request)
    {
        $categoria = new Categoria();
        $categoria->nombre = $request->validated()['nombre'];
        $categoria->save();

        return response()->json($categoria, 201);
    }
}
