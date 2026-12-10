<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Factura\IndexFacturaRequest;
use App\Http\Requests\Factura\StoreFacturaRequest;
use App\Http\Requests\Factura\UpdateFacturaRequest;
use App\Models\Factura;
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
        return response()->json($this->consulta->listar($request->validated()));
    }

    public function papelera(IndexFacturaRequest $request)
    {
        return response()->json($this->consulta->listar($request->validated(), true));
    }

    public function store(StoreFacturaRequest $request)
    {
        $factura = $this->servicio->emitir($request->validated());

        return response()->json($factura->load('detalles.producto'), 201);
    }

    public function show($id)
    {
        return response()->json(Factura::with('detalles.producto')->findOrFail($id));
    }

    public function update(UpdateFacturaRequest $request, $id)
    {
        $factura = $this->servicio->actualizar((int) $id, $request->validated());

        return response()->json($factura->load('detalles.producto'));
    }

    public function anular($id)
    {
        $factura = $this->servicio->anular((int) $id);

        return response()->json($factura->load('detalles.producto'));
    }

    public function destroy($id)
    {
        $this->servicio->eliminar((int) $id);

        return response()->noContent();
    }

    public function restaurar($id)
    {
        $factura = $this->servicio->restaurar((int) $id);

        return response()->json($factura->load('detalles.producto'));
    }
}
