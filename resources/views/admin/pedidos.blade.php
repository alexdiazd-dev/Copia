@extends('layouts.app')

@section('titulo', 'Gestión de Pedidos')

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

    <!-- Barra de búsqueda -->
    <form class="d-flex ms-auto me-3" role="search">
        <input class="form-control rounded-pill me-2" type="search" placeholder="Buscar pedidos..." aria-label="Buscar">
    </form>

    @if(session()->has('usuario_id'))
    <div class="d-flex align-items-center gap-3">

        <div class="text-end">
            <strong>{{ session('nombre') }}</strong><br>
            <small class="text-muted">{{ session('correo') }}</small>
        </div>
    </div>
    @endif

    <!-- Botón cerrar sesión -->
    <x-cerrar_sesion />
@endsection


@section('barra_navegacion')
    <x-nav-admin active="pedidos" />
@endsection


@section('contenido')
<div class="container my-5">

    <!-- Encabezado -->
    <div class="mb-4">
        <h3 class="fw-semibold text-brown">Gestión de Pedidos</h3>
        <p class="text-muted">Administra todos los pedidos de la plataforma</p>
    </div>

    <!-- Filtros -->
    <div class="rounded-4 shadow-sm p-4 mb-4" style="background: #fff;">
        <div class="row g-3 align-items-center">
            <div class="col-md-6">
                <label for="estado" class="fw-semibold text-brown mb-2">Estado:</label>
                <select id="estado" class="form-select rounded-pill">
                    <option selected>Todos los estados</option>
                    <option>Pendiente</option>
                    <option>En producción</option>
                    <option>Entregado</option>
                    <option>Cancelado</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="pago" class="fw-semibold text-brown mb-2">Pago:</label>
                <select id="pago" class="form-select rounded-pill">
                    <option selected>Todos los pagos</option>
                    <option>Pagado</option>
                    <option>Pendiente</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Contenedor de tabla (espacio reservado) -->
    <div class="rounded-4 shadow-sm p-4" style="background: #fff;">
        <h5 class="fw-semibold text-brown mb-3">Lista de Pedidos</h5>
        <p class="text-muted mb-4">Gestiona todos los pedidos de la plataforma</p>

        <!-- 🚧 Espacio reservado para la tabla -->
        <div class="text-center py-5 text-muted" style="border: 2px dashed #e5d9f2; border-radius: 15px;">
            <i class="bi bi-table fs-1 mb-3 d-block"></i>
            <p>Aquí se mostrará la tabla de pedidos.</p>
            <small>Puedes integrar un componente de tabla dinámica más adelante (Livewire, Datatables, o Blade simple).</small>
        </div>
    </div>
</div>
@endsection
