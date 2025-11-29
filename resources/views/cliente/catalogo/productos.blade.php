@extends('layouts.cliente')

@section('titulo', 'Catálogo de Productos')

@section('franja')
    <x-franja titulo="Explora Nuestros Sabores" subtitulo="Explora todos nuestros productos" />
@endsection

@section('barra_navegacion')
    <x-nav-cliente active="catalogo" />
@endsection

@section('contenido')
<div class="container my-4">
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
                        :categoria="$producto->categoria->nombre"
                        :ver="route('cliente.catalogo.detalle', $producto->id_producto)"
                    />

                </div>
            @endforeach
            </div>
        </div>
    </div>
@endsection