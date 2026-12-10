<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Factura\IndexFacturaRequest;
use App\Http\Requests\Factura\StoreFacturaRequest;
use App\Http\Requests\Factura\UpdateFacturaRequest;
use App\Models\Factura;
use App\Models\Producto;
use App\Queries\FacturaQuery;
use App\Services\CierreCajaService;
use App\Services\FacturaService;

class FacturaController extends Controller
{
    public function __construct(
        private FacturaQuery $consulta,
        private FacturaService $servicio,
        private CierreCajaService $cierres
    ) {
    }

    public function index(IndexFacturaRequest $request)
    {
        $filtros = $request->validated();
        $facturas = $this->consulta->listar($filtros);

        // Días de esta página con la caja cerrada: ahí no se ofrece "Editar".
        $cerradas = $this->cierres->fechasCerradas(
            $facturas->getCollection()->map(fn ($factura) => $factura->fecha->toDateString())
        );

        if ($request->ajax()) {
            return view('facturas._tabla', ['facturas' => $facturas, 'papelera' => false, 'cerradas' => $cerradas]);
        }

        return view('facturas.index', ['facturas' => $facturas, 'filtros' => $filtros, 'cerradas' => $cerradas]);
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
        $cajaCerrada = $this->cajaCerrada($factura);

        return view('facturas.show', ['factura' => $factura, 'cajaCerrada' => $cajaCerrada]);
    }

    public function edit($id)
    {
        $factura = Factura::findOrFail($id);

        if (! $factura->estaEmitida()) {
            return redirect()->route('facturas.show', $factura->id)
                ->withErrors(['general' => 'No se puede editar una factura anulada.']);
        }

        if ($this->cajaCerrada($factura)) {
            return redirect()->route('facturas.show', $factura->id)
                ->withErrors(['general' => 'La caja de ese día ya está cerrada: la factura no se puede editar.']);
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

    private function cajaCerrada(Factura $factura): bool
    {
        $fecha = $factura->fecha->toDateString();

        return in_array($fecha, $this->cierres->fechasCerradas([$fecha]));
    }
}
