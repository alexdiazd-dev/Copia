@extends('layouts.app')

@section('titulo', 'Productos Personalizados')

@section('nav_bar')
    <a class="navbar-brand d-flex align-items-center" href="{{ route('index') }}">
        <div class="rounded-circle bg-light border text-center me-2" 
            style="width:35px;height:35px;line-height:35px;">
            D'N
        </div>
        <div class="lh-1">
            D’Nokali <br>
            <small class="text-muted mt-0" style="font-size: 0.8rem;">Panel Empleado</small>
        </div>
    </a>

    <form class="d-flex ms-auto me-3" role="search">
        <input class="form-control rounded-pill me-2" type="search" placeholder="Buscar productos..." aria-label="Buscar">
    </form>

    @if(session()->has('usuario_id'))
    <div class="d-flex align-items-center gap-3">

        <div class="text-end">
            <strong>{{ session('nombre') }}</strong><br>
            <small class="text-muted">{{ session('correo') }}</small>
        </div>
    </div>
    @endif

    <x-cerrar_sesion />
@endsection


@section('barra_navegacion')
    <x-nav-admin active="personalizados" />
@endsection


@section('contenido')
<div class="container my-5">
    <div class="mb-4">
        <h3 class="fw-semibold text-brown">Productos Personalizados</h3>
        <p class="text-muted">Gestiona las solicitudes de productos personalizados</p>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <x-card-personalizado nombre="María González" estado="Pendiente" color="bg-light text-brown border" fecha="14/1/2024">
                <p>Torta de cumpleaños para niña de 8 años, temática de unicornios, con decoración en colores pastel.</p>
                <div class="text-center">
                    <img src="https://cdn.pixabay.com/photo/2016/03/05/22/53/cupcakes-1235732_1280.jpg"
                        alt="Cupcakes personalizados" class="img-fluid rounded-4 my-2" style="max-height: 180px; object-fit: cover;">
                </div>
                <p class="mb-1"><strong>Tamaño:</strong> Mediana (20cm)</p>
                <p class="mb-1"><strong>Sabor:</strong> Vainilla con relleno de fresa</p>
                <p class="mb-1"><strong>Porciones:</strong> 15</p>
                <p class="mb-1"><strong>Precio estimado:</strong> <span class="text-lavanda">S/ 75.00</span></p>
            </x-card-personalizado>
        </div>

        <div class="col-md-4">
            <x-card-personalizado nombre="Carlos Rodríguez" estado="Aprobado" color="bg-lavanda text-white" fecha="9/1/2024">
                <p>Torta de boda minimalista con flores naturales.</p>
                <p class="mb-1"><strong>Tamaño:</strong> Grande (3 pisos)</p>
                <p class="mb-1"><strong>Sabor:</strong> Chocolate y red velvet</p>
                <p class="mb-1"><strong>Porciones:</strong> 80</p>
                <p class="mb-1"><strong>Precio definido:</strong> <span class="text-lavanda">S/ 420.00</span></p>
            </x-card-personalizado>
        </div>

        <div class="col-md-4">
            <x-card-personalizado nombre="Ana López" estado="En Producción" color="bg-light text-brown border" fecha="11/1/2024">
                <p>Cupcakes corporativos con logo de empresa.</p>
                <p class="mb-1"><strong>Tamaño:</strong> Estándar</p>
                <p class="mb-1"><strong>Sabor:</strong> Variados</p>
                <p class="mb-1"><strong>Porciones:</strong> 50</p>
                <p class="mb-1"><strong>Precio definido:</strong> <span class="text-lavanda">S/ 80.00</span></p>
            </x-card-personalizado>
        </div>
    </div>
</div>
@endsection

