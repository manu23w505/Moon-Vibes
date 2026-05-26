<x-layout>
    <x-slot name="title">Formulario De Pedidos</x-slot>
    <div class="container mt-5">
        <form action="{{ url('pedidos/save') }}" method="post" class="p-4 border rounded-3 bg-dark text-white">
            @csrf
            <h2 class="mb-4 text-white">Realiza tu Pedido</h2>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Seleccionar Disco</label>
                    <select name="productos_id" class="form-select bg-dark text-white border-secondary" required>
                        <option selected disabled>Elige un disco...</option>
                        @foreach($productos as $producto)
                            <option value="{{ $producto->id }}">
                                {{ $producto->artista }} (Ref: {{ $producto->id }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Miembro de la Comunidad</label>
                    <select name="usuarios_id" class="form-select bg-dark text-white border-secondary" required>
                        <option selected disabled>¿Quién realiza el pedido?</option>
                        @foreach($usuarios as $usuario)
                            <option value="{{ $usuario->id }}">{{ $usuario->nombre }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Formato</label>
                    <select name="formatos_id" class="form-select bg-dark text-white border-secondary" required>
                        <option selected disabled>Selecciona...</option>
                        {{-- Estos IDs deben existir en tu tabla 'formatos' --}}
                        <option value="1">Vinilo (LP)</option>
                        <option value="2">Cassette</option>
                        <option value="3">CD</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Fecha de Pedido</label>
                    <input type="date" name="fecha_pedido" class="form-control bg-dark text-white border-secondary" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label d-block">Estado</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="estados_id" id="est1" value="1" checked>
                        <label class="form-check-label" for="est1">Nuevo</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="estados_id" id="est2" value="2">
                        <label class="form-check-label" for="est2">Usado</label>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Notas adicionales</label>
                <textarea name="notas" class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
            </div>

            <button type="submit" class="btn btn-lg text-white w-100" style="background-color: #7b2cbf;">
                ¡Realizar Pedido!
            </button>
        </form>
    </div>
</x-layout>