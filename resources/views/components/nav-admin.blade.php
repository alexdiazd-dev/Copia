@props(['active' => 'productos'])

@php
    $navClass = fn($current, $active) => 
        $current === $active
            ? 'btn btn-lavanda rounded-pill d-flex flex-column align-items-center justify-content-center px-4 py-2'
            : 'btn btn-outline-lavanda rounded-pill d-flex flex-column align-items-center justify-content-center px-4 py-2';
@endphp

<div class="row w-100 mx-auto">
    <div class="btn-group rounded-pill mt-4 shadow-sm p-1 d-flex justify-content-center gap-2" style="background: white;" role="group">

        <a href="{{ route('admin.productos') }}" class="{{ $navClass('productos', $active) }}">
            <i class="bi bi-box-seam mb-1"></i>
            <span>Productos</span>
        </a>

        <a href="{{ route('admin.personalizados') }}" class="{{ $navClass('personalizados', $active) }}">
            <i class="bi bi-heart mb-1"></i>
            <span>Personalizados</span>
        </a>

        <a href="{{ route('admin.pedidos') }}" class="{{ $navClass('pedidos', $active) }}">
            <i class="bi bi-cart3 mb-1"></i>
            <span>Pedidos</span>
        </a>

        <a href="{{ route('admin.proveedores') }}" class="{{ $navClass('proveedores', $active) }}">
            <i class="bi bi-person-gear mb-1"></i>
            <span>Proveedores</span>
        </a>

        <a href="{{ route('admin.categorias') }}" class="{{ $navClass('categorias', $active) }}">
            <i class="bi bi-plus-circle mb-1"></i>
            <span>Categorías</span>
        </a>
    </div>
</div>

