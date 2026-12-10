<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Compra\IndexCompraRequest;
use App\Http\Requests\Compra\StoreCompraRequest;
use App\Http\Requests\Compra\UpdateCompraRequest;
use App\Models\Compra;
use App\Models\Producto;
use App\Queries\CompraQuery;
use App\Services\CompraService;

class CompraController extends Controller
{
    public function __construct(
        private CompraQuery $consulta,
        private CompraService $servicio
    ) {
    }

    public function index(IndexCompraRequest $request)
    {
        $filtros = $request->validated();
        $compras = $this->consulta->listar($filtros);

        if ($request->ajax()) {
            return view('compras._tabla', ['compras' => $compras, 'papelera' => false]);
        }

        return view('compras.index', ['compras' => $compras, 'filtros' => $filtros]);
    }

    public function papelera(IndexCompraRequest $request)
    {
        $filtros = $request->validated();
        $compras = $this->consulta->listar($filtros, true);

        if ($request->ajax()) {
            return view('compras._tabla', ['compras' => $compras, 'papelera' => true]);
        }

        return view('compras.papelera', ['compras' => $compras, 'filtros' => $filtros]);
    }

    public function create()
    {
        return view('compras.create', ['productos' => $this->productosParaLineas()]);
    }

    public function store(StoreCompraRequest $request)
    {
        $compra = $this->servicio->crear($request->validated());

        return redirect()->route('compras.show', $compra->id)->with('exito', 'Compra registrada como pendiente.');
    }

    public function show($id)
    {
        $compra = Compra::with('detalles.producto')->findOrFail($id);

        return view('compras.show', ['compra' => $compra]);
    }

    public function edit($id)
    {
        $compra = Compra::with('detalles')->findOrFail($id);

        if (! $compra->estaPendiente()) {
            return redirect()->route('compras.show', $compra->id)
                ->withErrors(['general' => 'No se puede editar una compra que ya fue recibida.']);
        }

        return view('compras.edit', [
            'compra' => $compra,
            'productos' => $this->productosParaLineas(),
        ]);
    }

    public function update(UpdateCompraRequest $request, $id)
    {
        $this->servicio->actualizar((int) $id, $request->validated());

        return redirect()->route('compras.show', $id)->with('exito', 'Compra actualizada correctamente.');
    }

    public function recibir($id)
    {
        $this->servicio->recibir((int) $id);

        return redirect()->route('compras.show', $id)
            ->with('exito', 'Compra recibida: la existencia y el precio de costo de los productos se actualizaron.');
    }

    public function destroy($id)
    {
        $this->servicio->eliminar((int) $id);

        return redirect()->route('compras.index')->with('exito', 'Compra eliminada. Está en la papelera.');
    }

    public function restaurar($id)
    {
        $this->servicio->restaurar((int) $id);

        return redirect()->route('compras.papelera')->with('exito', 'Compra restaurada correctamente.');
    }

    private function productosParaLineas()
    {
        return Producto::orderBy('nombre')->get(['id', 'codigo', 'nombre', 'unidad_medida', 'precio_costo']);
    }
}
