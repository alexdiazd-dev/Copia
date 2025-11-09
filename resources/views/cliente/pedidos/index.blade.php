@extends('layouts.app')

@section('titulo', 'Mis Pedidos')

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
        <input class="form-control rounded-pill me-2" type="search" placeholder="Buscar pedidos..." aria-label="Buscar">
    </form>

    <x-cerrar_sesion />
@endsection

@section('barra_navegacion')
    <x-nav-cliente active="pedidos" />
@endsection

@section('contenido')
<div class="container my-5">
    <div class="mb-4">
        <h3 class="fw-semibold text-brown">Mis Pedidos</h3>
        <p class="text-muted mb-0">Revisa el estado de tus pedidos</p>
    </div>
<!-- Cards de los pedidos -->
    <div class="row gy-3">
        @forelse ($pedidos ?? [] as $pedido)
            <div class="col-12">
                <x-cards_pedidos 
                    :image="$pedido->image_url"
                    :entrega="$pedido->fecha_entrega"
                    :estado="$pedido->estado"
                    :product="$pedido->producto_nombre"
                    :total="$pedido->total"
                    :modalId="'pedido-' . $pedido->id"
                    :estadoClass="$pedido->estado_class">
                    {{-- Slot para datos adicionales desde BD (ej. cantidad, dirección, seguimiento) --}}
                </x-cards_pedidos>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center text-muted py-5">
                    Aún no tienes pedidos.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
