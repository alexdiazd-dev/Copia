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
    
    <div class="d-flex align-items-center me-3 position-relative">
        {{-- Botón del carrito --}}
        <x-button 
            icono="cart3"
            texto=""
            color="agregar"
            size="sm"
            extraClasses="d-flex align-items-center justify-content-center"
            type="button"
            id="btnCarrito"
            style="padding: 0.45rem 0.7rem; border-radius: 50%; width: 40px; height: 40px;"
        />

        {{-- Contador de items --}}
        <span 
            id="carritoContador"
            class="position-absolute translate-middle badge rounded-pill"
            style="
                top: 0;
                right: -6px;
                background-color: #ff6f91;
                color: #fff;
                font-size: 0.65rem;
                padding: 0.15rem 0.4rem;
            "
        >0</span>
    </div>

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
    <x-nav-cliente active="catalogo" />
@endsection

@section('contenido')
<div class="container my-5">
    <div class="catalogo-header mb-4">
        <h3 class="fw-semibold text-brown d-flex align-items-center">
            Catálogo de Productos
        </h3>
        <p class="text-muted">{{$productos_totales}} productos disponibles</p>
    </div>

        <!-- Filtros -->
        <div class="row mb-4">
            <div class="col-md-6">
            <form method="GET" action="{{ route('cliente.catalogo') }}">
                @php
                    $optsCategorias = ['todas' => 'Todas las categorías'];
                    foreach($categorias as $cat) {    
                        $optsCategorias[$cat->id_categoria] = $cat->nombre;
                    }
                @endphp
            
                <x-menu-select 
                    label="Categoría"
                    id="categoria"
                    :options="$optsCategorias"
                    :selected="$categoria"
                    name="categoria"
                    onchange="this.form.submit()"
                />
            </div>

            <div class="col-md-6">
                <x-menu-select 
                    label="Ordenar por"
                    id="orden"
                    name="orden"
                    :options="[
                        'nombre_asc' => 'Nombre (A-Z)',
                        'precio_asc' => 'Precio (menor a mayor)',
                        'precio_desc' => 'Precio (mayor a menor)'
                    ]"
                    :selected="$orden"
                    onchange="this.form.submit()"
                />
            </div>
            </form>
        </div>

        <!-- Cards de productos -->
        <div class="text-center text-muted mt-5">
            <div class="row g-4">
            @foreach($productos as $producto)
                <div class="col-md-4 d-flex justify-content-center">
                    <x-card-producto-cliente
                        :id="$producto->id_producto"
                        :imagen="$producto->imagen"
                        :nombre="$producto->nombre"
                        :descripcion="$producto->descripcion"
                        :precio="$producto->precio"
                        :ver="route('cliente.catalogo.detalle', $producto->id_producto)"
                    />

                </div>
            @endforeach
            </div>
        </div>
    </div>
@endsection