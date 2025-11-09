@props([
    'image' => null,
    'entrega' => null,
    'estado' => null,
    // Clase de color opcional para el estado (e.g. text-success, text-primary)
    'estadoClass' => 'text-secondary',
    // Nombre del producto
    'product' => null,
    // ID único para el modal
    'modalId' => 'verCompraModal',
    // Total pagado (string formateado, ej: "S/ 150.00")
    'total' => null,
])

<div class="card bg-white border-0 shadow-sm mb-3">
    <div class="card-body d-flex align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="flex-shrink-0">
                <img src="{{ $image }}" alt="Producto" class="rounded" style="width:80px;height:80px;object-fit:cover;">
            </div>
            <div>
                <div class="small fw-semibold {{ $estadoClass }}">{{ $estado }}</div>
                <div class="fw-semibold text-brown mt-1">Fecha de entrega: {{ $entrega }}</div>
                <div class="text-muted" style="font-size: 0.95rem;">{{ $product }}</div>
                @if(isset($slot) && trim($slot) !== '')
                    <div class="mt-2">{{ $slot }}</div>
                @endif
            </div>
        </div>

        <div class="text-end">
            <button type="button" class="btn btn-lavanda rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                Ver compra
            </button>
        </div>
    </div>
</div>

<!-- Botón para ver detalles del pedido -->
<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detalle de la compra</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex align-items-start gap-3 mb-3">
            <img src="{{ $image }}" alt="Producto" class="rounded" style="width:90px;height:90px;object-fit:cover;">
            <div class="flex-grow-1">
                <div class="fw-semibold text-brown">{{ $product }}</div>
                <div class="small {{ $estadoClass }}">Estado: {{ $estado }}</div>
            </div>
        </div>

        <ul class="list-group mb-3">
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span class="text-brown">Fecha de entrega</span>
                <span class="text-muted">{{ $entrega }}</span>
            </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span class="text-brown">Total pagado</span>
                <span class="fw-semibold">{{ $total }}</span>
            </li>
        </ul>

        @isset($slot)
            <div class="mt-2">
                {{ $slot }}
            </div>
        @endisset
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
