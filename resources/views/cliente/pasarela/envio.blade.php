@extends('layouts.pasarela')

@section('contenido')

<div class="card-pasarela">

    <h4 class="fw-bold text-brown mb-3">Datos de Envío</h4>
    <p class="text-muted mb-4">Ingresa la información necesaria para procesar tu entrega</p>

    <form action="{{ route('cliente.pasarela.pago') }}" method="GET">

        {{-- Nombre --}}
        <div class="mb-3">
            <label class="form-label fw-semibold text-brown">Nombre completo</label>
            <input type="text" class="form-control rounded-4 border-0" required placeholder="Ej. Ana López">
        </div>

        {{-- Teléfono --}}
        <div class="mb-3">
            <label class="form-label fw-semibold text-brown">Teléfono</label>
            <input type="text" class="form-control rounded-4 border-0" required placeholder="Ej. 987 654 321">
        </div>

        {{-- Dirección --}}
        <div class="mb-3">
            <label class="form-label fw-semibold text-brown">Dirección</label>
            <input type="text" class="form-control rounded-4 border-0" required placeholder="Ej. Av. Siempre Viva 742">
        </div>

        {{-- Botón continuar --}}
        <div class="mt-4 text-end">
            <button class="btn btn-lg text-white rounded-pill px-4"
                style="background-color:#A89CF3;">
                Continuar a método de pago
            </button>
        </div>

    </form>

</div>

@endsection
