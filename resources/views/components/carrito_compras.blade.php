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
                    ruta="{{ route('cliente.pasarela.envio') }}"
                />
            </div>

        </div>
    </div>
</div>


{{-- SCRIPT REAL DEL CARRITO --}}
@push('scripts')
<script>

    /* ============================================================
        ABRIR / CERRAR SIDEBAR
    ============================================================ */

    function abrirCarrito() {
        document.getElementById('carritoSidebar').style.right = '0';
    }

    function cerrarCarrito() {
        document.getElementById('carritoSidebar').style.right = '-420px';
    }

    const btnCarrito = document.getElementById('btnCarrito');
    if (btnCarrito) {
        btnCarrito.addEventListener('click', abrirCarrito);
    }

    const cerrarBtn = document.getElementById('cerrarCarritoBtn');
    if (cerrarBtn) {
        cerrarBtn.addEventListener('click', cerrarCarrito);
    }


    /* ============================================================
        UTILIDADES PARA FETCH + CSRF
    ============================================================ */

    async function postData(url = "", data = {}) {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const res = await fetch(url, {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": token,
                "Content-Type": "application/json",
                "Accept": "application/json"
            },
            body: JSON.stringify(data)
        });

        return await res.json();
    }

    async function obtenerCarritoServidor() {
        const res = await fetch("/cliente/carrito/obtener");
        return await res.json();
    }


    /* ============================================================
        CONTADOR DEL BOTÓN CARRITO
    ============================================================ */

    function actualizarContadorCarrito(carrito) {
        let total = 0;

        Object.values(carrito).forEach(item => {
            total += item.cantidad;
        });

        const contador = document.getElementById("carritoContador");
        if (contador) {
            contador.innerText = total;
        }
    }


    /* ============================================================
        RENDERIZAR CARRITO EN EL SIDEBAR
    ============================================================ */

    function renderSidebarCarrito(carrito, total) {

        const vacio = document.getElementById("carritoVacio");
        const lleno = document.getElementById("carritoConProductos");
        const lista = document.getElementById("listaProductosCarrito");
        const totalSpan = document.getElementById("carritoTotal");

        if (!carrito || Object.keys(carrito).length === 0) {
            vacio.style.display = "block";
            lleno.style.display = "none";
            totalSpan.textContent = "S/ 0.00";
            lista.innerHTML = "";
            return;
        }

        vacio.style.display = "none";
        lleno.style.display = "block";

        lista.innerHTML = "";

        Object.values(carrito).forEach(item => {
            lista.innerHTML += `
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <strong>${item.nombre}</strong><br>
                        <small>S/ ${item.precio}</small>
                    </div>

                    <span class="badge bg-secondary rounded-pill">${item.cantidad}</span>
                </div>
            `;
        });

        totalSpan.textContent = "S/ " + total;
    }


    /* ============================================================
        AGREGAR AL CARRITO (delegación)
    ============================================================ */

    document.addEventListener("click", async (e) => {

        const boton = e.target.closest(".btn-agregar-carrito");
        if (!boton) return;

        const id = boton.dataset.id;

        const data = await postData(`/cliente/carrito/agregar/${id}`);

        actualizarContadorCarrito(data.carrito);
        renderSidebarCarrito(data.carrito, data.total);
    });


    /* ============================================================
        VACIAR CARRITO
    ============================================================ */

    const vaciarBtn = document.getElementById("vaciarCarritoBtn");
    if (vaciarBtn) {
        vaciarBtn.addEventListener("click", async () => {

            const data = await postData("/cliente/carrito/vaciar");

            actualizarContadorCarrito({});
            renderSidebarCarrito({}, 0);
        });
    }


    /* ============================================================
        CARGAR CARRITO AL INICIAR (siempre se ejecuta)
    ============================================================ */

    (async () => {
        const data = await obtenerCarritoServidor();
        actualizarContadorCarrito(data.carrito);
        renderSidebarCarrito(data.carrito, data.total);
    })();

</script>
@endpush



