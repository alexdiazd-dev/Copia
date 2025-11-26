@extends('layouts.cliente')

@section('franja')
    <x-franja 
        titulo="Completa Tu Pedido"
        subtitulo="Ingresa la información de entrega"
    />
@endsection

@section('contenido')

<div class="container py-4">

    <div class="row g-4">

        {{-- ===============================================
             COLUMNA IZQUIERDA – FORMULARIO
        =============================================== --}}
        <div class="col-lg-7">

            <h4 class="pasarela-section-title mb-1">Datos de Envío</h4>
            <p class="pasarela-section-sub mb-4">Ingresa la información necesaria para procesar tu entrega</p>

            <form id="form-envio" action="{{ route('cliente.pasarela.envio.guardar') }}" method="POST" class="pasarela-form mb-0">
                @csrf

                <div class="mb-3">
                    <input type="text"
                        name="nombre"
                        placeholder="Nombres"
                        value="{{ session('nombre') }}"
                        required
                        pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,50}"
                        title="Solo letras y espacios, mínimo 2 caracteres.">
                </div>

                <div class="mb-3">
                    <input type="text"
                        name="apellido"
                        placeholder="Apellidos"
                        value="{{ session('apellido') }}"
                        required
                        pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,50}"
                        title="Solo letras y espacios, mínimo 2 caracteres.">
                </div>

                <div class="mb-3">
                    <input type="email"
                        name="correo"
                        placeholder="Correo electrónico"
                        value="{{ session('correo') }}"
                        required
                        autocomplete="email"
                        title="Ingresa un correo válido.">
                </div>

                <div class="mb-3">
                    <input type="text"
                        name="telefono"
                        placeholder="Teléfono"
                        value="{{ session('telefono') }}"
                        required
                        pattern="[0-9]{9}"
                        maxlength="9"
                        inputmode="numeric"
                        title="Debe contener exactamente 9 números.">
                </div>

                <div class="mb-3">
                    <input type="text"
                        name="direccion"
                        placeholder="Dirección"
                        required
                        minlength="5"
                        maxlength="100"
                        title="Ingresa una dirección válida.">
                </div>

                <div class="mb-3">
                    <input type="text"
                        name="ciudad"
                        placeholder="Ciudad"
                        required
                        pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,50}"
                        title="Solo letras y espacios.">
                </div>

                <div class="mb-3">
                    <input type="text"
                        name="departamento"
                        placeholder="Departamento"
                        required
                        pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ ]{2,50}"
                        title="Solo letras y espacios.">
                </div>

                <div class="mb-4">
                    <textarea name="notas"
                        placeholder="Notas de entrega (opcional)"
                        rows="2"
                        maxlength="200"
                        title="Máximo 200 caracteres."></textarea>
                </div>


            </form>

        </div>



        {{-- ===============================================
             COLUMNA DERECHA – RESUMEN DEL PEDIDO
        =============================================== --}}
        <div class="col-lg-5">
            <x-resumen-pedido :carrito="$carrito" :total="$total" />
        </div>

    </div>



</div>

@endsection
