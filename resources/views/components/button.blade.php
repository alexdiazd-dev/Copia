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