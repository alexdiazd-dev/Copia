@props([
    'carrito' => [],
    'total' => 0
])

<div class="card-resumen-pedido shadow-sm rounded-4 p-4">

    {{-- Título --}}
    <h4 class="fw-bold text-brown text-center mb-4">Su pedido</h4>

    {{-- Lista de productos --}}
    <div class="lista-resumen mb-3">

        @forelse($carrito as $item)
            <div class="d-flex align-items-center mb-3">

                {{-- Imagen --}}
                <img src="{{ $item['imagen'] ? asset('storage/' . $item['imagen']) : '' }}"
                     class="rounded-3"
                     style="width: 60px; height: 60px; object-fit: cover;">

                {{-- Datos --}}
                <div class="ms-3 flex-grow-1">
                    <div class="fw-semibold text-brown" style="font-size: 0.95rem;">
                        {{ $item['nombre'] }}
                    </div>

                    <div class="text-muted" style="font-size: 0.85rem;">
                        Cantidad: {{ $item['cantidad'] }}
                    </div>
                </div>

                {{-- Subtotal --}}
                <div class="fw-bold text-brown" style="font-size: 0.95rem;">
                    S/ {{ number_format($item['precio'] * $item['cantidad'], 2) }}
                </div>

            </div>
        @empty
            <p class="text-center text-muted">Tu carrito está vacío</p>
        @endforelse

    </div>

    <hr>

    {{-- Total --}}
    <div class="d-flex justify-content-between my-3">
        <span class="fw-semibold text-brown">Total</span>
        <span class="fw-bold text-brown">S/ {{ number_format($total, 2) }}</span>
    </div>

    {{-- BOTÓN QUE ENVÍA EL FORMULARIO DE LA IZQUIERDA --}}
    <div class="mt-4">
        <button type="submit"
                form="form-envio"
                class="btn btn-agregar w-100 rounded-pill py-2">
            Continuar compra
        </button>
    </div>

</div>
