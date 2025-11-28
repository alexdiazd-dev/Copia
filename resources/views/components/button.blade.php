@props([
    'texto' => 'Botón',
    'icono' => null,
    'color' => 'primary',
    'size' => 'md',
    'width' => null,
    'extraClasses' => '',
    'ruta' => null,     {{-- Si existe, el botón será <a>; si no, será <button> --}}
    'type' => 'button', {{-- Para formularios: "submit" --}}
])

{{-- 
    Si existe $ruta → genera <a>
    Si NO existe $ruta → genera <button>
--}}

@if($ruta)
    {{-- MODO ENLACE --}}
    <a 
        href="{{ $ruta }}"
        {{ $attributes->merge(['class' => "btn btn-$size btn-$color rounded-pill fw-semibold $extraClasses"]) }}
        style="{{ $width ? "width: {$width};" : '' }}"
    >
        @if($icono)
            <i class="bi bi-{{ $icono }} me-1"></i>
        @endif
        {{ $texto }}
    </a>

@else
    {{-- MODO BOTÓN REAL (submit) --}}
    <button
        type="{{ $type }}"
        {{ $attributes->merge(['class' => "btn btn-$size btn-$color rounded-pill fw-semibold $extraClasses"]) }}
        style="{{ $width ? "width: {$width};" : '' }}"
    >
        @if($icono)
            <i class="bi bi-{{ $icono }} me-1"></i>
        @endif
        {{ $texto }}
    </button>
@endif
@once
    @push('styles')
        <style>
            /* Botón Ver Detalle */
            .btn-detalle {
                background-color: #A89CF3;
                color: #fff !important;   /* ← blanco siempre */
            }
            .btn-detalle:hover {
                background-color: #8c7bd8;
                color: #fff !important;   /* ← evita texto negro */
            }

            /* Botón Editar */
            .btn-editar {
                background-color: #f0eaff;
                color: #000 !important;
            }
            .btn-editar:hover {
                background-color: #e2d8ff;
                color: #000 !important;
            }

            /* Botón Eliminar */
            .btn-eliminar {
                background-color: #b7a4f7;
                color: #fff !important;
            }
            .btn-eliminar:hover {
                background-color: #9d8be8;
                color: #fff !important;
            }

            /* Botón Guardar / Actualizar */
            .btn-guardar {
                background-color: #A89CF3;
                color: #fff !important;
            }
            .btn-guardar:hover {
                background-color: #8c7bd8;
                color: #fff !important;
            }

            /* Botón Cancelar */
            .btn-cancelar {
                background-color: #f5f0ff;
                color: #4b3c3a !important;
            }
            .btn-cancelar:hover {
                background-color: #e8ddff;
                color: #4b3c3a !important;
            }

            /* Botón Agregar */
            .btn-agregar {
                background-color: #A89CF3;
                color: #fff !important;
            }
            .btn-agregar:hover {
                background-color: #9f92f0;
                box-shadow: 0 4px 10px rgba(168,156,243,0.4);
                color: #fff !important;
            }
        </style>
    @endpush
@endonce
