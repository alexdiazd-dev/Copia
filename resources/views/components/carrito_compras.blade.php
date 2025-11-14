{{-- COMPONENTE: Carrito de Compras (Sidebar) --}}
<div 
    id="carritoSidebar"
    class="carrito-sidebar shadow-lg"
    style="
        position: fixed;
        top: 0;
        right: -420px; 
        width: 420px;
        height: 100vh;
        background-color: #fffaf8;
        transition: right 0.35s ease;
        z-index: 9999;
        padding: 1.5rem;
        font-family: 'Poppins', sans-serif;
    "
>
    {{-- ENCABEZADO --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold text-brown">Carrito de Compras</h5>

        <button 
            id="cerrarCarritoBtn"
            class="btn rounded-circle"
            style="background-color:#f2e6dc; width:35px; height:35px;"
        >
            <i class="bi bi-x-lg" style="color:#4b3c3a;"></i>
        </button>
    </div>

    <hr>

    {{-- CONTENEDOR PRINCIPAL DEL CARRITO --}}
    <div id="carritoContenido" class="mt-3">

        {{-- --- ESTADO VACÍO (solo visible cuando no hay productos) --- --}}
        <div id="carritoVacio" class="text-center text-muted" style="display: block;">
            <img 
                src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png"
                {{-- src="{{ asset('imagenes/denokali.png') }}" --}}
                width="90"
                class="mb-3 opacity-75"
            >
            <h6 class="fw-semibold text-brown">Tu carrito está vacío</h6>
            <p class="text-muted small">Agrega productos desde el catálogo</p>

            <x-button 
                texto="Ver Catálogo"
                color="agregar"
                size="md"
                ruta="{{ route('cliente.catalogo') }}"
                extraClasses="mt-2"
            />
        </div>

        {{-- --- ESTADO CON PRODUCTOS (placeholder por ahora) --- --}}
        <div id="carritoConProductos" style="display: none;">
            
            {{-- LISTA DE PRODUCTOS --}}
            <div id="listaProductosCarrito" class="mb-4">
                {{-- Aquí luego se insertarán los productos reales --}}
                <p class="text-muted">Aquí irán los productos del carrito...</p>
            </div>

            <hr>

            {{-- TOTAL --}}
            <div class="d-flex justify-content-between mb-3">
                <span class="fw-semibold text-brown">Total</span>
                <span id="carritoTotal" class="fw-bold" style="color:#4b3c3a;">S/ 0.00</span>
            </div>

            {{-- BOTONES FINALES --}}
            <div class="d-flex flex-column gap-2 mt-3">

                {{-- Botón Vaciar Carrito --}}
                <x-button 
                    texto="Vaciar Carrito"
                    color="cancelar"
                    size="md"
                    type="button"
                    id="vaciarCarritoBtn"
                />

                {{-- Botón Proceder Pago (aún sin funcionalidad real) --}}
                <x-button 
                    texto="Proceder al Pago"
                    color="agregar"
                    size="md"
                    ruta="#"
                />
            </div>

        </div>
    </div>
</div>


{{-- SCRIPT PARA ABRIR/CERRAR EL SIDEBAR --}}
@push('scripts')
<script>
    function abrirCarrito() {
        document.getElementById('carritoSidebar').style.right = '0';
    }

    function cerrarCarrito() {
        document.getElementById('carritoSidebar').style.right = '-420px';
    }

    // Eventos
    document.getElementById('btnCarrito').addEventListener('click', abrirCarrito);
    document.getElementById('cerrarCarritoBtn').addEventListener('click', cerrarCarrito);
</script>
@endpush
