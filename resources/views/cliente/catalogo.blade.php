@extends('layouts.app')

@section('titulo')

@section('nav_bar')
    <a class="navbar-brand d-flex align-items-center" href="{{ route('index') }}">
        <div class="rounded-circle bg-light border text-center me-2" 
            style="width:35px;height:35px;line-height:35px;">
                D'N
        </div>
        <div class="lh-1">
            D’Nokali <br>
            <small class="text-muted mt-0" style="font-size: 0.8rem;">Repostería Premium</small>
        </div>
    </a>
    <!-- Barra de búsqueda -->
        <x-barra_busque>
        </x-barra_busque>
@endsection

@section('contenido')
    <div class="btn-group mt-4" role="group" aria-label="Basic example">
        <a href="{{ route('cliente.catalogo') }}" class="btn btn-outline-lavanda rounded-pill">Cátalogo</a>
        <a href="{{ route('cliente.personalizados') }}" class="btn btn-lavanda rounded-pill mx-2">Personalizados</a>
        <a href="{{ route('cliente.pedidos') }}" class="btn btn-outline-lavanda rounded-pill">Mis pedidos</a>
    </div>

    </div>
    <div class="container my-5">
        <div class="catalogo-header mb-4">
            <h2 class="d-flex align-items-center"><i class="bi bi-box-seam me-2"></i>Catálogo de Productos</h2>
            <p class="text-muted"> productos disponibles</p>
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
                    <option> Precio (menor a mayor)</option>
                    <option>Precio (mayor a menor)</option>
                </select>
            </div>
        </div>
        <!-- Aquí se insertarán los cards de productos más adelante -->
        <div class="text-center text-muted mt-5">
            <p>(Sección de productos próximamente)</p>  
        </div>
    </div>