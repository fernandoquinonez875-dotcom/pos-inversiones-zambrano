<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function store(Request $request)
    {
        // Bolsa de errores aparte para no mezclarlos con los del formulario de producto.
        $datos = $request->validateWithBag('categoria', [
            'nombre_categoria' => ['required', 'string', 'max:100', 'unique:categorias,nombre'],
        ], [
            'nombre_categoria.required' => 'Escriba el nombre de la categoría.',
            'nombre_categoria.max' => 'El nombre no puede pasar de 100 caracteres.',
            'nombre_categoria.unique' => 'Esa categoría ya existe (puede estar borrada).',
        ]);

        $categoria = new Categoria();
        $categoria->nombre = $datos['nombre_categoria'];
        $categoria->save();

        return back()->with('exito', 'Categoría creada correctamente.');
    }
}
