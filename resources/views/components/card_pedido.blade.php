@props([
    'image' => null,
    'entrega' => null,
    'estado' => null,
    'estadoClass' => 'text-secondary',
    'product' => null,
    'total' => null,
    'ver' => null,   {{-- URL a detalles --}}
])

<div class="card bg-white border-0 shadow-sm mb-3">
    <div class="card-body d-flex align-items-center justify-content-between gap-3">
        
        {{-- Imagen + datos --}}
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $image }}" 
                 alt="Producto" 
                 class="rounded" 
                 style="width:80px;height:80px;object-fit:cover;">
            
            <div>
                <div class="small fw-semibold {{ $estadoClass }}">{{ $estado }}</div>
                <div class="fw-semibold text-brown mt-1">Fecha de Pedido: {{ $entrega }}</div>
                <div class="text-muted" style="font-size: 0.95rem;">{{ $product }}</div>

                {{-- Slot opcional extra --}}
                @if(trim($slot) !== '')
                    <div class="mt-2 small text-muted">
                        {{ $slot }}
                    </div>
                @endif
            </div>
        </div>

        {{-- Botón ver detalles --}}
        <div class="text-end">
            <a href="{{ $ver }}" class="btn btn-lavanda rounded-3 px-4">
                Ver detalles
            </a>
        </div>
    </div>
</div>


