<x-layout>
    <x-slot name="title">Listado de Estados</x-slot>

    <div class="container mt-5">
        @if (session('status'))
            <div class="alert alert-success border-0 mb-4" style="background-color: #2ecc71; color: white;">
                {{ session('status') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">Estados de Productos</h2>
            <a href="{{ url('estados/insertar') }}" class="btn btn-primary" style="background-color: #7b2cbf; border: none;">
                + Agregar Estado
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover border-secondary align-middle">
                <thead class="text-secondary">
                    <tr>
                        <th style="width: 15%">ID</th>
                        <th>Nombre del Estado</th>
                        <th style="width: 25%">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    @foreach ($estados as $estado)
                    <tr>
                        <td>{{ $estado->id }}</td>
                        <td>
                            <span class="badge" style="background-color: {{ $estado->nombre_estado == 'nuevo' ? '#2ecc71' : '#f1c40f' }}">
                                {{ strtoupper($estado->nombre_estado) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                @if(!empty($estado))
                                <form action="">
                                <a href="/estados/editar/{{ $estado->id }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                </form>
                                @endif
                                <form action="">
                                    <a href="/estados/eliminar/{{ $estado->id }}" class="btn btn-sm btn-outline-danger">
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

        @if($estados->isEmpty())
            <div class="text-center text-secondary mt-4">
                <p>No hay estados registrados.</p>
            </div>
        @endif
    </div>
</x-layout>