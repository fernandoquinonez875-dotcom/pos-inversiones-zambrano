<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CierreCaja\CerrarCierreCajaRequest;
use App\Http\Requests\CierreCaja\IndexCierreCajaRequest;
use App\Http\Requests\CierreCaja\StoreCierreCajaRequest;
use App\Http\Requests\CierreCaja\UpdateCierreCajaRequest;
use App\Models\CierreCaja;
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
        return response()->json($this->consulta->listar($request->validated()));
    }

    public function papelera(IndexCierreCajaRequest $request)
    {
        return response()->json($this->consulta->listar($request->validated(), true));
    }

    public function store(StoreCierreCajaRequest $request)
    {
        $cierre = $this->servicio->abrir($request->validated());

        return response()->json($this->conResumen($cierre), 201);
    }

    public function show($id)
    {
        return response()->json($this->conResumen(CierreCaja::findOrFail($id)));
    }

    public function update(UpdateCierreCajaRequest $request, $id)
    {
        $cierre = $this->servicio->actualizar((int) $id, $request->validated());

        return response()->json($this->conResumen($cierre));
    }

    public function cerrar(CerrarCierreCajaRequest $request, $id)
    {
        $cierre = $this->servicio->cerrar((int) $id, $request->validated());

        return response()->json($this->conResumen($cierre));
    }

    public function destroy($id)
    {
        $this->servicio->eliminar((int) $id);

        return response()->noContent();
    }

    public function restaurar($id)
    {
        $cierre = $this->servicio->restaurar((int) $id);

        return response()->json($this->conResumen($cierre));
    }

    // Agrega los totales del día y el tipo de diferencia a la respuesta.
    private function conResumen(CierreCaja $cierre): array
    {
        return array_merge($cierre->toArray(), [
            'tipo_diferencia' => $cierre->tipo_diferencia,
            'resumen' => $this->servicio->resumen($cierre),
        ]);
    }
}
