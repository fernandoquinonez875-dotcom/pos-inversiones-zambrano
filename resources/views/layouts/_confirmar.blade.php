{{-- Modal de confirmación compartido. Lo usa cualquier formulario con data-confirmar:
     <form ... data-confirmar="Eliminar producto"
               data-confirmar-mensaje="El producto pasará a la papelera."
               data-confirmar-boton="Eliminar producto"
               data-confirmar-tipo="peligro"> --}}
<x-modal id="modal-confirmar" titulo="Confirmar" icono="aviso" peligro>
    <x-slot:acciones>
        <x-boton variante="secundario" data-cerrar-modal autofocus>Cancelar</x-boton>
        <x-boton variante="peligro" data-confirmar-aceptar>
            <span data-confirmar-verbo>Confirmar</span>
        </x-boton>
    </x-slot:acciones>
</x-modal>
