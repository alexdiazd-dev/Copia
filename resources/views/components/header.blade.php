<header class="main-header">
    <div class="container-fluid px-4 py-3">

        <!-- FILA SUPERIOR: LOGO + BUSCADOR + CUENTA + CARRITO -->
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

            <!-- Área de usuario + carrito -->
            <div class="d-flex align-items-center gap-3 text-secondary small">

                @php($currentUrl = request()->fullUrl())

                {{-- Si está logeado, mostrar nombre --}}
                @if(auth()->check())
                    <span class="d-flex align-items-center gap-1 text-secondary">
                        <i class="bi bi-person-fill"></i>
                        {{ explode(' ', auth()->user()->nombres)[0] }}
                        {{ explode(' ', auth()->user()->apellidos)[0] }}
                    </span>

                {{-- Si NO está logeado, mostrar "Cuenta" --}}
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

                    <!-- Contador del carrito -->
                    <span id="carritoContadorHeader"
                          class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                          style="font-size:0.65rem; display:none;">
                          0
                    </span>
                </button>

            </div>
        </div>

        <!-- FILA INFERIOR: Navegación -->
        <div class="d-flex justify-content-center gap-4 mt-3 nav-secondary">
            <a href="{{ route('index') }}">Inicio</a>
            <a href="{{ route('cliente.nosotros') }}">Nosotros</a>
            <a href="{{ route('cliente.catalogo') }}">Catálogo</a>
        </div>

    </div>
</header>
