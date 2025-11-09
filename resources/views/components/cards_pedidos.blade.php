@props([
    'image' => null,
    'entrega' => null,
    'estado' => null,
    // Clase de color opcional para el estado (e.g. text-success, text-primary)
    'estadoClass' => 'text-success',
    // Nombre del producto
    'product' => null,
    // ID único para el modal
    'modalId' => 'verCompraModal',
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
            </div>
        </div>

        <div class="text-end">
            <button type="button" class="btn btn-lavanda rounded-3 px-4" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                Ver compra
            </button>
        </div>
    </div>
</div>

<!-- Modal: Scrolling long content -->
<div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detalle de la compra</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <!-- Contenido de ejemplo, reemplazar con datos reales -->
        <p class="mb-1"><strong>Producto:</strong> {{ $product }}</p>
        <p class="mb-1"><strong>Estado:</strong> {{ $estado }}</p>
        <p class="mb-3"><strong>Entrega:</strong> {{ $entrega }}</p>
        <p class="text-muted">Contenido largo de ejemplo para scroll. Agrega aquí el detalle del pedido, dirección de envío, método de pago, número de seguimiento y el desglose de artículos.</p>
        <p class="text-muted">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus nec iaculis mauris. Cras sit amet dolor a arcu tincidunt interdum. Donec viverra, lectus a posuere luctus, odio nibh dictum diam, at tincidunt libero mauris nec quam.</p>
        <p class="text-muted">Mauris in libero quis quam sodales pretium. Integer vulputate, orci non auctor rutrum, quam dolor luctus neque, a placerat magna arcu at odio. Sed efficitur nisi at pulvinar porttitor.</p>
        <p class="text-muted">Suspendisse potenti. Proin non urna ac augue fermentum volutpat. Curabitur luctus gravida justo, vitae pulvinar nulla blandit nec. Etiam non ante ante. Vivamus luctus efficitur lorem, ut placerat justo elementum in.</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
