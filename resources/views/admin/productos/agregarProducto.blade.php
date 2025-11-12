@extends('layouts.app')

@section('titulo', 'Agregar Producto')

@section('contenido')
<h3 class="mb-4 text-center text-brown">Agregar nuevo producto</h3>

<form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data" class="w-50 mx-auto bg-white p-4 rounded-4 shadow-sm">
    @csrf

    {{-- CATEGORÍA --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Categoría</label>
        <select name="id_categoria" class="form-select" required>
            <option value="" disabled selected>Seleccione una categoría</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id_categoria }}">{{ $categoria->nombre }}</option>
            @endforeach
        </select>
    </div>

    {{-- NOMBRE --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Nombre del producto</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    {{-- DESCRIPCIÓN --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3"></textarea>
    </div>

    {{-- PRECIO --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Precio (S/)</label>
        <input type="number" name="precio" step="0.01" class="form-control" required>
    </div>

    {{-- IMAGEN --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Imagen</label>
        <input type="file" name="imagen" class="form-control" accept="image/*">
    </div>

    {{-- STOCK --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Stock inicial</label>
        <input type="number" name="stock" min="0" class="form-control" value="0" required>
    </div>

    {{-- ESTADO --}}
    <div class="mb-3">
        <label class="form-label fw-semibold">Estado</label>
        <select name="estado" class="form-select" required>
            <option value="Disponible" selected>Disponible</option>
            <option value="Agotado">Agotado</option>
        </select>
    </div>

    {{-- BOTONES --}}
    <div class="text-center mt-4">
        <x-button texto="Guardar" color="guardar" size="md" icono="check2-circle" type="submit" />
        <x-button texto="Cancelar" color="cancelar" size="md" icono="x-circle" ruta="{{ route('admin.productos') }}" />
    </div>
</form>
@endsection

