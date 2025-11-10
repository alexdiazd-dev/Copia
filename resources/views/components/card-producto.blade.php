
@props([
    // Simulación de los campos de la tabla `productos`
    'id_producto' => null,
    'id_categoria' => 1,
    'nombre' => 'Producto Demo',
    'descripcion' => 'Descripción de ejemplo del producto.',
    'precio' => '0.00',
    'imagen' => 'https://via.placeholder.com/800x450?text=Sin+imagen',
    'stock' => 0,
    'estado' => 'Disponible',
])

@php
    // Identificador para usar en data-*; si no viene id_producto, generamos uno único para evitar atributos vacíos
    $cardId = $id_producto ?? uniqid('producto_');
    $imgSrc = $imagen ?? 'https://via.placeholder.com/800x450?text=Sin+imagen';
    // Asegurar formato decimal para precio
    $precioFormateado = is_numeric($precio) ? number_format((float)$precio, 2) : $precio;
@endphp

<div class="card border-0 shadow-sm h-100 product-card" data-card-id="{{ $cardId }}">
    <div class="ratio ratio-4x3">
        <img src="{{ $imgSrc }}" alt="{{ $nombre }}" class="card-img-top rounded-top" style="object-fit:cover;" onerror="this.src='https://via.placeholder.com/800x450?text=Sin+imagen'">
    </div>

    <div class="card-body d-flex flex-column">
        <h5 class="card-title mb-2 text-truncate">{{ $nombre }}</h5>

        <div class="mb-3">
            <div class="fw-semibold text-dark">$ {{ $precioFormateado }}</div>
        </div>

        <div class="mt-auto d-flex justify-content-start gap-2">
            {{-- Botón Ver Detalle con todos los datos en data-* --}}
            <x-button
                texto="Ver Detalle"
                icono="eye"
                color="primary"
                size="sm"
                extraClasses="btn-detalle"
                data-id="{{ $cardId }}"
                data-categoria="{{ $id_categoria }}"
                data-nombre="{{ $nombre }}"
                data-descripcion="{{ $descripcion }}"
                data-precio="{{ $precio }}"
                data-imagen="{{ $imgSrc }}"
                data-stock="{{ $stock }}"
                data-estado="{{ $estado }}"
                data-bs-toggle="modal"
                data-bs-target="#productoModal"
            />

            {{-- Botón Editar con los mismos data-* --}}
            <x-button
                texto="Editar"
                icono="pencil"
                color="outline-secondary"
                size="sm"
                extraClasses="btn-editar"
                data-id="{{ $cardId }}"
                data-categoria="{{ $id_categoria }}"
                data-nombre="{{ $nombre }}"
                data-descripcion="{{ $descripcion }}"
                data-precio="{{ $precio }}"
                data-imagen="{{ $imgSrc }}"
                data-stock="{{ $stock }}"
                data-estado="{{ $estado }}"
                data-bs-toggle="modal"
                data-bs-target="#productoModal"
            />

            {{-- Botón Eliminar --}}
            <x-button
                texto="Eliminar"
                icono="trash"
                color="outline-danger"
                size="sm"
                extraClasses="btn-eliminar"
                data-id="{{ $cardId }}"
            />
        </div>
    </div>
</div>
