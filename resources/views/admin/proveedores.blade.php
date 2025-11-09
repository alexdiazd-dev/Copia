@extends('layouts.app')

@section('titulo', 'Gestión de Proveedores')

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
        <input class="form-control rounded-pill me-2" type="search" placeholder="Buscar proveedor..." aria-label="Buscar">
    </form>

    <!-- Botón cerrar sesión -->
    <x-cerrar_sesion />
@endsection


@section('barra_navegacion')
    <x-nav-admin active="proveedores" />
@endsection


@section('contenido')
<div class="container my-5">
    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-semibold text-brown">Gestión de Proveedores</h3>
            <p class="text-muted">Administra la base de datos de proveedores y su información</p>
        </div>

        <button class="btn rounded-pill px-4 d-flex align-items-center shadow-sm"
                style="background-color:#cbb4f6;color:#4b3c3a;font-weight:500;">
            <i class="bi bi-plus-circle me-2"></i> Agregar Proveedor
        </button>
    </div>

    <!-- Resumen general -->
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="p-4 bg-white rounded-4 shadow-sm h-100 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Total Proveedores</h6>
                    <h2 class="fw-semibold text-brown mb-0">5</h2>
                    <p class="text-muted mb-0">Base de datos completa</p>
                </div>
                <i class="bi bi-building text-lavanda fs-3"></i>
            </div>
        </div>

        <div class="col-md-6">
            <div class="p-4 bg-white rounded-4 shadow-sm h-100 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Proveedores Activos</h6>
                    <h2 class="fw-semibold text-brown mb-0">4</h2>
                    <p class="text-muted mb-0">Actualmente disponibles</p>
                </div>
                <i class="bi bi-clipboard-check text-lavanda fs-3"></i>
            </div>
        </div>
    </div>

    <!-- Barra de búsqueda de proveedores -->
    <div class="rounded-4 shadow-sm bg-white p-4 mb-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center flex-grow-1 me-3">
            <i class="bi bi-search text-muted me-2"></i>
            <input type="text" class="form-control border-0 shadow-none" 
                   placeholder="Buscar por nombre, RUC, email..." 
                   style="background: transparent;">
        </div>

        <select class="form-select rounded-pill w-auto">
            <option selected>Todos</option>
            <option>Activos</option>
            <option>Inactivos</option>
        </select>
    </div>

    <!-- Contenedor de tabla (espacio reservado) -->
    <div class="rounded-4 shadow-sm p-4 bg-white">
        <h5 class="fw-semibold text-brown mb-3">Lista de Proveedores</h5>
        <p class="text-muted mb-4">Información detallada de todos los proveedores registrados</p>

        <!-- 🚧 Espacio reservado para la tabla -->
        <div class="text-center py-5 text-muted" style="border: 2px dashed #e5d9f2; border-radius: 15px;">
            <i class="bi bi-table fs-1 mb-3 d-block"></i>
            <p>Próximamente aquí se mostrará la tabla de proveedores.</p>
            <small>Podrás integrar una tabla dinámica (por ejemplo, Livewire o DataTables).</small>
        </div>
    </div>
</div>
@endsection

