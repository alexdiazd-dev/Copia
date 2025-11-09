@props([
    'estado' => 'Pendiente',
    'color' => 'bg-light text-brown border', 
    'nombre' => 'Usuario',
    'fecha' => '01/01/2025'
])

<div class="card border-0 shadow-sm rounded-4 p-3 h-100">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center">
        <h6 class="fw-semibold mb-0">{{ $nombre }}</h6>
        <span class="badge {{ $color }} rounded-pill px-3 py-1">{{ $estado }}</span>
    </div>
    <small class="text-muted">{{ $fecha }}</small>

    <!-- Contenido dinámico -->
    <div class="mt-3 mb-2 text-muted">
        {{ $slot }}
    </div>

    <!-- Botón inferior -->
    <button class="btn btn-light rounded-pill mt-3 w-100 d-flex align-items-center justify-content-center shadow-sm">
        <i class="bi bi-eye me-2"></i> Ver Detalles
    </button>
</div>
