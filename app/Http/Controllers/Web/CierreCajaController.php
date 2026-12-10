<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\CierreCaja\CerrarCierreCajaRequest;
use App\Http\Requests\CierreCaja\IndexCierreCajaRequest;
use App\Http\Requests\CierreCaja\StoreCierreCajaRequest;
use App\Http\Requests\CierreCaja\UpdateCierreCajaRequest;
use App\Models\CierreCaja;
use App\Models\Factura;
use App\Queries\CierreCajaQuery;
use App\Services\CierreCajaService;

class CierreCajaController extends Controller
{
    public function __construct(
        private CierreCajaQuery $consulta,
        private CierreCajaService $servicio
    ) {
    }

    public function index(IndexCierreCajaRequest $request)
    {
        $filtros = $request->validated();
        $cierres = $this->consulta->listar($filtros);

        if ($request->ajax()) {
            return view('cierres._tabla', ['cierres' => $cierres, 'papelera' => false]);
        }

        return view('cierres.index', ['cierres' => $cierres, 'filtros' => $filtros]);
    }

    public function papelera(IndexCierreCajaRequest $request)
    {
        $filtros = $request->validated();
        $cierres = $this->consulta->listar($filtros, true);

        if ($request->ajax()) {
            return view('cierres._tabla', ['cierres' => $cierres, 'papelera' => true]);
        }

        return view('cierres.papelera', ['cierres' => $cierres, 'filtros' => $filtros]);
    }

    public function create()
    {
        return view('cierres.create');
    }

    public function store(StoreCierreCajaRequest $request)
    {
        $cierre = $this->servicio->abrir($request->validated());

        return redirect()->route('cierres.show', $cierre->id)->with('exito', 'Caja abierta para el ' . $cierre->fecha->format('d/m/Y') . '.');
    }

    public function show($id)
    {
        $cierre = CierreCaja::findOrFail($id);

        return view('cierres.show', [
            'cierre' => $cierre,
            'resumen' => $this->servicio->resumen($cierre),
            'facturas' => Factura::whereDate('fecha', $cierre->fecha)->orderBy('fecha')->get(),
        ]);
    }

    public function edit($id)
    {
        return view('cierres.edit', ['cierre' => CierreCaja::findOrFail($id)]);
    }

    public function update(UpdateCierreCajaRequest $request, $id)
    {
        $this->servicio->actualizar((int) $id, $request->validated());

        return redirect()->route('cierres.show', $id)->with('exito', 'Cierre actualizado correctamente.');
    }

    public function formularioCerrar($id)
    {
        $cierre = CierreCaja::findOrFail($id);

        if (! $cierre->estaAbierto()) {
            return redirect()->route('cierres.show', $cierre->id)
                ->withErrors(['general' => 'Este cierre ya está cerrado.']);
        }

        return view('cierres.cerrar', [
            'cierre' => $cierre,
            'resumen' => $this->servicio->resumen($cierre),
        ]);
    }

    public function cerrar(CerrarCierreCajaRequest $request, $id)
    {
        $cierre = $this->servicio->cerrar((int) $id, $request->validated());

        $mensaje = match ($cierre->tipo_diferencia) {
            'faltante' => 'Caja cerrada con un faltante de L ' . number_format(abs($cierre->diferencia), 2) . '.',
            'sobrante' => 'Caja cerrada con un sobrante de L ' . number_format($cierre->diferencia, 2) . '.',
            default => 'Caja cerrada: el efectivo cuadra.',
        };

        return redirect()->route('cierres.show', $id)->with('exito', $mensaje);
    }

    public function destroy($id)
    {
        $this->servicio->eliminar((int) $id);

        return redirect()->route('cierres.index')->with('exito', 'Cierre eliminado. Está en la papelera.');
    }

    public function restaurar($id)
    {
        $this->servicio->restaurar((int) $id);

        return redirect()->route('cierres.papelera')->with('exito', 'Cierre restaurado correctamente.');
    }
}
