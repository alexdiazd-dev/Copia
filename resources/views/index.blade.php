@extends('layouts.app')

@section('titulo', "Inicio")

@push('styles')
<style>
    .edge-to-edge {
        width: 100vw;
        position: relative;
        left: 50%;
        right: 50%;
        margin-left: -50vw;
        margin-right: -50vw;
    }
</style>
@endpush

@section('contenido')
    @php
        $categoriaBodas = $categorias->firstWhere('nombre', 'Bodas');
        $linkBodas = $categoriaBodas ? route('cliente.catalogo', ['categoria' => $categoriaBodas->id_categoria]) : route('cliente.catalogo');
    @endphp
    <div class="edge-to-edge px-0 mb-5">
        <a href="{{ $linkBodas }}" class="d-block">
            <img src="{{ asset('images/mi-gif-bodas.gif') }}" alt="Categoria Bodas" class="w-100" style="display:block;object-fit:cover;max-height:420px;">

        </a>
    </div>

    <div class="container my-4">
        <h3 class="fw-semibold text-center mb-4">Explora por ocasión</h3>
        <div class="row g-4">
            @foreach($categorias->take(3) as $cat)
            <div class="col-md-4">
                <a href="{{ route('cliente.catalogo', ['categoria' => $cat->id_categoria]) }}" class="text-decoration-none">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="ratio ratio-16x9">
                            <img src="https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?auto=format&fit=crop&w=1200&q=80" class="w-100 h-100" style="object-fit:cover;" alt="{{ $cat->nombre }}">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-semibold text-brown mb-1">{{ $cat->nombre }}</h5>
                            <p class="text-muted small mb-0">Ver catálogo filtrado por esta categoría</p>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div class="mt-5">
            <h3 class="fw-semibold text-center mb-4">Nuestros servicios, a tu medida</h3>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="ratio ratio-16x9">
                            <img src="https://images.unsplash.com/photo-1511690002384-421007d59aae?auto=format&fit=crop&w=1200&q=80" class="w-100 h-100" style="object-fit:cover;" alt="Catering">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-semibold text-brown">Catering</h5>
                            <p class="text-muted mb-3">Celebra cada momento con mesas dulces y tortas a medida.</p>
                            <a href="{{ route('cliente.catalogo') }}" class="btn btn-lavanda rounded-pill px-4 text-white">Coordina tu evento</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        <div class="ratio ratio-16x9">
                            <img src="https://images.unsplash.com/photo-1541976844346-f18aeac57e04?auto=format&fit=crop&w=1200&q=80" class="w-100 h-100" style="object-fit:cover;" alt="Corporativos">
                        </div>
                        <div class="card-body">
                            <h5 class="fw-semibold text-brown">Pedidos Corporativos</h5>
                            <p class="text-muted mb-3">Sorprende a tu equipo con detalles personalizados para cada ocasión.</p>
                            <a href="{{ route('cliente.personalizados.nueva') }}" class="btn btn-lavanda rounded-pill px-4 text-white">Coordina tu pedido</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
