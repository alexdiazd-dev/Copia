@extends('layouts.app')

@section('titulo', "Productos Personalizados")

@section('nav_bar')
    <a class="navbar-brand d-flex align-items-center" href="{{ route('index') }}">
        <div class="rounded-circle bg-light border text-center me-2" 
             style="width:35px;height:35px;line-height:35px;">
            D'N
        </div>
        <div class="lh-1">
            D’Nokali <br>
            <small class="text-muted mt-0" style="font-size: 0.8rem;">Portal Cliente</small>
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
    <x-nav-cliente active="personalizados" />
@endsection

@section('contenido')
<div class="container my-5">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-semibold text-brown">Crear Producto Personalizado</h3>
            <p class="text-muted mb-0">Diseña tu producto perfecto con nuestros expertos pasteleros</p>
        </div>

        <!-- 🔗 Redirige al formulario -->
        <a href="{{ route('cliente.personalizados.nueva') }}" 
           class="btn rounded-pill px-4 d-flex align-items-center shadow-sm"
           style="background-color:#cbb4f6;color:#4b3c3a;font-weight:500;text-decoration:none;">
            <i class="bi bi-plus-circle me-2"></i> Nueva Solicitud
        </a>
    </div>

    <!-- Cards reservados -->
    <div class="row gy-4">
        {{-- Aquí se mostrarán las solicitudes personalizadas del usuario --}}
    </div>

</div>
@endsection
