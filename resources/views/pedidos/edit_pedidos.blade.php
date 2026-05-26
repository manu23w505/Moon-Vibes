<x-layout>
    <x-slot name="title">Editar Pedido #{{ $pedido->id }}</x-slot>
    <div class="container mt-5">
        <form action="{{ url('/pedidos/update/'.$pedido->id) }}" method="post" class="p-4 border rounded-3 bg-dark text-white">
            @csrf
            <h2 class="mb-4">Modificar Pedido</h2>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Seleccionar Disco</label>
                    <select id="select_producto" name="productos_id" class="form-select bg-dark text-white border-secondary">
                        @foreach($productos as $p)
                            <option value="{{ $p->id }}" 
                                    data-artista="{{ $p->artista }}" 
                                    data-genero="{{ $p->genero }}"
                                    data-precio="{{ $p->precio }}"
                                    {{ $pedido->productos_id == $p->id ? 'selected' : '' }}>
                                {{ $p->artista }} - {{ $p->nombre_disco ?? 'ID: '.$p->id }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Miembro de la Comunidad</label>
                    <select name="usuarios_id" class="form-select bg-dark text-white border-secondary">
                        @foreach($usuarios as $u)
                            <option value="{{ $u->id }}" {{ $pedido->usuarios_id == $u->id ? 'selected' : '' }}>
                                {{ $u->nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label">Artista</label>
                    <input type="text" id="display_artista" name="artista" value="{{ $pedido->artista }}" class="form-control bg-dark text-white border-secondary" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Género</label>
                    <input type="text" id="display_genero" name="genero" value="{{ $pedido->genero }}" class="form-control bg-dark text-white border-secondary" readonly>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" id="display_precio" name="precio" value="{{ $pedido->precio }}" class="form-control bg-dark text-white border-secondary" readonly>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Formato</label>
                    <select name="formatos_id" class="form-select bg-dark text-white border-secondary">
                        <option value="1" {{ $pedido->formatos_id == 1 ? 'selected' : '' }}>Vinilo (LP)</option>
                        <option value="2" {{ $pedido->formatos_id == 2 ? 'selected' : '' }}>Cassette</option>
                        <option value="3" {{ $pedido->formatos_id == 3 ? 'selected' : '' }}>CD</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Estado del Producto</label>
                    <select name="estados_id" class="form-select bg-dark text-white border-secondary">
                        <option value="1" {{ $pedido->estados_id == 1 ? 'selected' : '' }}>Nuevo</option>
                        <option value="2" {{ $pedido->estados_id == 2 ? 'selected' : '' }}>Usado</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Notas Adicionales</label>
                <textarea name="notes" class="form-control bg-dark text-white border-secondary" rows="2">{{ $pedido->notas }}</textarea>
            </div>

            <button type="submit" class="btn btn-lg text-white w-100" style="background-color: #7b2cbf;">Guardar Cambios</button>
        </form>
    </div>

    <script>
        document.getElementById('select_producto').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            
            document.getElementById('display_artista').value = selected.getAttribute('data-artista');
            document.getElementById('display_genero').value = selected.getAttribute('data-genero');
            document.getElementById('display_precio').value = selected.getAttribute('data-precio');
        });
    </script>
</x-layout>