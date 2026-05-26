<x-layout>
    <x-slot name="title">Formulario De Productos</x-slot>
    <div class="container mt-5">

        @if (!@empty($productos))
        <form action="{{URL('/productos/update/'.$productos->id)}}" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre del disco</label>
                    <input id="disco" name="disco" value="{{$productos->disco}}" type="text" class="form-control border-secondary">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Artista / Banda</label>
                    <input id="artista" name="artista" value="{{$productos->artista}}" type="text" class="form-control border-secondary">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Género Musical</label>
                    <input id="genero" name="genero" value="{{$productos->genero}}" type="text" class="form-control border-secondary">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Precio</label>
                    <input id="precio" name="precio" value="{{$productos->precio}}" type="number" class="form-control border-secondary">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-50">Formato deseado</label>
                    <select name="tipo" class="form-select bg-dark text-white border-secondary">
                        <option value="" disabled>Selecciona uno...</option>
                        <option value="vinilo" {{ $productos->tipo == 'vinilo' ? 'selected' : '' }}>Vinilo (LP)</option>
                        <option value="cassette" {{ $productos->tipo == 'cassette' ? 'selected' : '' }}>Cassette</option>
                        <option value="cd" {{ $productos->tipo == 'cd' ? 'selected' : '' }}>CD Edición Especial</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Preferencia de estado</label>
                
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="estado" id="nuevo" value="nuevo" 
                        {{ $productos->estado == 'nuevo' ? 'checked' : '' }}>
                    <label class="form-check-label" for="nuevo">Nuevo / Sellado</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="estado" id="usado" value="usado"
                        {{ $productos->estado == 'usado' ? 'checked' : '' }}>
                    <label class="form-check-label" for="usado">Segunda mano (Vintage)</label>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Año de lanzamiento</label>
                    <input id="fecha_lanzamiento" name="fecha_lanzamiento" value="{{$productos->fecha_lanzamiento}}" type="date" class="form-control border-secondary">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stock disponible</label>
                    <input id="stock" name="stock" value="{{$productos->stock}}" type="number" class="form-control border-secondary">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de ingreso</label>
                    <input id="fecha_ingreso_registro" name="fecha_ingreso_registro" value="{{$productos->fecha_ingreso_registro}}" type="date" class="form-control border-secondary">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Última modificación</label>
                    <input id="fecha_ultima_modificacion" name="fecha_ultima_modificacion" value="{{$productos->fecha_ultima_modificacion}}" type="date" class="form-control border-secondary">
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-md-2">
                    <label class="form-label">Foto actual:</label>
                    <img src="{{ asset($productos->foto_P) }}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                </div>
                <div class="col-md-10">
                    <label for="foto_P" class="form-label">Cambiar Fotografía (Opcional)</label>
                    <input type="file" class="form-control border-secondary" id="foto_P" name="foto_P">
                    <small class="text-secondary">Deja este campo vacío si no quieres cambiar la foto actual.</small>
                </div>
            </div>

            <input type="submit" class="btn btn-lg text-white w-100 mt-3" style="background-color: #7b2cbf; border-radius: 10px;" value="Actualizar Producto"> 
        </form>
        @endif
    </div>
</x-layout>