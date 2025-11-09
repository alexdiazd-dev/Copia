@extends('layouts.app')

@section('titulo', 'Catálogo de Productos')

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

    <x-cerrar_sesion />


@endsection

@section('barra_navegacion')
    <x-nav-cliente active="catalogo" />
@endsection

@section('contenido')
<div class="container my-5">
    <div class="catalogo-header mb-4">
        <h3 class="fw-semibold text-brown d-flex align-items-center">
            Catálogo de Productos
        </h3>
        <p class="text-muted">20 productos disponibles</p>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <label for="categoria" class="form-label">Categoría</label>
            <select id="categoria" class="form-select rounded-pill">
                <option selected>Todas las categorías</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="orden" class="form-label">Ordenar por</label>
            <select id="orden" class="form-select rounded-pill">
                <option selected>Nombre (A-Z)</option>
                <option>Precio (menor a mayor)</option>
                <option>Precio (mayor a menor)</option>
            </select>
        </div>
    </div>

    <div class="text-center text-muted mt-5">
        <p>(Sección de productos próximamente)</p>
    </div>
</div>
@endsection
