<x-layout>
    <x-slot name="title">Listado de Pedidos - Moon Vibes</x-slot>

    <div class="container mt-5">
        @if (session('status'))
            <div class="alert alert-success border-0 mb-4" style="background-color: #2ecc71; color: white;">
                {{ session('status') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">Pedidos Registrados</h2>
            <a href="{{ url('/pedidos/insertar') }}" class="btn btn-primary" style="background-color: #7b2cbf; border: none;">
                + Nuevo Pedido
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover border-secondary align-middle">
                <thead class="text-secondary">
                    <tr>
                        <th>ID Pedido</th>
                        <th>ID Disco</th> <th>Artista</th>
                        <th>Formato</th>
                        <th>Usuario</th>
                        <th>Precio</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th style="width: 15%">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    @foreach ($pedidos as $pedido)
                    <tr>
                        <td class="text-secondary">#{{ $pedido->id }}</td>
                        
                        <td>
                            <span class="badge bg-dark border border-secondary">{{ $pedido->productos_id }}</span>
                        </td>

                        <td class="fw-bold text-info">{{ $pedido->artista }}</td>
                        
                        <td>
                            @if($pedido->formatos_id == 1) <span class="badge border border-warning text-warning">Vinilo</span>
                            @elseif($pedido->formatos_id == 2) <span class="badge border border-primary text-primary">Cassette</span>
                            @else <span class="badge border border-info text-info">CD</span> @endif
                        </td>

                        <td>ID: {{ $pedido->usuarios_id }}</td>

                        <td class="text-success">${{ number_format($pedido->precio, 2) }}</td>

                        <td>
                            <span class="badge {{ $pedido->estados_id == 1 ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $pedido->estados_id == 1 ? 'Nuevo' : 'Usado' }}
                            </span>
                        </td>

                        <td>{{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/y') }}</td>

                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ url('/pedidos/editar/' . $pedido->id) }}" class="btn btn-sm btn-outline-info">
                                    Editar
                                </a>

                                <form action="{{ url('/pedidos/eliminar/' . $pedido->id) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este pedido?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        Borrar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($pedidos->isEmpty())
            <div class="text-center text-secondary mt-4">
                <p>No hay pedidos registrados todavía.</p>
            </div>
        @endif
    </div>
</x-layout>