@props([ 
    'id' => null,
    'imagen' => 'default.jpg',
    'nombre' => 'Nombre del producto',
    'descripcion' => 'Descripción del producto',
    'precio' => 0.00,
    'ver' => '#',
    'categoria' => 'Repostería'
])

<div {{ $attributes->merge(['class' => 'card shadow-sm border-0 rounded-4 overflow-hidden product-card h-100 d-flex flex-column w-100']) }}>
    <div class="position-relative">
        <img 
            src="{{ asset('storage/' . $imagen) }}" 
            class="card-img-top" 
            alt="{{ $nombre }}" 
            style="height: 210px; object-fit: cover;"
        >

        <div class="price-chip shadow-sm">
            <i class="bi bi-tag me-1"></i> S/ {{ number_format($precio, 2) }}
        </div>
        <span class="qty-pill d-none" id="pill-{{ $id }}">0</span>
    </div>

    <div class="card-body pb-2">
        <h5 class="card-title fw-semibold mb-1 text-brown">{{ $nombre }}</h5>
        <p class="text-muted small mb-3 two-lines">{{ $descripcion }}</p>

        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="badge rounded-pill" style="background-color:#fbe9d7;color:#6b4c3b;">
                <i class="bi bi-cupcake me-1"></i> D'Nokali
            </span>
            <span class="badge rounded-pill" style="background-color:#e8defa;color:#4b3c3a;">{{ $categoria }}</span>
        </div>
    </div>

        <div class="card-footer bg-white border-0 d-flex align-items-center gap-2 pb-3 px-3 mt-auto">
        <button 
            type="button"
            class="btn btn-detalle rounded-pill btn-sm px-3 btn-ver-detalle"
            data-id="{{ $id }}"
            data-nombre="{{ $nombre }}"
            data-descripcion="{{ $descripcion }}"
            data-precio="{{ $precio }}"
            data-imagen="{{ asset('storage/' . $imagen) }}"
            data-categoria="{{ $categoria }}"
            data-ver="{{ $ver }}"
        >
            Ver detalles
        </button>

        <div class="ms-auto d-flex align-items-center gap-2">
            <div class="qty-bubble d-none" data-product-id="{{ $id }}">
                <button class="btn icon-btn btn-card-remove" data-id="{{ $id }}" aria-label="Eliminar del carrito">
                    <i class="bi bi-trash"></i>
                </button>
                <button class="btn icon-btn btn-card-minus" data-id="{{ $id }}" aria-label="Reducir cantidad">
                    <i class="bi bi-dash"></i>
                </button>
                <span class="qty-number" id="qty-card-{{ $id }}">1</span>
                <button class="btn icon-btn btn-card-plus" data-id="{{ $id }}" aria-label="Aumentar cantidad">
                    <i class="bi bi-plus"></i>
                </button>
            </div>

            <button 
                type="button"
                class="btn btn-agregar-carrito rounded-pill btn-sm px-3"
                data-id="{{ $id }}"
                data-nombre="{{ $nombre }}"
                data-precio="{{ $precio }}"
                data-imagen="{{ $imagen }}"
            >
                <i class="bi bi-bag-heart me-1"></i> Agregar
            </button>
        </div>
    </div>

</div>

@once
    @push('styles')
        <style>
            .product-card {
                transition: transform 0.15s ease, box-shadow 0.15s ease;
                background: linear-gradient(180deg, rgba(231,218,241,0.15), #fff);
                min-height: 100%;
            }
            .product-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 10px 28px rgba(0,0,0,0.06);
            }
            .price-chip {
                position: absolute;
                bottom: 12px;
                left: 12px;
                background: #fbe1d6;
                color: #6b4c3b;
                padding: 0.38rem 0.9rem;
                border-radius: 999px;
                font-weight: 600;
                letter-spacing: -0.2px;
            }
            .two-lines {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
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

            .qty-bubble {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                background: #f4f0ff;
                border-radius: 999px;
                padding: 6px 10px;
                box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            }
            .qty-bubble .icon-btn {
                width: 30px;
                height: 30px;
                border-radius: 50%;
                background: #a89cf3;
                color: #fff;
                border: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 0;
            }
            .qty-bubble .icon-btn:hover {
                background: #8c7bd8;
            }
            .qty-bubble .btn-card-remove {
                background: #a89cf3;
                color: #fff;
            }
            .qty-bubble .btn-card-remove:hover {
                background: #8c7bd8;
            }
            .qty-number {
                min-width: 18px;
                text-align: center;
                font-weight: 600;
                color: #4b3c3a;
            }

            .qty-pill {
                position: absolute;
                top: 10px;
                right: 10px;
                background: #a89cf3;
                color: #fff;
                border-radius: 999px;
                min-width: 32px;
                height: 32px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                font-weight: 700;
                box-shadow: 0 4px 10px rgba(0,0,0,0.12);
            }
        </style>
    @endpush
@endonce
