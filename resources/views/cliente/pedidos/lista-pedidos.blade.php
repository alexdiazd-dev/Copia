@extends('layouts.cliente')

@section('titulo', 'Mis Pedidos')


@section('barra_navegacion')
    <x-nav-cliente active="pedidos" />
@endsection

@section('franja')
    <x-franja 
        titulo="Tus Pedidos y Entregas"
        subtitulo="Revisa el estado de tus compras"
    />
@endsection

@section('contenido')
<div class="container my-4">
    <div class="p-4 rounded-4 mb-4 shadow-sm" style="background: linear-gradient(135deg, #f8edff, #fef6ec);">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="fw-semibold text-brown mb-1">Mis Pedidos</h3>
                <p class="text-muted mb-0">Revisa el estado de tus pedidos y pagos de un vistazo</p>
            </div>
            <div class="d-flex align-items-center gap-2 text-muted small flex-wrap">
                <span class="badge status-success px-3 py-2">Pagado / Entregado</span>
                <span class="badge status-warning px-3 py-2">Pendiente</span>
                <span class="badge status-danger px-3 py-2">Cancelado</span>
            </div>
        </div>
    </div>

    <!-- Cards de los pedidos -->
    <div class="row gy-3">
        @forelse ($pedidos as $pedido)
            <div class="col-12">

                <x-card_pedido 
                    :image="$pedido->image_url"
                    :entrega="$pedido->fecha_entrega"
                    :estado="$pedido->estado"
                    :estadoClass="$pedido->estado_class"
                    :product="$pedido->producto_nombre"
                    :total="$pedido->total"
                    :ver="route('cliente.pedidos.detalles', $pedido->id_pedido)"
                >
                    Cantidad: {{ $pedido->cantidad ?? 1 }}
                </x-card_pedido>

            </div>
        @empty
            <div class="text-center text-muted py-5">
                Aún no tienes pedidos.
            </div>
        @endforelse
    </div> 
</div>
@endsection
