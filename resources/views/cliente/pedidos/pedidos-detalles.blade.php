@extends('layouts.app')

@section('titulo', 'Detalle del Pedido')

@section('contenido')
<div class="container my-5">

    <h3 class="fw-semibold text-brown mb-3">
        Pedido #{{ $pedido->id }}
    </h3>

    <p class="text-muted">Revisa toda la información de tu pedido</p>

    {{-- Panel resumen --}}
    <div class="p-4 bg-white rounded shadow-sm mb-4">
        <h5 class="fw-semibold">Estado</h5>
        <p class="{{ $pedido->estado_class }}">{{ $pedido->estado }}</p>
        <p><strong>Entrega:</strong> {{ $pedido->fecha_entrega }}</p>
        <p><strong>Método de pago:</strong> {{ $pedido->metodo_pago }}</p>
    </div>

    {{-- Productos --}}
    <div class="p-4 bg-white rounded shadow-sm mb-4">
        <h5 class="fw-semibold mb-3">Productos del pedido</h5>

        @foreach ($pedido->detalles as $item)
            <div class="d-flex justify-content-between align-items-center p-2 border-bottom">

                <div>
                    <strong>{{ $item->producto->nombre }}</strong><br>
                    <small class="text-muted">
                        {{ $item->cantidad }} x S/ {{ number_format($item->producto->precio, 2) }}
                    </small>
                </div>

                <div>
                    <strong>S/ {{ number_format($item->subtotal, 2) }}</strong>
                </div>

            </div>
        @endforeach


        <div class="d-flex justify-content-between mt-3 fs-5 fw-bold">
            <span>Total</span>
            <span>S/ {{ $pedido->total }}</span>
        </div>
    </div>

    {{-- Notas --}}
    @if ($pedido->notas)
        <div class="p-4 bg-white rounded shadow-sm mb-4">
            <h5 class="fw-semibold">Notas</h5>
            <p class="text-muted">{{ $pedido->notas }}</p>
        </div>
    @endif

    <a href="{{ route('cliente.pedidos') }}" class="btn btn-secondary mt-3">Volver</a>

</div>
@endsection
