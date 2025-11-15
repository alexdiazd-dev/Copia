@props([ 
<<<<<<< HEAD
    'id' => null,
=======
    'id'=> null,
>>>>>>> fdcdc3307d38698f399c2b5c96c3e6363c90ce3a
    'imagen' => 'default.jpg',
    'nombre' => 'Nombre del producto',
    'descripcion' => 'Descripción del producto',
    'precio' => 0.00,
    'ver' => '#'
])

<div class="card shadow-sm border-0 rounded-4 overflow-hidden" style="width: 18rem;">
    <img 
        src="{{ asset('storage/productos/' . $imagen) }}" 
        class="card-img-top" 
        alt="{{ $nombre }}" 
        style="height: 200px; object-fit: cover;"
    >

    <div class="card-body text-center">
        <h5 class="card-title fw-semibold text-truncate">{{ $nombre }}</h5>
        <p class="text-muted small mb-2">{{ $descripcion }}</p>

        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
            S/ {{ number_format($precio, 2) }}
        </span>
    </div>

    <div class="card-footer bg-white border-0 d-flex justify-content-around pb-3">

        <a href="{{ $ver }}" class="btn btn-detalle rounded-pill btn-sm">
            Ver detalles
        </a>

    <!-- Aquí va el botón actualizado -->
        <button 
            type="button"
            class="btn btn-agregar-carrito rounded-pill btn-sm"
            data-id="{{ $id }}"
            data-nombre="{{ $nombre }}"
            data-precio="{{ $precio }}"
            data-imagen="{{ $imagen }}"
        >
            Agregar a Carrito
        </button>

    </div>
</div>

@once
    @push('styles')
        <style>
            .btn-detalle {
                background-color: #F7ECE4;
                color: #876e6eff;
            }
            .btn-detalle:hover {
                background-color: #f9e6d9ff;
                color: #876e6eff;
            }

            /* Botón Agregar a Carrito */
            .btn-agregar-carrito {
                background-color: #9f9fef;
                color: #fff;
            }
            .btn-agregar-carrito:hover {
                background-color: #8888f3ff;
                color: #fff;
            }
        </style>
    @endpush
@endonce
