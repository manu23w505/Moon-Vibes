<x-layout>
    <x-slot name="title">Inventario de Productos - Moon Vibes</x-slot>

    <div class="container mt-5">
        @if (session('status'))
            <div class="alert alert-success border-0 mb-4" style="background-color: #2ecc71; color: white;">
                {{ session('status') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">Inventario de Discos</h2>
            <a href="{{ url('productos/insertar') }}" class="btn btn-primary" style="background-color: #7b2cbf; border: none;">
                + Registrar Producto
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover border-secondary align-middle">
                <thead class="text-secondary">
                    <tr>
                        <th>Id</th>
                        <th>Disco</th>
                        <th>Artista</th>
                        <th>Precio</th>
                        <th>Formato</th>
                        <th>Estado</th>
                        <th>Stock</th>
                        <th>Foto</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    @foreach ($productos as $producto)
                    <tr>
                        <td>{{ $producto->id }}</td>
                        <td>
                            <span class="fw-bold">{{ $producto->disco }}</span><br>
                            <small class="text-secondary">{{ $producto->genero }}</small>
                        </td>
                        <td>{{ $producto->artista }}</td>
                        <td>${{ number_format($producto->precio, 2) }}</td>
                        <td>
                            <span class="badge bg-secondary text-uppercase">{{ $producto->tipo }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $producto->estado == 'nuevo' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ ucfirst($producto->estado) }}
                            </span>
                        </td>
                        <td>
                            @if($producto->stock <= 5)
                                <span class="text-danger fw-bold">{{ $producto->stock }} <i class="bi bi-exclamation-triangle"></i></span>
                            @else
                                {{ $producto->stock }}
                            @endif
                        </td>
                        <td><img src="{{asset($producto->foto_P)}}" alt="Producto: {{ $producto->disco }}" width="200" height="200">
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                @if(!empty($producto))
                                <form action="">
                                <a href="/productos/editar/{{ $producto->id }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                </form>
                                @endif
                                <form action="">
                                    <a href="/productos/eliminar/{{ $producto->id }}" class="btn btn-sm btn-outline-danger">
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

        @if($productos->isEmpty())
            <div class="text-center text-secondary mt-5">
                <i class="bi bi-disc fa-3x mb-3"></i>
                <p>No hay productos en el inventario.</p>
            </div>
        @endif
    </div>
</x-layout>