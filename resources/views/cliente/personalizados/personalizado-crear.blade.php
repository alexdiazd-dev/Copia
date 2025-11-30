@extends('layouts.cliente')

@section('titulo', "Nueva Solicitud de Producto Personalizado")

@section('barra_navegacion')
    <x-nav-cliente active="personalizados" />
@endsection

@section('contenido')
<div class="container my-5">

    <div class="p-4 rounded-4 mb-4 shadow-sm" style="background: linear-gradient(120deg, #f7e8ff, #fdeedf);">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="fw-semibold text-brown mb-1">Crear Producto Personalizado</h3>
                <p class="text-muted mb-0">Disena tu producto perfecto con nuestros expertos pasteleros</p>
            </div>

            <a href="{{ route('cliente.personalizados') }}" 
               class="btn btn-outline-secondary rounded-pill px-4 shadow-sm"
               style="border-color:#cbb4f6;color:#4b3c3a;">
                <i class="bi bi-arrow-left me-2"></i> Volver
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body px-4 py-5" style="background: #fffaf8;">

            <h5 class="fw-semibold mb-3 text-brown">Nueva Solicitud de Producto Personalizado</h5>
            <p class="text-muted mb-4">Describe tu producto ideal y nuestros pasteleros te ayudaran a crearlo</p>

            <form method="POST" action="{{ route('cliente.personalizados.guardar') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-4">
                    <div class="col-12 col-lg-7">
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-brown">Descripcion del Producto *</label>
                            <textarea
                                name="descripcion"
                                id="descripcion"
                                class="form-control rounded-4 border-0 shadow-sm @error('descripcion') is-invalid @enderror"
                                rows="3"
                                required
                                placeholder="Describe detalladamente como quieres tu producto personalizado..."
                                style="background-color:#fdf8f4;"
                            >{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-brown">Tamano *</label>
                                <select
                                    name="tamano"
                                    id="tamano"
                                    class="form-select rounded-4 border-0 shadow-sm @error('tamano') is-invalid @enderror"
                                    required
                                    style="background-color:#fdf8f4;"
                                >
                                    <option value="">Selecciona el tamano</option>
                                    <option value="Pequeno (15cm)" {{ old('tamano') == 'Pequeno (15cm)' ? 'selected' : '' }}>Pequeno (15cm)</option>
                                    <option value="Mediano (20cm)" {{ old('tamano') == 'Mediano (20cm)' ? 'selected' : '' }}>Mediano (20cm)</option>
                                    <option value="Grande (3 pisos)" {{ old('tamano') == 'Grande (3 pisos)' ? 'selected' : '' }}>Grande (3 pisos)</option>
                                </select>
                                @error('tamano')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-brown">Sabor *</label>
                                <select
                                    name="sabor"
                                    id="sabor"
                                    class="form-select rounded-4 border-0 shadow-sm @error('sabor') is-invalid @enderror"
                                    required
                                    style="background-color:#fdf8f4;"
                                >
                                    <option value="">Selecciona el sabor</option>
                                    @foreach(['Vainilla','Chocolate','Red Velvet','Fresa','Combinado'] as $sabor)
                                        <option value="{{ $sabor }}" {{ old('sabor') == $sabor ? 'selected' : '' }}>{{ $sabor }}</option>
                                    @endforeach
                                </select>
                                @error('sabor')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-4 mt-1">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-brown">Ocasion</label>
                                <select
                                    name="ocasion"
                                    id="ocasion"
                                    class="form-select rounded-4 border-0 shadow-sm @error('ocasion') is-invalid @enderror"
                                    style="background-color:#fdf8f4;"
                                >
                                    <option value="">Selecciona la ocasion</option>
                                    @foreach(['Cumpleanos','Boda','Aniversario','Corporativo','Otro'] as $oc)
                                        <option value="{{ $oc }}" {{ old('ocasion') == $oc ? 'selected' : '' }}>{{ $oc }}</option>
                                    @endforeach
                                </select>
                                @error('ocasion')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <button type="button" id="btn-generar-vista-previa" class="btn btn-lavanda text-white rounded-pill px-4 w-100">
                                    Generar Vista Previa
                                </button>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="form-label fw-semibold text-brown">Imagen de Referencia</label>
                            <div class="input-group rounded-4 shadow-sm" style="background-color:#fdf8f4;">
                                <span class="input-group-text border-0" style="background-color:#fdf8f4;">
                                    <i class="bi bi-upload"></i>
                                </span>
                                <input
                                    type="file"
                                    name="imagen_referencia"
                                    class="form-control border-0 @error('imagen_referencia') is-invalid @enderror"
                                    accept="image/*"
                                >
                            </div>
                            @error('imagen_referencia')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Opcional: Sube una imagen para inspirar tu diseno.</small>
                        </div>

                        <div class="mt-4">
                            <label class="form-label fw-semibold text-brown">Notas Adicionales</label>
                            <textarea
                                name="notas_adicionales"
                                class="form-control rounded-4 border-0 shadow-sm @error('notas_adicionales') is-invalid @enderror"
                                rows="3"
                                placeholder="Alergias, preferencias especiales, detalles importantes..."
                                style="background-color:#fdf8f4;"
                            >{{ old('notas_adicionales') }}</textarea>
                            @error('notas_adicionales')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end mt-4 gap-3">
                            <button type="submit" class="btn btn-lavanda rounded-pill px-4 py-2 text-white">
                                Enviar Solicitud
                            </button>
                            <a href="{{ route('cliente.personalizados') }}" 
                               class="btn rounded-pill px-4 py-2 shadow-sm"
                               style="background-color:#f8e8db;color:#4b3c3a;font-weight:500;">
                                Cancelar
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-lg-5">
                        <div class="p-4 rounded-4 shadow-sm h-100" style="background: #fdf6ff;">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <p class="text-muted text-uppercase small mb-1">Bloque B - Complemento visual</p>
                                    <h6 class="fw-semibold text-brown mb-0">Vista previa dinamica</h6>
                                </div>
                                <span class="badge rounded-pill text-bg-light border">Solo visual</span>
                            </div>
                            <div class="ratio ratio-1x1 overflow-hidden rounded-4 border mb-3" style="background:#fdf8f4;">
                                <img
                                    id="imagen-previa"
                                    src="{{ asset('imagenes/personalizados.jpg') }}"
                                    alt="Vista previa IA"
                                    class="w-100 h-100"
                                    style="object-fit:cover;"
                                >
                            </div>
                            <div id="loader-ia" class="d-flex align-items-center gap-2 text-muted mt-2" style="display:none;">
                                <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                                <span>Generando vista previa...</span>
                            </div>
                            <div id="mensaje-error-ia" class="text-danger small mt-2"></div>

                            <div class="mt-4 p-3 rounded-4" style="background: linear-gradient(120deg, #fdf1ff, #ffeede);">
                                <p class="text-muted text-uppercase small mb-2">Resumen visual</p>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Sabor</span>
                                    <span id="resumen-sabor" class="fw-semibold text-brown">-</span>
                                </div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Tamano</span>
                                    <span id="resumen-tamano" class="fw-semibold text-brown">-</span>
                                </div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-muted">Ocasion</span>
                                    <span id="resumen-ocasion" class="fw-semibold text-brown">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const button = document.getElementById('btn-generar-vista-previa');
    const loader = document.getElementById('loader-ia');
    const errorBox = document.getElementById('mensaje-error-ia');
    const preview = document.getElementById('imagen-previa');
    const descripcionInput = document.getElementById('descripcion');
    const tamanoInput = document.getElementById('tamano');
    const saborInput = document.getElementById('sabor');
    const ocasionInput = document.getElementById('ocasion');

    const resumenSabor = document.getElementById('resumen-sabor');
    const resumenTamano = document.getElementById('resumen-tamano');
    const resumenOcasion = document.getElementById('resumen-ocasion');

    const syncResumen = () => {
        resumenSabor.textContent = saborInput.value || '-';
        resumenTamano.textContent = tamanoInput.value || '-';
        resumenOcasion.textContent = ocasionInput.value || '-';
    };

    [saborInput, tamanoInput, ocasionInput].forEach(el => {
        if (el) el.addEventListener('change', syncResumen);
    });
    syncResumen();

    if (!button) return;

    button.addEventListener('click', async () => {
        const descripcion = descripcionInput.value.trim();
        const tamano = tamanoInput.value.trim();
        const sabor = saborInput.value.trim();
        const ocasion = ocasionInput.value.trim();

        errorBox.textContent = '';

        if (!descripcion || !tamano || !sabor || !ocasion) {
            errorBox.textContent = 'Completa descripcion, tamano, sabor y ocasion antes de generar la vista previa.';
            return;
        }

        loader.style.display = 'flex';
        button.disabled = true;

        try {
            const response = await fetch('/api/generar-imagen-personalizada', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                },
                body: JSON.stringify({
                    descripcion,
                    tamaño: tamano,
                    sabor,
                    ocasion,
                }),
            });

            if (!response.ok) {
                const errorData = await response.json().catch(() => ({}));
                const detail = errorData.error || errorData.message;
                throw new Error(detail || 'Error al generar la imagen.');
            }

            const data = await response.json();

            if (data.local_path) {
                preview.src = data.local_path;
            } else if (data.image_url) {
                preview.src = data.image_url;
            } else {
                throw new Error('No se recibio la imagen generada.');
            }
        } catch (error) {
            errorBox.textContent = error.message || 'No se pudo generar la imagen.';
        } finally {
            loader.style.display = 'none';
            button.disabled = false;
        }
    });
});
</script>
@endpush
