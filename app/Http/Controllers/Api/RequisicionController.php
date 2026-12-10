<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Requisicion\IndexRequisicionRequest;
use App\Http\Requests\Requisicion\RecibirRequisicionRequest;
use App\Http\Requests\Requisicion\StoreRequisicionRequest;
use App\Http\Requests\Requisicion\UpdateRequisicionRequest;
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
        return response()->json($this->consulta->listar($request->validated()));
    }

    public function papelera(IndexRequisicionRequest $request)
    {
        return response()->json($this->consulta->listar($request->validated(), true));
    }

    public function store(StoreRequisicionRequest $request)
    {
        $requisicion = $this->servicio->crear($request->validated());

        return response()->json($requisicion->load('detalles.producto'), 201);
    }

    public function show($id)
    {
        return response()->json(Requisicion::with('detalles.producto')->findOrFail($id));
    }

    public function update(UpdateRequisicionRequest $request, $id)
    {
        $requisicion = $this->servicio->actualizar((int) $id, $request->validated());

        return response()->json($requisicion->load('detalles.producto'));
    }

    public function enviar($id)
    {
        $requisicion = $this->servicio->enviar((int) $id);

        return response()->json($requisicion->load('detalles.producto'));
    }

    public function recibir(RecibirRequisicionRequest $request, $id)
    {
        $requisicion = $this->servicio->recibir((int) $id, $request->validated()['detalles']);

        return response()->json($requisicion->load('detalles.producto'));
    }

    public function cancelar($id)
    {
        $requisicion = $this->servicio->cancelar((int) $id);

        return response()->json($requisicion->load('detalles.producto'));
    }

    public function destroy($id)
    {
        $this->servicio->eliminar((int) $id);

        return response()->noContent();
    }

    public function restaurar($id)
    {
        $requisicion = $this->servicio->restaurar((int) $id);

        return response()->json($requisicion->load('detalles.producto'));
    }
}
