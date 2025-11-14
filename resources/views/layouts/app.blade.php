<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', "D'Nokali - Repostería Premium")</title>
    <!-- CSRF para AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Estilos generales -->
    <style>
        body {
            background-color: #FCEFE6;
            color: #4c4444ff;
            font-family: 'Poppins', sans-serif;
        }

        header {
            background-color: #fff;
            border-bottom: 1px solid #eee;
        }
        .text-brown {
        color: #4b3c3a;
        }

        .navbar-brand {
            font-weight: 600;
            color: #6c5ce7 !important;
        }

        .btn-lavanda {
            background-color: #A89CF3;
            color: #4b3c3a;
            font-weight: 500;
            border: none;
            transition: 0.3s;
        }

        .btn-lavanda:hover {
            background-color: #A89CF3;
            box-shadow: 0 4px 12px rgba(168, 156, 243, 0.4);
            color: #4b3c3a;
        }

        footer {
            background-color: #fff;
            color: #5a4b43;
            border-top: 1px solid #eee;
            padding: 2rem 0;
            margin-top: 3rem;
        }
    </style>

    @stack('styles')
</head>
<body>

    <!-- Encabezado -->
    <header>
        <nav class="navbar navbar-expand-lg px-4">
        @hasSection('nav_bar')
            @yield('nav_bar')
        @else
            <a class="navbar-brand d-flex align-items-center" href="{{ route('index') }}">
                <div class="rounded-circle bg-light border text-center me-2" 
                    style="width:35px;height:35px;line-height:35px;">
                    D'N
                </div>
                <div class="lh-1">
                    D’Nokali <br>
                    <small class="text-muted mt-0" style="font-size: 0.8rem;">Repostería Premium</small>
                </div>
            </a>
        @endif
    </nav>
    </header>

    <!-- Contenido dinámico -->
    <main class="container my-4">
        @yield('barra_navegacion')
        @yield('contenido')
    </main>

    <!-- Footer -->
    @if (!View::hasSection('no_footer'))
    <footer class="bg-white border-top mt-5 py-5">
    <div class="container">
        <div class="row align-items-start text-center text-md-start">
      
      <!-- Logo y descripción -->
        <div class="col-md-4 mb-4 mb-md-0">
            <div class="d-flex flex-column align-items-center align-items-md-start">
                <div class="d-flex align-items-center mb-2">
                    <div class="bg-primary bg-opacity-25 rounded-3 d-flex align-items-center justify-content-center me-2" 
                        style="width:45px; height:45px; background-color:#d3c3f7 !important;">
                        <span class="fw-bold text-primary">D'N</span>
                    </div>
                <div>
                    <div class="fw-semibold">D'Nokali</div>
                        <small class="text-muted">Repostería Premium</small>
                    </div>
                </div>
          <p class="small text-muted mb-0 mt-2">
            Creando momentos dulces e inolvidables para tus<br>
            eventos especiales desde el corazón.
          </p>
        </div>
      </div>

      <!-- Contacto -->
      <div class="col-md-4 mb-4 mb-md-0">
        <h6 class="fw-semibold mb-3">Contacto</h6>
        <ul class="list-unstyled small text-muted mb-0">
          <li class="mb-1"><i class="bi bi-telephone-fill text-primary me-2"></i> +51 989 989 989</li>
          <li class="mb-1"><i class="bi bi-envelope-fill text-primary me-2"></i> contacto@dnokali.pe</li>
          <li class="mb-1"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Lima, Perú</li>
          <li><i class="bi bi-clock-fill text-primary me-2"></i> Lun - Sáb: 9am - 7pm</li>
        </ul>
      </div>

      <!-- Redes sociales -->
      <div class="col-md-4">
        <h6 class="fw-semibold mb-3">Síguenos</h6>
        <div class="d-flex justify-content-center justify-content-md-start gap-3 mb-2">
          <a href="#" class="text-decoration-none text-secondary fs-5"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-decoration-none text-secondary fs-5"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-decoration-none text-secondary fs-5"><i class="bi bi-telegram"></i></a>
        </div>
        <p class="small text-muted mb-0">
          Comparte tu experiencia con nosotros usando <strong>#DNokali</strong>
        </p>
      </div>

    </div>

    <!-- Línea divisoria -->
    <hr class="mt-5 mb-3 text-muted opacity-25">

    <!-- Créditos -->
    <div class="text-center small text-muted">
      © 2025 <span class="fw-semibold">D'Nokali</span> — Todos los derechos reservados.<br>
      Diseñado con 💜 para endulzar tus momentos.
    </div>
  </div>
</footer>

    @endif
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <x-carrito_compras />

    @stack('scripts')
</body>
</html>
