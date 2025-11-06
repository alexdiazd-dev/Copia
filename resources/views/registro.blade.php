@extends('layouts.app')

@section('titulo', "Registrase | D'Nokali")

@section('contenido')
<div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-10 d-flex w-50">
        <!-- Tarjeta Registro -->
        <div class="card p-4 flex-fill">
            <h3 class="mb-4 text-center">Crear cuenta</h3>

            <div class="row justify-content-between">
            <div class="row col-6 mb-3">
                <label for="nombre" class="form-label fw-semibold">Nombre <span class="text-danger">*</span></label>
                <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Ej. Juan Pérez" required>
            </div> 
            <div class="row col-6 mb-3">
                <label for="apellido" class="form-label fw-semibold">Apellido <span class="text-danger">*</span></label>
                <input type="text" name="apellido" id="apellido" class="form-control" placeholder="Ej. Juan Pérez" required>
            </div>
            </div>
            <div class="mb-3">
                <label for="correo" class="form-label fw-semibold">Correo electrónico <span class="text-danger">*</span></label>
                <input type="email" name="correo" id="correo" class="form-control" placeholder="Ej.hola@gmail.com" required>
            </div>
            <div class="mb-3">
                <label for="telefono" class="form-label fw-semibold">Número de teléfono <span class="text-danger">*</span></label>
                <input type="tel" name="telefono" id="telefono" class="form-control" placeholder="Ej. 999-999-9999" required>

            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Contraseña <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input name="password" id="password" type="password" class="form-control" placeholder="Aa12345" required>
                    <button id="togglePassword" class="btn btn-outline-secondary" type="button" aria-label="Mostrar contraseña" title="Mostrar contraseña">
                    <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
            <div class="mb-3">
                <label for="password_2" class="form-label fw-semibold">Confirmar contraseña <span class="text-danger">*</span></label>
                <input type="password" name="password_2" id="password_2" class="form-control" placeholder="Aa12345" required>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault">
                <label class="form-check-label" for="flexCheckDefault">Acepto los términos y condiciones</label>
            </div>
            <button class="btn btn-lavanda rounded-pill w-100 mt-3 py-2">Crear cuenta</button>
        </div>
      </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    const icon = toggle.querySelector('i');

    toggle.addEventListener('click', () => {
        const isHidden = password.type === 'password';
        password.type = isHidden ? 'text' : 'password';

        // Alterna el icono del ojo
        icon.classList.toggle('bi-eye', !isHidden);
        icon.classList.toggle('bi-eye-slash', isHidden);

        // Cambia el tooltip (opcional)
        toggle.title = isHidden ? 'Ocultar contraseña' : 'Mostrar contraseña';
    });
</script>