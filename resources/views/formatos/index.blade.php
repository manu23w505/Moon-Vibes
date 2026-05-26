<x-layout>
    <x-slot name="title">Listado de Formatos - Moon Vibes</x-slot>

    <div class="container mt-5">
        @if (session('status'))
            <div class="alert alert-success border-0 mb-4" style="background-color: #2ecc71; color: white;">
                {{ session('status') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-white">Formatos Disponibles</h2>
            <a href="{{ url('formatos/insertar') }}" class="btn btn-primary" style="background-color: #7b2cbf; border: none;">
                + Nuevo Formato
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-hover border-secondary align-middle">
                <thead class="text-secondary">
                    <tr>
                        <th style="width: 10%">ID</th>
                        <th>Descripción del Formato</th>
                        <th>Icono</th>
                        <th style="width: 25%">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-white">
                    @foreach ($formatos as $formato)
                    <tr>
                        <td>{{ $formato->id }}</td>
                        <td class="text-capitalize">{{ $formato->nomformato }}</td>
                        <td>
                            @if($formato->nomformato == 'vinilo')
                                <span class="badge bg-dark border border-info text-info">Vinilo (LP)</span>
                            @elseif($formato->nomformato == 'cassette')
                                <span class="badge bg-dark border border-warning text-warning">Cassette</span>
                            @elseif($formato->nomformato == 'cd')
                                <span class="badge bg-dark border border-primary text-primary">CD Edition</span>
                            @else
                                <span class="badge bg-secondary">Otro</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                @if(!empty($formato))
                                <form action="">
                                <a href="/formatos/editar/{{ $formato->id }}" class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                </form>
                                @endif
                                <form action="">
                                    <a href="/formatos/eliminar/{{ $formato->id }}" class="btn btn-sm btn-outline-danger">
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

        @if($formatos->isEmpty())
            <div class="text-center text-secondary mt-4">
                <p>No hay formatos configurados aún.</p>
            </div>
        @endif
    </div>
</x-layout>