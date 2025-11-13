@props([
    'label' => null,
    'id' => null,
    'options' => [],
    'selected' => null,
])

<div class="mb-3">
    @if ($label)
        <label for="{{ $id }}" class="form-label fw-medium">{{ $label }}</label>
    @endif

    <select id="{{ $id }}" {{ $attributes->merge(['class' => 'form-select rounded-pill menu-select']) }}>
        @foreach ($options as $value => $text)
            <option value="{{ $value }}" {{ $value == $selected ? 'selected' : '' }}>
                {{ $text }}
            </option>
        @endforeach
    </select>
</div>

@once
    @push('styles')
        <style>
            /* Estilos específicos para el componente menu-select (no sobreescriben .form-select global) */
            .menu-select {
                display: block;
                width: 100%;
                padding: .375rem 2.25rem .375rem .75rem;
                font-size: 1rem;
                border-radius: 50px; /* mantener aspecto 'rounded-pill' */
                background-color: #fff;
            }

            .menu-select:focus {
                border-color: #fffefe;
                box-shadow: 0 0 0 0.2rem rgba(203, 180, 246, 0.25);
                outline: none;
            }

            .menu-select option {
                background-color: #fffefe;
                color: #000000;
            }

            /* Nota: estilizar <option> es limitado en algunos navegadores (Firefox). */
            .menu-select option:hover {
                background-color: #e7ddb4 !important; /* color lavanda claro */
                color: #4b3c3a !important;
            }

        </style>
    @endpush
@endonce
