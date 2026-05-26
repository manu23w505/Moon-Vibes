<x-layout>
    <x-slot name="title">Comunidad Moon Vibes</x-slot>

    <div class="container mt-5">
        @if (session('status'))
            <div class="alert alert-success border-0 mb-4" style="background-color: #2ecc71; color: white;">
                {{ session('status') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">Nuestra Comunidad ^^</h2>
            <a href="{{ url('usuarios/insertar') }}" class="btn btn-primary" style="background-color: #7b2cbf; border: none;">
                + Nuevo Miembro
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover border-secondary align-middle">
                <thead class="text-secondary">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Contacto</th>
                        <th>Cumpleaños</th>
                        <th>Red Social</th>
                        <th>Foto</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    @foreach ($usuarios as $usuario)
                    <tr>
                        <td>{{ $usuario->id }}</td>
                        <td class="fw-bold">{{ $usuario->nombre }}</td>
                        <td>
                            <small class="d-block">{{ $usuario->email }}</small>
                            <small class="text-secondary">{{ $usuario->telefono }}</small>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($usuario->fecha_nacimiento)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-info text-dark">
                                {{ $usuario->red_social }}
                            </span>
                        </td>
                        <td><img src="{{asset($usuario->foto_U)}}" alt="Usuario: {{$usuario->nombre }}" width="200" height="200"></td>
                        <td>
                            <div class="d-flex gap-2">
                                @if(!empty($usuario))
                                <form action="">
                                <a href="/usuarios/editar/{{ $usuario->id }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                </form>
                                @endif
                                <form action="">
                                    <a href="/usuarios/eliminar/{{ $usuario->id }}" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($usuarios->isEmpty())
            <div class="text-center text-secondary mt-5">
                <p>Aún no hay miembros en la comunidad. ¡Sé el primero!</p>
            </div>
        @endif
    </div>
</x-layout>