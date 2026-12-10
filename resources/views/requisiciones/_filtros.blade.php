{{-- Búsqueda y filtros de requisiciones. Recibe: $accion, $filtros --}}
<form method="GET" action="{{ $accion }}" class="filtros" data-listado-form>
    <div>
        <label for="q">Buscar (número o solicitante)</label>
        <input type="text" id="q" name="q" maxlength="100" value="{{ $filtros['q'] ?? '' }}">
    </div>

    <div>
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="">Todos</option>
            @foreach (['pendiente' => 'Pendiente', 'enviada' => 'Enviada', 'recibida' => 'Recibida', 'cancelada' => 'Cancelada'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(($filtros['estado'] ?? '') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="fecha_desde">Solicitada desde</label>
        <input type="date" id="fecha_desde" name="fecha_desde" value="{{ $filtros['fecha_desde'] ?? '' }}">
    </div>

    <div>
        <label for="fecha_hasta">Solicitada hasta</label>
        <input type="date" id="fecha_hasta" name="fecha_hasta" value="{{ $filtros['fecha_hasta'] ?? '' }}">
    </div>

    <div>
        <label for="per_page">Por página</label>
        <select id="per_page" name="per_page">
            @foreach ([10, 15, 25, 50] as $cantidad)
                <option value="{{ $cantidad }}" @selected(($filtros['per_page'] ?? 10) == $cantidad)>{{ $cantidad }}</option>
            @endforeach
        </select>
    </div>

    <div class="acciones">
        <button type="submit" class="boton">Buscar</button>
        <a href="{{ $accion }}" class="boton boton-sec">Limpiar</a>
    </div>
</form>
@foreach (['q', 'estado', 'fecha_desde', 'fecha_hasta', 'per_page'] as $campo)
    @error($campo) <div class="error-campo">{{ $message }}</div> @enderror
@endforeach
