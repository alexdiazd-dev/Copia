@extends('layouts.pasarela')

@section('contenido')

<div class="card-pasarela text-center">

    <img src="https://cdn-icons-png.flaticon.com/512/845/845646.png"
         width="110"
         class="mb-4">

    <h4 class="fw-bold text-brown mb-3">¡Pago realizado con éxito!</h4>

    <p class="text-muted">
        Hemos recibido tu pedido correctamente.  
        En breve nos pondremos en contacto contigo.
    </p>

    <div class="mt-4">
        <a href="{{ route('cliente.catalogo') }}"
           class="btn btn-lg text-white rounded-pill px-4"
           style="background-color:#A89CF3;">
            Volver al Catálogo
        </a>
    </div>

</div>

@endsection
