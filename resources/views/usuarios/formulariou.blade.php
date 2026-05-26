<x-layout>
    <x-slot name="title">Formulario De Usuarios :D</x-slot>
    <div class="container mt-5">
        <br>
        <h2>Unete a nosotros ^^</h2>
        <p>Completa el formulario para unirte a nuestra comunidad!</p>
        @if (session('status'))
            <div class="alert alert-success shadow-lg border-0 mb-4" style="background-color: #2ecc71; color: white;">
                {{ session('status') }}
            </div>
        @endif

        <form action="{{URL('/usuarios/save')}}" method="post" enctype="multipart/form-data" class="p-4 border rounded-3">
            {{ csrf_field() }}
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nombre</label>
                    <input id="nombre" name="nombre" type="text" class="form-control border-secondary" placeholder="Tu Nombre Completo">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tu Email</label>
                    <input id="email" name="email" type="text" class="form-control  border-secondary" placeholder="tu.email@ejemplo.com">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-50">Fecha de nacimiento</label>
                    <input id="fecha_nacimiento" name="fecha_nacimiento" type="date" class="form-control border-secondary">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Red Social</label>
                    <input id="red_social" name="red_social" type="text" class="form-control border-secondary" placeholder="Instagram">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Telefono</label>
                <input id="telefono" name="telefono" type="text" class="form-control border-secondary" placeholder="3001234567">
            </div>

            <div class="mb-4">
                <label for="foto_U" class="form-label">Fotografía</label>
                <input type="file" class="form-control" id="foto_U" name="foto_U">

            </div>

            <input type="submit" class="btn btn-lg text-white w-100" style="background-color: #7b2cbf; border-radius: 10px;" value="Registrarme!">
        </form>
    </div>
</x-layout>
