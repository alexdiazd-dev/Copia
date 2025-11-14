@extends('layouts.pasarela')

@section('contenido')

<div class="card-pasarela">

    <h4 class="fw-bold text-brown mb-3">Método de Pago</h4>
    <p class="text-muted mb-4">Selecciona la forma de pago que prefieras</p>

    {{-- Selección de métodos --}}
    <div class="d-flex flex-column gap-3">

        {{-- Yape --}}
        <label class="p-3 rounded-4 border d-flex align-items-center gap-3 shadow-sm"
               style="background:#fffaf8;">
            <input type="radio" name="pago" value="yape" class="form-check-input">
            <img src="https://upload.wikimedia.org/wikipedia/commons/2/20/Yape.png"
                 width="50">
            <span class="fw-semibold text-brown">Yape</span>
        </label>

        {{-- Plin --}}
        <label class="p-3 rounded-4 border d-flex align-items-center gap-3 shadow-sm"
               style="background:#fffaf8;">
            <input type="radio" name="pago" value="plin" class="form-check-input">
            <img src="https://upload.wikimedia.org/wikipedia/commons/4/42/Plin_logo.png"
                 width="50">
            <span class="fw-semibold text-brown">Plin</span>
        </label>

        {{-- Tarjeta --}}
        <label class="p-3 rounded-4 border d-flex align-items-center gap-3 shadow-sm"
               style="background:#fffaf8;">
            <input type="radio" name="pago" value="tarjeta" class="form-check-input">
            <i class="bi bi-credit-card fs-3 text-brown"></i>
            <span class="fw-semibold text-brown">Tarjeta (Visa/Mastercard)</span>
        </label>

    </div>

    {{-- Botón --}}
    <div class="mt-4 text-end">
        <a href="{{ route('cliente.pasarela.confirmacion') }}"
           class="btn btn-lg text-white rounded-pill px-4"
           style="background-color:#A89CF3;">
            Confirmar pago
        </a>
    </div>

</div>

@endsection
