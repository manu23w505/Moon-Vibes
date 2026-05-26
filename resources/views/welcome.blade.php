<x-layout>
    <x-slot name="title">Bienvenido | Moon Vibes</x-slot>

    <div id="carouselVibes" class="carousel slide carousel-fade shadow" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselVibes" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#carouselVibes" data-bs-slide-to="1"></button>
        </div>

        <div class="carousel-inner" style="max-height: 500px;">
            <div class="carousel-item active" data-bs-interval="5000">
                <img src="{{ asset('images/tienda/imguno.png') }}" class="d-block w-100" alt="Lanzamientos" style="object-fit: cover; height: 500px; filter: brightness(0.5);">
                <div class="carousel-caption d-none d-md-block pb-5">
                    <h2 class="neon-text display-4 fw-bold">Lanzamientos de Luna Nueva</h2>
                    <p class="fs-5">Sonidos que orbitan tu realidad.</p>
                </div>
            </div>

            <div class="carousel-item" data-bs-interval="5000">
                <img src="{{ asset('images/tienda/imgdos.png') }}" class="d-block w-100" alt="Colección" style="object-fit: cover; height: 500px; filter: brightness(0.5);">
                <div class="carousel-caption d-none d-md-block pb-5">
                    <h2 class="neon-text display-4 fw-bold">Colección Galáctica</h2>
                    <p class="fs-5">Piezas únicas de edición limitada.</p>
                </div>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselVibes" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselVibes" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <div class="container my-5">
        <section class="bento-grid">
            <div class="item large album-bg featured">
                <div class="text-center p-4">
                    <h2 class="fw-bold">Álbum del Mes</h2>
                    <p>Explora el sonido del espacio profundo.</p>
                </div>
            </div>
            
            <div class="item medium vinilos-bg shadow">
                <span>Vinilos</span>
            </div>
            
            <div class="item small cassette-bg shadow">
                <span>Cassettes</span>
            </div>
            
            <div class="item medium bg-dark border-secondary">
                <span class="text-purple" style="color:#7b2cbf">Digital</span>
            </div>
            
            <div class=" text-dark item small bg-secondary">
                <span>Novedades</span>
            </div>
        </section>
    </div>
</x-layout>