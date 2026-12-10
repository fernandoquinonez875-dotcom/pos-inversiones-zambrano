<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Producto\IndexProductoRequest;
use App\Http\Requests\Producto\StoreProductoRequest;
use App\Http\Requests\Producto\UpdateProductoRequest;
use App\Models\Categoria;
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

        $productos = $this->consulta->listar($filtros);

        // Si la petición es AJAX solo se devuelve la tabla.
        if ($request->ajax()) {
            return view('productos._tabla', ['productos' => $productos, 'papelera' => false]);
        }

        return view('productos.index', [
            'productos' => $productos,
            'categorias' => Categoria::orderBy('nombre')->get(),
            'filtros' => $filtros,
        ]);
    }

    public function papelera(IndexProductoRequest $request)
    {
        $filtros = $request->validated();
        $filtros['existencia_baja'] = $request->boolean('existencia_baja');

        $productos = $this->consulta->listar($filtros, true);

        if ($request->ajax()) {
            return view('productos._tabla', ['productos' => $productos, 'papelera' => true]);
        }

        return view('productos.papelera', [
            'productos' => $productos,
            'categorias' => Categoria::orderBy('nombre')->get(),
            'filtros' => $filtros,
        ]);
    }

    public function create()
    {
        return view('productos.create', [
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function store(StoreProductoRequest $request)
    {
        $this->servicio->crear($request->validated());

        return redirect()->route('productos.index')->with('exito', 'Producto creado correctamente.');
    }

    public function show($id)
    {
        $producto = Producto::with([
            'categoria',
            'historialPrecios' => fn ($q) => $q->orderByDesc('fecha')->orderByDesc('id'),
        ])->findOrFail($id);

        return view('productos.show', ['producto' => $producto]);
    }

    public function edit($id)
    {
        return view('productos.edit', [
            'producto' => Producto::findOrFail($id),
            'categorias' => Categoria::orderBy('nombre')->get(),
        ]);
    }

    public function update(UpdateProductoRequest $request, $id)
    {
        $this->servicio->actualizar((int) $id, $request->validated());

        return redirect()->route('productos.index')->with('exito', 'Producto actualizado correctamente.');
    }

    public function destroy($id)
    {
        $resultado = $this->servicio->eliminar((int) $id);

        if ($resultado === 'desactivado') {
            return redirect()->route('productos.index')
                ->with('exito', 'El producto tiene ventas, por eso no se eliminó: quedó desactivado.');
        }

        return redirect()->route('productos.index')->with('exito', 'Producto eliminado. Está en la papelera.');
    }

    public function restaurar($id)
    {
        $this->servicio->restaurar((int) $id);

        return redirect()->route('productos.papelera')->with('exito', 'Producto restaurado correctamente.');
    }
}
