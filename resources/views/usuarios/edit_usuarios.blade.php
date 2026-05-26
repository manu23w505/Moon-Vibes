<x-layout>
    <x-slot name="title">Usuarios :D</x-slot>
    <div class="container mt-5">
        <br>
        <p>Actualizate!</p>

        @if(!@empty($usuario))
        <form method="post" action="{{URL('/usuarios/update/'.$usuario->id)}}" enctype="multipart/form-data" class="p-4 border rounded-3">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre</label>
                    <input id="nombre" name="nombre" value="{{$usuario->nombre}}" type="text" class="form-control border-secondary" placeholder="Tu Nombre Completo">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tu Email</label>
                    <input id="email" name="email" value="{{$usuario->email}}" type="text" class="form-control  border-secondary" placeholder="tu.email@ejemplo.com">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-50">Fecha de nacimiento</label>
                    <input id="fecha_nacimiento" name="fecha_nacimiento" value="{{$usuario->fecha_nacimiento}}" type="date" class="form-control border-secondary">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Red Social</label>
                    <input id="red_social" name="red_social" value="{{$usuario->red_social}}" type="text" class="form-control border-secondary" placeholder="Instagram">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Telefono</label>
                <input id="telefono" name="telefono" value="{{$usuario->telefono}}" type="text" class="form-control border-secondary" placeholder="3001234567">
            </div>

            <div class="row mb-4">
                <div class="col-md-2">
                    <label class="form-label">Foto actual:</label>
                    <img src="{{ asset($usuario->foto_U) }}" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                </div>
                <div class="col-md-10">
                    <label for="foto_U" class="form-label">Cambiar Fotografía (Opcional)</label>
                    <input type="file" class="form-control border-secondary" id="foto_U" name="foto_U">
                    <small class="text-secondary">Deja este campo vacío si no quieres cambiar la foto actual.</small>
                </div>
            </div>

            <input type="submit" class="btn btn-lg text-white w-100" style="background-color: #7b2cbf; border-radius: 10px;" value="Actualizar Información">
        </form>
        @endif
    </div>
</x-layout>