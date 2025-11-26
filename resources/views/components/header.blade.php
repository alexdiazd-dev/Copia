<header class="main-header">
    <div class="container-fluid px-4 py-3">

        <!-- FILA SUPERIOR -->
        <div class="d-flex align-items-center gap-3 flex-wrap">

            <!-- Logo -->
            <a class="brand-title fw-semibold text-decoration-none" href="{{ route('index') }}">
                Pasteleria D'Nokali
            </a>

            <!-- Buscador -->
            <form class="d-flex flex-grow-1" role="search">
                <input class="form-control search-pill w-100"
                       type="search"
                       placeholder="Buscar productos..."
                       aria-label="Buscar">
            </form>

            <!-- Usuario + Carrito -->
            <div class="d-flex align-items-center gap-3 text-secondary small">

                @php($currentUrl = request()->fullUrl())

                {{-- ================================
                     USUARIO LOGEADO (rol = 2)
                ================================= --}}
                @if(session('usuario_id') && session('rol') == 2)

                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center gap-1 text-secondary text-decoration-none dropdown-toggle"
                           role="button" data-bs-toggle="dropdown">

                            <i class="bi bi-person-fill"></i>
                            <span>{{ session('nombre') }} {{ session('apellido') }}</span>

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right me-2"></i>Salir
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                {{-- ================================
                     USUARIO NO LOGEADO
                ================================= --}}
                @else
                    <a href="{{ route('login') }}?back={{ urlencode($currentUrl) }}"
                       class="d-flex align-items-center gap-1 text-secondary text-decoration-none">
                        <i class="bi bi-person"></i>
                        <span>Cuenta</span>
                    </a>
                @endif

                <!-- Carrito -->
                <button type="button"
                        id="btnCarrito"
                        class="btn btn-light border rounded-circle position-relative d-flex align-items-center justify-content-center"
                        style="width:40px;height:40px;">
                    <i class="bi bi-cart3 fs-6 text-secondary"></i>

                    <span id="carritoContadorHeader"
                          class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style="font-size:0.65rem; display:none;">
                          0
                    </span>
                </button>

            </div>
        </div>

        <!-- NAV -->
        <div class="d-flex justify-content-center gap-4 mt-3 nav-secondary">
            <a href="{{ route('index') }}">Inicio</a>
            <a href="{{ route('cliente.nosotros') }}">Nosotros</a>
            <a href="{{ route('cliente.catalogo') }}">Catálogo</a>
        </div>

    </div>
</header>
