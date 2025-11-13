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
    <x-barra_busque />

    <!-- Botón de inicio de sesión -->
    <div class="ms-auto">
        <a href="{{ route('login') }}" class="btn btn-lavanda rounded-pill px-4">
            Iniciar sesión
        </a>
    </div>
@endsection

@section('contenido')
    <div class="container my-5">
        <div class="catalogo-header mb-4">
            <h2 class="d-flex align-items-center"><i class="bi bi-box-seam me-2"></i>Catálogo de Productos</h2>
            <p class="text-muted">{{$productos_totales}} Productos disponibles</p>
        </div>

        <!-- Filtros -->
        <div class="row mb-4">
            <div class="col-md-6">
            <form method="GET" action="{{ route('index') }}">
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
                    :imagen="$producto->imagen"
                    :nombre="$producto->nombre"
                    :descripcion="$producto->descripcion"
                    :precio="$producto->precio"
                    :ver="route('index.detalleProducto', $producto->id_producto)"
                    />
                </div>
            @endforeach
            </div>
        </div>
    </div>
@endsection
