<x-layout>
    <x-slot name="title">Galería de Música</x-slot>

    <div class="container mt-5 px-4">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <div>
                <h2 class="text-white fw-bold mb-0">Colección Exclusiva</h2>
                <p class="text-white-50">Explora lo mejor en Vinilos y Cassettes</p>
            </div>
            <span class="badge rounded-pill px-3 py-2" style="background: #7b2cbf;">
                {{ count($venta) }} Productos encontrados
            </span>
        </div>
        
        <div class="row g-4"> @foreach($venta as $producto)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="item p-3 text-center h-100 d-flex flex-column" 
                         style="background: #1a1a1e; border-radius: 25px; border: 1px solid rgba(255,255,255,0.05); transition: all 0.3s ease;">
                        
                        <div class="overflow-hidden mb-3" style="border-radius: 20px; position: relative;">
                            <img src="{{ asset($producto['foto']) }}" 
                                 alt="{{ $producto['disco'] }}" 
                                 class="img-fluid" 
                                 style="width: 100%; height: 280px; object-fit: cover; transition: transform 0.5s ease;">
                            
                            <span class="position-absolute top-0 start-0 m-3 badge rounded-pill bg-dark bg-opacity-75 border border-secondary">
                                {{ $producto['tipo'] }}
                            </span>
                        </div>
                        
                        <div class="mt-auto">
                            <h5 class="text-white fw-bold mb-1">{{ $producto['disco'] }}</h5>
                            <p class="mb-2" style="color: #7b2cbf; font-size: 0.9rem; letter-spacing: 1px; text-transform: uppercase;">
                                <i class="fas fa-music me-1"></i> Artista Destacado
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center bg-black bg-opacity-25 rounded-pill px-3 py-2 mt-3 border border-secondary border-opacity-25">
                                <span class="text-success fw-bold fs-5">{{ $producto['precio'] }}</span>
                                <button class="btn btn-sm text-white px-3" style="background: #7b2cbf; border-radius: 50px;">
                                    Detalles
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <style>
        .item:hover img {
            transform: scale(1.1);
        }
        .item:hover {
            box-shadow: 0 10px 30px rgba(123, 44, 191, 0.2);
            border-color: #7b2cbf !important;
        }
    </style>
</x-layout>