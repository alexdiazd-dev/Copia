@props([
    'texto' => 'Botón',
    'icono' => null,
    'color' => 'primary',
    'size' => 'md',
    'width' => null,
    'extraClasses' => '',
])

<button 
    type="button"
    {{ $attributes->merge(['class' => "btn btn-$size btn-$color rounded-pill fw-semibold $extraClasses"]) }}
    style="{{ $width ? "width: {$width};" : '' }}"
>
    @if($icono)
        <i class="bi bi-{{ $icono }} me-1"></i>
    @endif
    {{ $texto }}
</button>


@once
    @push('styles')
        <style>
            /* Botón Ver Detalle */
            .btn-detalle {
                background-color: #B0E0E6; /* color pastel */
                color: #000;
            }
            .btn-detalle:hover {
                background-color: #9cccd2;
            }

            /* Botón Editar */
            .btn-editar {
                background-color: #D6E6F2;
                color: #000;
            }
            .btn-editar:hover {
                background-color: #bdd2e6;
            }

            /* Botón Eliminar */
            .btn-eliminar {
                background-color: #E87D99;
                color: #fff;
            }
            .btn-eliminar:hover {
                background-color: #d96a88;
            }
        </style>
    @endpush
@endonce

