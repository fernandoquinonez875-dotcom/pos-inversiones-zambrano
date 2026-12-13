@php
    $hayFiltros = request()->filled('q') || request()->filled('estado');
@endphp

@if ($usuarios->total() > 0)
    <x-tabla etiqueta="Lista de usuarios">
        <thead>
            <tr>
                <th scope="col" class="col-flexible">Nombre</th>
                <th scope="col">Usuario</th>
                <th scope="col" class="col-flexible">Correo</th>
                <th scope="col">Estado</th>
                <th scope="col" class="col-acciones"><span class="solo-lector">Acciones</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($usuarios as $usuario)
                <tr>
                    <td class="col-flexible">
                        <span class="recortar" data-tooltip="{{ $usuario->name }}" title="{{ $usuario->name }}">{{ $usuario->name }}</span>
                    </td>
                    <td><span class="recortar recortar-codigo" data-tooltip="{{ $usuario->username }}" title="{{ $usuario->username }}">{{ $usuario->username }}</span></td>
                    <td class="col-flexible">
                        <span class="recortar" data-tooltip="{{ $usuario->email }}" title="{{ $usuario->email }}">{{ $usuario->email }}</span>
                    </td>
                    <td><x-badge :estado="$usuario->estado" /></td>
                    <td class="col-acciones">
                        <div class="acciones-tabla">
                            @if ($usuario->estado === 'pendiente')
                                <form method="POST" action="{{ route('usuarios.aprobar', $usuario->id) }}">
                                    @csrf
                                    <x-boton tipo="submit" variante="secundario" icono="ver" peq :carga="false">Aprobar</x-boton>
                                </form>
                                <form method="POST" action="{{ route('usuarios.rechazar', $usuario->id) }}"
                                      data-confirmar="Rechazar solicitud"
                                      data-confirmar-mensaje="La solicitud de «{{ $usuario->name }}» se eliminará. Esta persona podrá enviar otra solicitud."
                                      data-confirmar-boton="Rechazar"
                                      data-confirmar-tipo="peligro">
                                    @csrf
                                    @method('DELETE')
                                    <x-boton tipo="submit" variante="secundario" peq :carga="false">Rechazar</x-boton>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </x-tabla>

    <div class="tabla-pie">
        <p data-listado-resumen>
            Mostrando <strong>{{ $usuarios->firstItem() }}-{{ $usuarios->lastItem() }}</strong>
            de <strong>{{ number_format($usuarios->total()) }}</strong> {{ $usuarios->total() === 1 ? 'usuario' : 'usuarios' }}
        </p>
        {{ $usuarios->links() }}
    </div>
@elseif ($hayFiltros)
    <x-estado-vacio titulo="No hay usuarios con esos criterios" mensaje="Prueba con otro nombre, usuario o estado."
                    data-listado-resumen>
        <x-boton :href="request()->url()" variante="secundario" data-listado-limpiar>Limpiar filtros</x-boton>
    </x-estado-vacio>
@else
    <x-estado-vacio titulo="Todavía no hay usuarios" mensaje="Crea el primer usuario activo para comenzar."
                    icono="usuario" data-listado-resumen>
        <x-boton :href="route('usuarios.create')" icono="agregar">Nuevo usuario</x-boton>
    </x-estado-vacio>
@endsection
