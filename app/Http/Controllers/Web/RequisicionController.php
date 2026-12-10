<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\Requisicion\IndexRequisicionRequest;
use App\Http\Requests\Requisicion\RecibirRequisicionRequest;
use App\Http\Requests\Requisicion\StoreRequisicionRequest;
use App\Http\Requests\Requisicion\UpdateRequisicionRequest;
use App\Models\Producto;
use App\Models\Requisicion;
use App\Queries\RequisicionQuery;
use App\Services\RequisicionService;

class RequisicionController extends Controller
{
    public function __construct(
        private RequisicionQuery $consulta,
        private RequisicionService $servicio
    ) {
    }

    public function index(IndexRequisicionRequest $request)
    {
        $filtros = $request->validated();
        $requisiciones = $this->consulta->listar($filtros);

        if ($request->ajax()) {
            return view('requisiciones._tabla', ['requisiciones' => $requisiciones, 'papelera' => false]);
        }

        return view('requisiciones.index', ['requisiciones' => $requisiciones, 'filtros' => $filtros]);
    }

    public function papelera(IndexRequisicionRequest $request)
    {
        $filtros = $request->validated();
        $requisiciones = $this->consulta->listar($filtros, true);

        if ($request->ajax()) {
            return view('requisiciones._tabla', ['requisiciones' => $requisiciones, 'papelera' => true]);
        }

        return view('requisiciones.papelera', ['requisiciones' => $requisiciones, 'filtros' => $filtros]);
    }

    public function create()
    {
        return view('requisiciones.create', ['productos' => $this->productosParaLineas()]);
    }

    public function store(StoreRequisicionRequest $request)
    {
        $requisicion = $this->servicio->crear($request->validated());

        return redirect()->route('requisiciones.show', $requisicion->id)
            ->with('exito', "Requisición {$requisicion->numero_requisicion} creada como pendiente.");
    }

    public function show($id)
    {
        $requisicion = Requisicion::with('detalles.producto')->findOrFail($id);

        return view('requisiciones.show', ['requisicion' => $requisicion]);
    }

    public function edit($id)
    {
        $requisicion = Requisicion::with('detalles')->findOrFail($id);

        if (! $requisicion->estaPendiente()) {
            return redirect()->route('requisiciones.show', $requisicion->id)
                ->withErrors(['general' => 'Solo se pueden editar las requisiciones pendientes.']);
        }

        return view('requisiciones.edit', [
            'requisicion' => $requisicion,
            'productos' => $this->productosParaLineas(),
        ]);
    }

    public function update(UpdateRequisicionRequest $request, $id)
    {
        $this->servicio->actualizar((int) $id, $request->validated());

        return redirect()->route('requisiciones.show', $id)->with('exito', 'Requisición actualizada correctamente.');
    }

    public function enviar($id)
    {
        $this->servicio->enviar((int) $id);

        return redirect()->route('requisiciones.show', $id)->with('exito', 'Requisición marcada como enviada.');
    }

    public function formularioRecibir($id)
    {
        $requisicion = Requisicion::with('detalles.producto')->findOrFail($id);

        if (! $requisicion->estaEnviada()) {
            return redirect()->route('requisiciones.show', $requisicion->id)
                ->withErrors(['general' => 'Solo se puede recibir una requisición enviada.']);
        }

        return view('requisiciones.recibir', ['requisicion' => $requisicion]);
    }

    public function recibir(RecibirRequisicionRequest $request, $id)
    {
        $this->servicio->recibir((int) $id, $request->validated()['detalles']);

        return redirect()->route('requisiciones.show', $id)
            ->with('exito', 'Requisición recibida: la existencia de los productos se actualizó.');
    }

    public function cancelar($id)
    {
        $this->servicio->cancelar((int) $id);

        return redirect()->route('requisiciones.show', $id)->with('exito', 'Requisición cancelada.');
    }

    public function destroy($id)
    {
        $this->servicio->eliminar((int) $id);

        return redirect()->route('requisiciones.index')->with('exito', 'Requisición eliminada. Está en la papelera.');
    }

    public function restaurar($id)
    {
        $this->servicio->restaurar((int) $id);

        return redirect()->route('requisiciones.papelera')->with('exito', 'Requisición restaurada correctamente.');
    }

    private function productosParaLineas()
    {
        return Producto::orderBy('nombre')->get(['id', 'codigo', 'nombre', 'unidad_medida']);
    }
}
