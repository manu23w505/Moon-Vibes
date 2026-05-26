<x-layout>
    <x-slot name="title0">Actualiza Estado</x-slot>
    <div class="container mt-5">
        @if (!empty($estado))
        <form action="{{URL('/estados/update/'.$estado->id)}}" method="post" class="p-4 border rounded-3">
            {{ csrf_field() }}
            <div class="mb-3">
                <label class="form-label d-block">Preferencia de estado</label>
                
            <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="nombre_estado" id="nuevo" value="nuevo" 
                        {{ $estado->nombre_estado == 'nuevo' ? 'checked' : '' }}>
                    <label class="form-check-label" for="nuevo">Nuevo / Sellado</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="nombre_estado" id="usado" value="usado"
                        {{ $estado->nombre_estado == 'usado' ? 'checked' : '' }}>
                    <label class="form-check-label" for="usado">Segunda mano (Vintage)</label>
                </div>
            </div>

            <input type="submit" class="btn btn-lg text-white w-100" style="background-color: #7b2cbf; border-radius: 10px;" value="Guardar Cambios">
        </form>
        @endif
    </div>
</x-layout>