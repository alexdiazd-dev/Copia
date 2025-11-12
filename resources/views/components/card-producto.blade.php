@props([
    'imagen' => 'default.jpg',
    'nombre' => 'Nombre del producto',
    'descripcion' => 'Descripción del producto',
    'precio' => 0.00,
    'ver' => '#',
    'editar' => '#',
    'eliminar' => '#'
])

<div class="card shadow-sm border-0 rounded-4 overflow-hidden" style="width: 18rem;">
    <img src="{{ asset('storage/' . $imagen) }}" class="card-img-top" alt="{{ $nombre }}" style="height: 200px; object-fit: cover;">

    <div class="card-body text-center">
        <h5 class="card-title fw-semibold text-truncate">{{ $nombre }}</h5>
        <p class="text-muted small mb-2">{{ $descripcion }}</p>
        <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
            S/ {{ number_format($precio, 2) }}
        </span>
    </div>

    <div class="card-footer bg-white border-0 d-flex justify-content-around pb-3">
        <a href="{{ $ver }}" class="btn btn-outline-secondary rounded-pill btn-sm">Ver detalles</a>
        <a href="{{ $editar }}" class="btn btn-outline-primary rounded-pill btn-sm">Editar</a>
        <a href="{{ $eliminar }}" class="btn btn-outline-danger rounded-pill btn-sm">Eliminar</a>
    </div>
</div>
