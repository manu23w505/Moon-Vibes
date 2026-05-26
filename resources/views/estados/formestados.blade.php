<x-layout>
    <x-slot name="title">Estado</x-slot>
    <div class="container mt-5">
        @if (session('status'))
            <div class="alert alert-success shadow-lg border-0 mb-4" style="background-color: #2ecc71; color: white;">
                {{ session('status') }}
            </div>  
        @endif
        <br>
        <form action="{{URL('/estados/save')}}" method="post" class="p-4 border rounded-3">
            {{ csrf_field() }}
            <div class="mb-3">
                <label class="form-label d-block">Preferencia de estado</label>
                
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="nombre_estado" id="nuevo" value="nuevo" checked>
                    <label class="form-check-label" for="nuevo">Nuevo / Sellado</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="nombre_estado" id="usado" value="usado">
                    <label class="form-check-label" for="usado">Segunda mano (Vintage)</label>
                </div>
            </div>

            <input type="submit" class="btn btn-lg text-white w-100" style="background-color: #7b2cbf; border-radius: 10px;" value="Guardar">
        </form>
    </div>
</x-layout>