@extends('layouts.app')

@section('titulo', 'Agregar Producto')

@section('contenido')
<h3 class="mb-4 text-center text-brown">Agregar nuevo producto</h3>

<form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data" class="w-50 mx-auto bg-white p-4 rounded-4 shadow-sm">
    @csrf
    <div class="mb-3">
        <label class="form-label">Nombre</label>
        <input type="text" name="nombre" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Precio (S/)</label>
        <input type="number" name="precio" step="0.01" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Imagen</label>
        <input type="file" name="imagen" class="form-control">
    </div>

    <div class="text-center mt-4">
        <x-button texto="Guardar" color="guardar" size="md" icono="check2-circle" type="submit" />
        <x-button texto="Cancelar" color="cancelar" size="md" icono="x-circle" ruta="{{ route('admin.productos') }}" />
    </div>
</form>
@endsection
