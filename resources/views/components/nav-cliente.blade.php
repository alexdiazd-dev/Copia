@props(['active' => 'catalogo'])

@php
    function navClass($current, $active) {
        return $current === $active 
            ? 'btn btn-lavanda rounded-pill' 
            : 'btn btn-outline-lavanda rounded-pill';
    }
@endphp

<div class="row w-100">
    <div class="btn-group rounded-pill mt-4" style="background: white;" role="group">
        <a href="{{ route('cliente.catalogo') }}" class="{{ navClass('catalogo', $active) }}">Catálogo</a>

        <a href="{{ route('cliente.personalizados') }}" class="{{ navClass('personalizados', $active) }} mx-2">
            Personalizado
        </a>

        <a href="{{ route('cliente.pedidos') }}" class="{{ navClass('pedidos', $active) }}">
            Mis pedidos
        </a>
    </div>
</div>
