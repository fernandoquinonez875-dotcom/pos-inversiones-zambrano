{{-- Búsqueda y filtros de compras. Recibe: $accion, $filtros --}}
<form method="GET" action="{{ $accion }}" class="filtros" data-listado-form>
    <div>
        <label for="q">Buscar (documento o proveedor)</label>
        <input type="text" id="q" name="q" maxlength="100" value="{{ $filtros['q'] ?? '' }}">
    </div>

    <div>
        <label for="estado">Estado</label>
        <select id="estado" name="estado">
            <option value="">Todos</option>
            <option value="pendiente" @selected(($filtros['estado'] ?? '') === 'pendiente')>Pendiente</option>
            <option value="recibida" @selected(($filtros['estado'] ?? '') === 'recibida')>Recibida</option>
        </select>
    </div>

    <div>
        <label for="fecha_desde">Desde</label>
        <input type="date" id="fecha_desde" name="fecha_desde" value="{{ $filtros['fecha_desde'] ?? '' }}">
    </div>

    <div>
        <label for="fecha_hasta">Hasta</label>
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
@foreach (['fecha_hasta', 'q', 'estado', 'per_page', 'fecha_desde'] as $campo)
    @error($campo) <div class="error-campo">{{ $message }}</div> @enderror
@endforeach
