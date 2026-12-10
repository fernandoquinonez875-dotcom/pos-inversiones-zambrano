<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Factura\IndexFacturaRequest;
use App\Http\Requests\Factura\StoreFacturaRequest;
use App\Http\Requests\Factura\UpdateFacturaRequest;
use App\Models\Factura;
use App\Models\Producto;
use App\Queries\FacturaQuery;
use App\Services\FacturaService;

class FacturaController extends Controller
{
    public function __construct(
        private FacturaQuery $consulta,
        private FacturaService $servicio
    ) {
    }

    public function index(IndexFacturaRequest $request)
    {
        $filtros = $request->validated();
        $facturas = $this->consulta->listar($filtros);

        if ($request->ajax()) {
            return view('facturas._tabla', ['facturas' => $facturas, 'papelera' => false]);
        }

        return view('facturas.index', ['facturas' => $facturas, 'filtros' => $filtros]);
    }

    public function papelera(IndexFacturaRequest $request)
    {
        $filtros = $request->validated();
        $facturas = $this->consulta->listar($filtros, true);

        if ($request->ajax()) {
            return view('facturas._tabla', ['facturas' => $facturas, 'papelera' => true]);
        }

        return view('facturas.papelera', ['facturas' => $facturas, 'filtros' => $filtros]);
    }

    public function create()
    {
        // Solo se ofrecen productos activos con existencia.
        $productos = Producto::where('estado', 'activo')
            ->where('existencia_actual', '>', 0)
            ->orderBy('nombre')
            ->get(['id', 'codigo', 'nombre', 'unidad_medida', 'precio_venta', 'existencia_actual']);

        return view('facturas.create', ['productos' => $productos]);
    }

    public function store(StoreFacturaRequest $request)
    {
        $factura = $this->servicio->emitir($request->validated());

        return redirect()->route('facturas.show', $factura->id)
            ->with('exito', "Factura {$factura->numero_factura} emitida por L " . number_format($factura->total, 2) . '.');
    }

    public function show($id)
    {
        $factura = Factura::with('detalles.producto')->findOrFail($id);

        return view('facturas.show', ['factura' => $factura]);
    }

    public function edit($id)
    {
        $factura = Factura::findOrFail($id);

        if (! $factura->estaEmitida()) {
            return redirect()->route('facturas.show', $factura->id)
                ->withErrors(['general' => 'No se puede editar una factura anulada.']);
        }

        return view('facturas.edit', ['factura' => $factura]);
    }

    public function update(UpdateFacturaRequest $request, $id)
    {
        $this->servicio->actualizar((int) $id, $request->validated());

        return redirect()->route('facturas.show', $id)->with('exito', 'Factura actualizada correctamente.');
    }

    public function anular($id)
    {
        $this->servicio->anular((int) $id);

        return redirect()->route('facturas.show', $id)
            ->with('exito', 'Factura anulada: la existencia de los productos se devolvió.');
    }

    public function destroy($id)
    {
        $this->servicio->eliminar((int) $id);

        return redirect()->route('facturas.index')
            ->with('exito', 'Factura eliminada. Si estaba emitida, se anuló y se devolvió la existencia.');
    }

    public function restaurar($id)
    {
        $this->servicio->restaurar((int) $id);

        return redirect()->route('facturas.papelera')->with('exito', 'Factura restaurada (queda anulada).');
    }
}
