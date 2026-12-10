<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Producto\IndexProductoRequest;
use App\Http\Requests\Producto\StoreProductoRequest;
use App\Http\Requests\Producto\UpdateProductoRequest;
use App\Models\Producto;
use App\Queries\ProductoQuery;
use App\Services\ProductoService;

class ProductoController extends Controller
{
    public function __construct(
        private ProductoQuery $consulta,
        private ProductoService $servicio
    ) {
    }

    public function index(IndexProductoRequest $request)
    {
        $filtros = $request->validated();
        $filtros['existencia_baja'] = $request->boolean('existencia_baja');

        return response()->json($this->consulta->listar($filtros));
    }

    public function papelera(IndexProductoRequest $request)
    {
        $filtros = $request->validated();
        $filtros['existencia_baja'] = $request->boolean('existencia_baja');

        return response()->json($this->consulta->listar($filtros, true));
    }

    public function store(StoreProductoRequest $request)
    {
        $producto = $this->servicio->crear($request->validated());

        return response()->json($producto->load('categoria'), 201);
    }

    public function show($id)
    {
        $producto = Producto::with([
            'categoria',
            'historialPrecios' => fn ($q) => $q->orderByDesc('fecha')->orderByDesc('id'),
        ])->findOrFail($id);

        return response()->json($producto);
    }

    public function update(UpdateProductoRequest $request, $id)
    {
        $producto = $this->servicio->actualizar((int) $id, $request->validated());

        return response()->json($producto->load('categoria'));
    }

    public function destroy($id)
    {
        $resultado = $this->servicio->eliminar((int) $id);

        if ($resultado === 'desactivado') {
            return response()->json([
                'message' => 'El producto tiene ventas, por eso no se eliminó: quedó desactivado.',
            ]);
        }

        return response()->noContent();
    }

    public function restaurar($id)
    {
        $producto = $this->servicio->restaurar((int) $id);

        return response()->json($producto->load('categoria'));
    }
}
