<x-layout>
    <x-slot name="title">Lista de Vinilos {{ $disponibles }}</x-slot>

    <div class="container mt-5">
        <h2 class="text-white mb-4">Lista de vinilos {{ $disponibles }}</h2>

        @if(count($vender) > 0)
            <div class="alert alert-info bg-dark text-info border-info">
                Este arreglo tiene {{ count($vender) }} discos.
            </div>
            
            <div class="table-responsive shadow rounded-4">
                <table class="table table-dark table-hover mb-0">
                    <thead class="table-secondary text-dark">
                        <tr>
                            <th scope="col" class="ps-4">Nombre del Disco</th>
                            <th scope="col" class="text-center" style="width: 150px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($vender as $vinilo)
                            <tr>
                                <td class="ps-4 align-middle">{{ $vinilo }}</td>
                                <td class="text-center">
                                    <a href="#" class="btn btn-outline-warning btn-sm me-2" title="Actualizar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-outline-danger btn-sm" title="Eliminar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="alert alert-danger">No hay datos en el arreglo</div>
        @endif
    </div>
</x-layout>