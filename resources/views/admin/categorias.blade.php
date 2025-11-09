@extends('layouts.app')

@section('titulo', 'Gestión de Categorías')

@section('nav_bar')
    <a class="navbar-brand d-flex align-items-center" href="{{ route('index') }}">
        <div class="rounded-circle d-flex justify-content-center align-items-center me-2" 
             style="width:35px;height:35px;background-color:#e8defa;color:#4b3c3a;font-weight:600;">
            D'N
        </div>
        <div class="lh-1">
            D’Nokali <br>
            <small class="text-muted" style="font-size: 0.8rem;">Panel Empleado</small>
        </div>
    </a>

    <!-- Barra de búsqueda -->
    <form class="d-flex ms-auto me-3" role="search">
        <input class="form-control rounded-pill me-2" type="search" placeholder="Buscar categoría..." aria-label="Buscar">
    </form>

    <!-- Botón cerrar sesión -->
    <x-cerrar_sesion />
@endsection


@section('barra_navegacion')
    <x-nav-admin active="categorias" />
@endsection


@section('contenido')
<div class="container my-5">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-semibold" style="color:#4b3c3a;">Gestión de Categorías</h3>
            <p class="text-muted mb-0">Administra las categorías de productos del catálogo</p>
        </div>

        <button class="btn rounded-pill px-4 d-flex align-items-center shadow-sm"
                style="background-color:#cbb4f6;color:#4b3c3a;font-weight:500;">
            <i class="bi bi-plus-circle me-2"></i> Agregar Categoría
        </button>
    </div>

    <!-- Tarjetas resumen -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background-color:white;border-radius:1rem;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Total Categorías</h6>
                        <h2 class="fw-semibold mb-0" style="color:#4b3c3a;">8</h2>
                        <p class="text-muted mb-0">Categorías registradas</p>
                    </div>
                    <div class="fs-3" style="color:#cbb4f6;">
                        <i class="bi bi-folder"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background-color:white;border-radius:1rem;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Categorías Activas</h6>
                        <h2 class="fw-semibold mb-0" style="color:#4b3c3a;">8</h2>
                        <p class="text-muted mb-0">Disponibles en catálogo</p>
                    </div>
                    <div class="fs-3" style="color:#a58de3;">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="background-color:white;border-radius:1rem;">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Productos Asociados</h6>
                        <h2 class="fw-semibold mb-0" style="color:#4b3c3a;">20</h2>
                        <p class="text-muted mb-0">Total de productos</p>
                    </div>
                    <div class="fs-3" style="color:#b49ce8;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Barra de búsqueda -->
    <div class="card border-0 shadow-sm mb-4" style="background-color:white;border-radius:1rem;">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="input-group w-100 w-md-75 mb-3 mb-md-0">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" class="form-control border-start-0" placeholder="Buscar categorías...">
            </div>
        </div>
    </div>

    <!-- Contenedor para tabla -->
    <div class="card border-0 shadow-sm" style="background-color:white;border-radius:1rem;">
        <div class="card-body">
            <h5 class="fw-semibold mb-3" style="color:#4b3c3a;">Lista de Categorías</h5>
            <p class="text-muted mb-4">Información detallada de todas las categorías registradas</p>

            <!-- 🚧 Placeholder para tabla -->
            <div class="text-center p-5 border border-2 rounded-4" 
                 style="border-style:dashed;border-color:#e2d5f9;background-color:#f9f6ff;">
                <i class="bi bi-table fs-1 mb-3 d-block" style="color:#cbb4f6;"></i>
                <p class="text-muted mb-1">Aquí se mostrará la tabla de categorías.</p>
                <small class="text-secondary">Podrás integrar una tabla dinámica con DataTables o Livewire.</small>
            </div>
        </div>
    </div>

</div>
@endsection
