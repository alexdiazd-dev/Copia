@props([
    'image' => null,
    'entrega' => null,
    'estado' => null,
    // Clase de color opcional para el estado (e.g. text-success, text-primary)
    'estadoClass' => 'text-success',
])

<div class="card bg-white border-0 shadow-sm mb-3">
    <div class="card-body d-flex align-items-center gap-3">
        <div class="flex-shrink-0">
            <img src="{{ $image }}" alt="Producto" class="rounded" style="width:80px;height:80px;object-fit:cover;">
        </div>
        <div class="flex-grow-1">
            <div class="small fw-semibold {{ $estadoClass }}">{{ $estado }}</div>
            <div class="fw-semibold text-brown mt-1">Fecha de entrega: {{ $entrega }}</div>
        </div>
    </div>
</div>
