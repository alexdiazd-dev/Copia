@extends('layouts.pasarela')

@section('contenido')

<form action="{{ route('cliente.pasarela.pago.guardar') }}" method="POST">
    @csrf

<div class="card-pasarela">

    <h4 class="fw-bold text-brown mb-3">Método de Pago</h4>
    <p class="text-muted mb-4">Selecciona la forma de pago que prefieras</p>

    {{-- ======================================= --}}
    {{-- OPCIONES DE PAGO                       --}}
    {{-- ======================================= --}}
    <div class="d-flex flex-column gap-3">

        {{-- YAPE/PLIN --}}
        <label class="p-3 rounded-4 border d-flex align-items-center gap-3 shadow-sm"
               style="background:#fffaf8;">
            <input type="radio" name="metodo" value="Yape" class="form-check-input">
            <i class="bi bi-phone fs-4 text-brown"></i>
            <span class="fw-semibold text-brown">Yape / Plin</span>
        </label>

        {{-- TARJETA --}}
        <label class="p-3 rounded-4 border d-flex align-items-center gap-3 shadow-sm"
               style="background:#fffaf8;">
            <input type="radio" name="metodo" value="Tarjeta" class="form-check-input">
            <i class="bi bi-credit-card fs-4 text-brown"></i>
            <span class="fw-semibold text-brown">Tarjeta (Visa/Mastercard)</span>
        </label>

        {{-- EFECTIVO --}}
        <label class="p-3 rounded-4 border d-flex align-items-center gap-3 shadow-sm"
               style="background:#fffaf8;">
            <input type="radio" name="metodo" value="Contra Entrega" class="form-check-input">
            <i class="bi bi-cash-stack fs-4 text-brown"></i>
            <span class="fw-semibold text-brown">Efectivo (Contraentrega)</span>
        </label>

    </div>

    {{-- ================================ --}}
    {{-- SECCIÓN QR (YAPE/PLIN)          --}}
    {{-- ================================ --}}
    <div id="boxYape" class="d-none mt-4 p-4 rounded-4 border shadow-sm" style="background:#FFF9F9;">
        <h5 class="fw-bold text-brown mb-3">Pago con Yape / Plin</h5>

        <p class="text-muted">Escanea este código QR</p>

        <div class="text-center mb-3">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=YAPE-PLIN"
                 width="200">
        </div>

        <p class="fw-bold text-brown fs-5 text-center">
            Monto a pagar: 
            <span class="text-primary">S/ {{ $total }}</span>
        </p>
    </div>


    {{-- ================================ --}}
    {{-- SECCIÓN TARJETA                 --}}
    {{-- ================================ --}}
    <div id="boxTarjeta" class="d-none mt-4 p-4 rounded-4 border shadow-sm" style="background:#FFF9F9;">

        <h5 class="fw-bold text-brown mb-3">Pago con Tarjeta</h5>

        <div class="mb-3">
            <label class="form-label">Número de Tarjeta</label>
            <input type="text" 
                   class="form-control"
                   name="tarjeta_numero"
                   minlength="16" maxlength="16"
                   pattern="[0-9]{16}"
                   placeholder="1234567890123456">
        </div>

        <div class="mb-3">
            <label class="form-label">Nombre en la Tarjeta</label>
            <input type="text" 
                   class="form-control"
                   name="tarjeta_nombre"
                   pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]+"
                   placeholder="Juan Pérez">
        </div>

        <div class="row">
            <div class="col-6 mb-3">
                <label class="form-label">Fecha Exp.</label>
                <input type="text" 
                       class="form-control"
                       name="tarjeta_fecha"
                       pattern="[0-9]{2}\/[0-9]{2}"
                       placeholder="MM/AA">
            </div>

            <div class="col-6 mb-3">
                <label class="form-label">CVV</label>
                <input type="text" 
                       class="form-control"
                       name="tarjeta_cvv"
                       pattern="[0-9]{3}"
                       maxlength="3"
                       placeholder="123">
            </div>
        </div>

        <div class="p-3 rounded-3 text-center fw-bold" style="background:#FBECDC;">
            Monto a pagar: <span class="text-primary">S/ {{ $total }}</span>
        </div>

    </div>


    {{-- ================================ --}}
    {{-- SECCIÓN EFECTIVO                --}}
    {{-- ================================ --}}
    <div id="boxEfectivo" class="d-none mt-4 p-4 rounded-4 border shadow-sm" style="background:#FFF9F9;">

        <h5 class="fw-bold text-brown mb-3">Pago en Efectivo</h5>

        <div class="mb-3">
            <label class="form-label">Seleccione billetes</label>
            <select class="form-select" name="efectivo_billete">
                <option value="">Seleccione…</option>
                <option>Billetes de S/ 10</option>
                <option>Billetes de S/ 20</option>
                <option>Billetes de S/ 50</option>
                <option>Billetes de S/ 100</option>
                <option>Billetes de S/ 200</option>
                <option>Monto exacto</option>
            </select>
        </div>

        <div class="p-3 rounded-3 text-center fw-bold" style="background:#FBECDC;">
            Monto a pagar: <span class="text-primary">S/ {{ $total }}</span>
        </div>
    </div>


    {{-- BOTÓN FINAL --}}
    <div class="mt-4 text-end">
        <button type="submit" class="btn btn-lg text-white rounded-pill px-4"
                style="background-color:#A89CF3;">
            Confirmar pago
        </button>
    </div>

</div>

</form>


{{-- ================================ --}}
{{-- JS PARA MOSTRAR SECCIÓN CORRECTA --}}
{{-- ================================ --}}
<script>
document.querySelectorAll('input[name="metodo"]').forEach(radio => {
    radio.addEventListener('change', e => {

        document.getElementById('boxYape').classList.add('d-none');
        document.getElementById('boxTarjeta').classList.add('d-none');
        document.getElementById('boxEfectivo').classList.add('d-none');

        if (e.target.value === 'Yape') {
            document.getElementById('boxYape').classList.remove('d-none');
        }
        if (e.target.value === 'Tarjeta') {
            document.getElementById('boxTarjeta').classList.remove('d-none');
        }
        if (e.target.value === 'Contra Entrega') {
            document.getElementById('boxEfectivo').classList.remove('d-none');
        }
    });
});
</script>

@endsection
