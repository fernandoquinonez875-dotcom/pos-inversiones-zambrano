<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Compra\IndexCompraRequest;
use App\Http\Requests\Compra\StoreCompraRequest;
use App\Http\Requests\Compra\UpdateCompraRequest;
use App\Models\Compra;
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
        return response()->json($this->consulta->listar($request->validated()));
    }

    public function papelera(IndexCompraRequest $request)
    {
        return response()->json($this->consulta->listar($request->validated(), true));
    }

    public function store(StoreCompraRequest $request)
    {
        $compra = $this->servicio->crear($request->validated());

        return response()->json($compra->load('detalles.producto'), 201);
    }

    public function show($id)
    {
        return response()->json(Compra::with('detalles.producto')->findOrFail($id));
    }

    public function update(UpdateCompraRequest $request, $id)
    {
        $compra = $this->servicio->actualizar((int) $id, $request->validated());

        return response()->json($compra->load('detalles.producto'));
    }

    public function recibir($id)
    {
        $compra = $this->servicio->recibir((int) $id);

        return response()->json($compra->load('detalles.producto'));
    }

    public function destroy($id)
    {
        $this->servicio->eliminar((int) $id);

        return response()->noContent();
    }

    public function restaurar($id)
    {
        $compra = $this->servicio->restaurar((int) $id);

        return response()->json($compra->load('detalles.producto'));
    }
}
