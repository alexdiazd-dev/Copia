@props([
    'id' => null,
    'nombre' => 'Producto Ejemplo',
    'precio' => 0,
    'descripcion' => 'Descripción breve del producto.',
    'imagen' => null,
])

@php
    $imgSrc = $imagen ?? 'https://via.placeholder.com/800x450?text=Sin+imagen';
    $cardId = $id ?? uniqid('p_');
@endphp

<div class="card border-0 shadow-sm h-100 product-card" data-card-id="{{ $cardId }}">
    @if($imgSrc)
        <img src="{{ $imgSrc }}" class="card-img-top rounded-top" style="height:180px;object-fit:cover;" alt="{{ $nombre }}">
    @endif

    <div class="card-body d-flex flex-column">
        <h5 class="card-title mb-2">{{ $nombre }}</h5>

        <div class="mb-3">
            <div class="fw-semibold text-brown">$ {{ number_format((float)$precio, 2) }}</div>
        </div>

        <div class="mt-auto d-flex justify-content-between align-items-center">
            <div class="btn-group" role="group" aria-label="Acciones">
                <button type="button" class="btn btn-sm btn-outline-primary btn-detalle"
                    data-id="{{ $cardId }}"
                    data-nombre="{{ $nombre }}"
                    data-precio="{{ $precio }}"
                    data-descripcion="{{ $descripcion }}"
                    data-imagen="{{ $imgSrc }}"
                    data-bs-toggle="modal" data-bs-target="#productoModal">
                    <i class="bi bi-eye"></i>
                </button>

                <button type="button" class="btn btn-sm btn-outline-secondary btn-editar"
                    data-id="{{ $cardId }}"
                    data-nombre="{{ $nombre }}"
                    data-precio="{{ $precio }}"
                    data-descripcion="{{ $descripcion }}"
                    data-imagen="{{ $imgSrc }}"
                    data-bs-toggle="modal" data-bs-target="#productoModal">
                    <i class="bi bi-pencil"></i>
                </button>

                <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-id="{{ $cardId }}">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>
    </div>
</div>
