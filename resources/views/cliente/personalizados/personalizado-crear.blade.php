@extends('layouts.app')

@section('titulo', "Nueva Solicitud de Producto Personalizado")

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

    {{-- Botón del Carrito --}}
    <x-button 
        icono="cart3"
        texto=""
        color="agregar"     {{-- Puedes cambiarlo por otro color si prefieres --}}
        size="sm"
        extraClasses="d-flex align-items-center justify-content-center ms-2"
        type="button"
        id="btnCarrito"
        style="padding: 0.45rem 0.7rem; border-radius: 50%; width: 40px; height: 40px;"
    />

    <x-cerrar_sesion />
@endsection

@section('barra_navegacion')
    <x-nav-cliente active="personalizados" />
@endsection

@section('contenido')
<div class="container my-5">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-semibold text-brown">Crear Producto Personalizado</h3>
            <p class="text-muted mb-0">Diseña tu producto perfecto con nuestros expertos pasteleros</p>
        </div>

        <a href="{{ route('cliente.personalizados') }}" 
           class="btn btn-outline-secondary rounded-pill px-4 shadow-sm"
           style="border-color:#cbb4f6;color:#4b3c3a;">
            <i class="bi bi-arrow-left me-2"></i> Volver
        </a>
    </div>

    <!-- Formulario -->
    <div class="card border-0 shadow-sm" style="border-radius:1rem;">
        <div class="card-body px-4 py-5" style="background-color:#fffaf8;">

            <h5 class="fw-semibold mb-3" style="color:#4b3c3a;">Nueva Solicitud de Producto Personalizado</h5>
            <p class="text-muted mb-4">Describe tu producto ideal y nuestros pasteleros te ayudarán a crearlo</p>

            <form method="POST" action="{{ route('cliente.personalizados.guardar') }}" enctype="multipart/form-data">
                @csrf

                <!-- Descripción -->
                <div class="mb-4">
                    <label class="form-label fw-semibold" style="color:#4b3c3a;">Descripción del Producto *</label>
                    <textarea class="form-control rounded-4 border-0 shadow-sm" rows="3" required
                        placeholder="Describe detalladamente cómo quieres tu producto personalizado..."
                        style="background-color:#fdf8f4;"></textarea>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color:#4b3c3a;">Tamaño *</label>
                        <select class="form-select rounded-4 border-0 shadow-sm" required
                                style="background-color:#fdf8f4;">
                            <option value="">Selecciona el tamaño</option>
                            <option>Pequeño (15cm)</option>
                            <option>Mediano (20cm)</option>
                            <option>Grande (3 pisos)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color:#4b3c3a;">Sabor *</label>
                        <select class="form-select rounded-4 border-0 shadow-sm" required
                                style="background-color:#fdf8f4;">
                            <option value="">Selecciona el sabor</option>
                            <option>Vainilla</option>
                            <option>Chocolate</option>
                            <option>Red Velvet</option>
                            <option>Fresa</option>
                            <option>Combinado</option>
                        </select>
                    </div>
                </div>

                <div class="row g-4 mt-1">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color:#4b3c3a;">Número de Porciones</label>
                        <input type="number" min="1" class="form-control rounded-4 border-0 shadow-sm" 
                               placeholder="Ej. 20" style="background-color:#fdf8f4;">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color:#4b3c3a;">Ocasión</label>
                        <select class="form-select rounded-4 border-0 shadow-sm" style="background-color:#fdf8f4;">
                            <option value="">Selecciona la ocasión</option>
                            <option>Cumpleaños</option>
                            <option>Boda</option>
                            <option>Aniversario</option>
                            <option>Corporativo</option>
                            <option>Otro</option>
                        </select>
                    </div>
                </div>

                <!-- Imagen -->
                <div class="mt-4">
                    <label class="form-label fw-semibold" style="color:#4b3c3a;">Imagen de Referencia</label>
                    <div class="input-group rounded-4 shadow-sm" style="background-color:#fdf8f4;">
                        <span class="input-group-text border-0" style="background-color:#fdf8f4;">
                            <i class="bi bi-upload"></i>
                        </span>
                        <input type="file" class="form-control border-0" accept="image/*">
                    </div>
                    <small class="text-muted">Opcional: Sube una imagen o ingresa una URL para inspirar tu diseño.</small>
                </div>

                <!-- Notas -->
                <div class="mt-4">
                    <label class="form-label fw-semibold" style="color:#4b3c3a;">Notas Adicionales</label>
                    <textarea class="form-control rounded-4 border-0 shadow-sm" rows="3"
                        placeholder="Alergias, preferencias especiales, detalles importantes..."
                        style="background-color:#fdf8f4;"></textarea>
                </div>

                <!-- Botones -->
                <div class="d-flex justify-content-end mt-4 gap-3">
                    <button type="submit" class="btn rounded-pill px-4 py-2"
                            style="background-color:#a58de3;color:white;font-weight:500;">
                        Enviar Solicitud
                    </button>
                    <a href="{{ route('cliente.personalizados') }}" 
                       class="btn rounded-pill px-4 py-2 shadow-sm"
                       style="background-color:#f8e8db;color:#4b3c3a;font-weight:500;">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

