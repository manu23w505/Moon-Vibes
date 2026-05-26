<x-layout>
    <x-slot name="title">Formulario De Productos</x-slot>
    <div class="container mt-5">
        @if (session('status'))
            <div class="alert alert-success shadow-lg border-0 mb-4" style="background-color: #2ecc71; color: white;">
                {{ session('status') }}
            </div>
        @endif
        <form action="{{URL('/productos/save')}}" method="post" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre del disco</label>
                    <input id="disco" name="disco" type="text" class="form-control border-secondary" placeholder="Si Ayer Fuera Hoy">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Artista / Banda</label>
                    <input id="artista" name="artista" type="text" class="form-control  border-secondary" placeholder="Morat">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Género Musical</label>
                    <input id="genero" name="genero" type="text" class="form-control border-secondary" placeholder="Pop Latino">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Precio</label>
                    <input id="precio" name="precio" type="number" class="form-control border-secondary" placeholder=" 120000">
                </div>
            </div>

                <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-50">Formato deseado</label>
                    <select name="tipo" class="form-select bg-dark text-white border-secondary">
                        <option value="" selected disabled>Selecciona uno...</option>
                        <option value="vinilo">Vinilo (LP)</option>
                        <option value="cassette">Cassette</option>
                        <option value="cd">CD Edición Especial</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label d-block">Preferencia de estado</label>
                
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="estado" id="nuevo" value="nuevo" checked>
                    <label class="form-check-label" for="nuevo">Nuevo / Sellado</label>
                </div>

                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="estado" id="usado" value="usado">
                    <label class="form-check-label" for="usado">Segunda mano (Vintage)</label>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                    <label class="form-label">Año de lanzamiento</label>
                    <input id="fecha_lanzamiento" name="fecha_lanzamiento" type="date" class="form-control border-secondary" placeholder=" 2024">
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Stock disponible</label>
                <input id="stock" name="stock" type="number" class="form-control border-secondary" placeholder="10">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha de ingreso al registro</label>
                <input id="fecha_ingreso_registro" name="fecha_ingreso_registro" type="date" class="form-control border-secondary">
            </div>
            
            <div class="col-md-6 mb-3">
                <label class="form-label">Fecha de última modificación</label>
                <input id="fecha_ultima_modificacion" name="fecha_ultima_modificacion" type="date" class="form-control border-secondary">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Foto del producto</label>
                <input id="foto_P" name="foto_P" type="file" class="form-control border-secondary">
            </div>

            <input type="submit" class="btn btn-lg text-white w-100" style="background-color: #7b2cbf; border-radius: 10px;" value="Registrar Producto"> 
        </form>
    </div>
</x-layout>