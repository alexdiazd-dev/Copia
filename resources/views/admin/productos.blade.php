@extends('layouts.app')

@section('titulo', 'Catálogo de Productos')

@section('nav_bar')
    <a class="navbar-brand d-flex align-items-center" href="{{ route('index') }}">
        <div class="rounded-circle bg-light border text-center me-2" 
            style="width:35px;height:35px;line-height:35px;">
            D'N
        </div>
        <div class="lh-1">
            D’Nokali <br>
            <small class="text-muted mt-0" style="font-size: 0.8rem;">Panel Empleado</small>
        </div>
    </a>

    <!-- Barra de búsqueda -->
    <form class="d-flex ms-auto me-3" role="search">
        <input class="form-control rounded-pill me-2" type="search" placeholder="Buscar productos..." aria-label="Buscar">
    </form>

    <!-- Cerrar sesión -->
    <x-cerrar_sesion />
@endsection


@section('barra_navegacion')
    <x-nav-admin active="productos" />
@endsection


@section('contenido')
<div class="container my-5">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-semibold text-brown d-flex align-items-center">
                <i class="bi bi-box-seam me-2"></i> Catálogo de Productos
            </h3>
            <p class="text-muted">20 productos disponibles</p>
        </div>
        <div>
            <button id="addProductBtn" class="btn btn-lavanda rounded-pill shadow-sm d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#productoModal">
                <i class="bi bi-plus-circle me-2"></i> Agregar Producto
            </button>
        </div>
    </div>

    <!-- Filtros -->
    <div class="row mb-4">
        <div class="col-md-6">
            <label for="categoria" class="form-label fw-medium">Categoría</label>
            <select id="categoria" class="form-select rounded-pill">
                <option selected>Todas las categorías</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="orden" class="form-label fw-medium">Ordenar por</label>
            <select id="orden" class="form-select rounded-pill">
                <option selected>Nombre (A-Z)</option>
                <option>Precio (menor a mayor)</option>
                <option>Precio (mayor a menor)</option>
            </select>
        </div>
    </div>

    <!-- Sección de productos (simulada en memoria) -->
    @php
        $productos = [
            [
                'id_producto' => 101,
                'id_categoria' => 1,
                'nombre' => 'Torta de Chocolate',
                'descripcion' => 'Torta de chocolate con relleno de ganache y decoración de frutos rojos. Ideal para cumpleaños.',
                'precio' => '120.00',
                'imagen' => 'https://cdn.pixabay.com/photo/2016/11/29/05/08/cake-1869636_1280.jpg',
                'stock' => 5,
                'estado' => 'Disponible',
            ],
            [
                'id_producto' => 102,
                'id_categoria' => 2,
                'nombre' => 'Cupcakes surtidos',
                'descripcion' => 'Caja de 12 cupcakes surtidos: vainilla, chocolate y red velvet. Decoración personalizada disponible.',
                'precio' => '45.50',
                'imagen' => 'https://cdn.pixabay.com/photo/2016/03/05/22/53/cupcakes-1235732_1280.jpg',
                'stock' => 12,
                'estado' => 'Disponible',
            ],
            [
                'id_producto' => 103,
                'id_categoria' => 3,
                'nombre' => 'Galletas decoradas',
                'descripcion' => 'Galletas artesanales decoradas a mano. Perfectas para detalles y eventos.',
                'precio' => '25.00',
                'imagen' => 'https://cdn.pixabay.com/photo/2017/05/07/08/56/cookies-2291192_1280.jpg',
                'stock' => 20,
                'estado' => 'Agotado',
            ],
            // puedes añadir más items simulados aquí
        ];
    @endphp

    <div class="row g-4" id="productsGrid">
        @foreach($productos as $p)
            <div class="col-md-4">
                <x-card-producto
                    id_producto="{{ $p['id_producto'] }}"
                    id_categoria="{{ $p['id_categoria'] }}"
                    nombre="{{ $p['nombre'] }}"
                    descripcion="{{ $p['descripcion'] }}"
                    precio="{{ $p['precio'] }}"
                    imagen="{{ $p['imagen'] }}"
                    stock="{{ $p['stock'] }}"
                    estado="{{ $p['estado'] }}"
                />
            </div>
        @endforeach
    </div>
    </div>

    {{-- Modal reutilizable (un solo modal para Detalle / Editar / Agregar) --}}
    <x-modal id="productoModal" title="">
        <div id="modalContent"></div>
    </x-modal>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const modalEl = document.getElementById('productoModal');
        const modalTitle = modalEl.querySelector('.modal-title');
        const modalBody = document.getElementById('modalContent');

        function getCardById(id) {
            return document.querySelector('[data-card-id="' + id + '"]');
        }

        // Details
        document.addEventListener('click', function(e){
            const btn = e.target.closest('.btn-detalle');
            if (!btn) return;
            const data = btn.dataset;
            modalTitle.textContent = 'Detalle: ' + data.nombre;
            modalBody.innerHTML = `
                <div class="text-center mb-3">
                    <img src="${data.imagen}" alt="${data.nombre}" class="img-fluid rounded" style="max-height:240px;object-fit:cover;">
                </div>
                <h5 class="mb-2">${data.nombre}</h5>
                <p class="text-muted mb-2">${data.descripcion}</p>
                <div class="fw-semibold text-brown mb-2">$ ${parseFloat(data.precio).toFixed(2)}</div>
                <div class="small text-muted">
                    Stock: ${data.stock ?? '0'} • 
                    Estado: <span class="badge ${data.estado === 'Agotado' ? 'bg-danger' : 'bg-success'}">${data.estado ?? 'Disponible'}</span>
                </div>
            `;
        });

        // Edit
        document.addEventListener('click', function(e){
            const btn = e.target.closest('.btn-editar');
            if (!btn) return;
            const data = btn.dataset;
            modalTitle.textContent = 'Editar: ' + data.nombre;
            modalBody.innerHTML = `
                <form id="editForm">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input name="nombre" class="form-control" value="${data.nombre}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio</label>
                        <input name="precio" type="number" step="0.01" class="form-control" value="${data.precio}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="4">${data.descripcion}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input name="stock" type="number" min="0" class="form-control" value="${data.stock ?? 0}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="Disponible" ${data.estado === 'Disponible' ? 'selected' : ''}>Disponible</option>
                            <option value="Agotado" ${data.estado === 'Agotado' ? 'selected' : ''}>Agotado</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            `;

            // handle submit
            modalBody.querySelector('#editForm').addEventListener('submit', function(ev){
                ev.preventDefault();
                const form = ev.target;
                const nombre = form.nombre.value.trim();
                const precio = parseFloat(form.precio.value).toFixed(2);
                const descripcion = form.descripcion.value.trim();
                const stock = parseInt(form.stock.value) || 0;
                const estado = form.estado.value;

                const card = getCardById(data.id);
                if (card) {
                    // update title
                    const titleEl = card.querySelector('.card-title');
                    if (titleEl) titleEl.textContent = nombre;
                    // update price
                    const priceEl = card.querySelector('.fw-semibold');
                    if (priceEl) priceEl.textContent = '$ ' + precio;
                    // update data- attributes on buttons
                    const detalleBtn = card.querySelector('.btn-detalle');
                    const editarBtn = card.querySelector('.btn-editar');
                    [detalleBtn, editarBtn].forEach(b => {
                        if (!b) return;
                        b.dataset.nombre = nombre;
                        b.dataset.precio = precio;
                        b.dataset.descripcion = descripcion;
                        b.dataset.stock = stock;
                        b.dataset.estado = estado;
                    });
                }

                // hide modal
                const bs = bootstrap.Modal.getInstance(modalEl);
                if (bs) bs.hide();
            });
        });

        // Delete (visual)
        document.addEventListener('click', function(e){
            const btn = e.target.closest('.btn-eliminar');
            if (!btn) return;
            const id = btn.dataset.id;
            if (!confirm('Eliminar producto?')) return;
            const cardCol = btn.closest('.col-md-4');
            if (cardCol) cardCol.remove();
            else {
                const card = getCardById(id);
                if (card) card.remove();
            }
        });

        // Add product - opens modal with empty form (button already has data-bs-toggle)
        document.getElementById('addProductBtn').addEventListener('click', function(){
            modalTitle.textContent = 'Agregar Producto';
            modalBody.innerHTML = `
                <form id="addForm">
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio</label>
                        <input name="precio" type="number" step="0.01" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="4"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Imagen (URL)</label>
                        <input name="imagen" class="form-control" placeholder="https://...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stock</label>
                        <input name="stock" type="number" min="0" class="form-control" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="Disponible">Disponible</option>
                            <option value="Agotado">Agotado</option>
                        </select>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Agregar</button>
                    </div>
                </form>
            `;

            modalBody.querySelector('#addForm').addEventListener('submit', function(ev){
                ev.preventDefault();
                const form = ev.target;
                const nombre = form.nombre.value.trim();
                const precio = parseFloat(form.precio.value).toFixed(2);
                const descripcion = form.descripcion.value.trim();
                const imagen = form.imagen.value.trim() || 'https://via.placeholder.com/800x450?text=Sin+imagen';
                const stock = parseInt(form.stock.value) || 0;
                const estado = form.estado.value;

                // create card column
                const col = document.createElement('div');
                col.className = 'col-md-4';
                const id = 'p_' + Date.now();
                col.innerHTML = `
                    <div class="card border-0 shadow-sm h-100 product-card" data-card-id="${id}">
                        <div class="ratio ratio-4x3">
                            <img src="${imagen}" class="card-img-top rounded-top" style="object-fit:cover;" alt="${nombre}" onerror="this.src='https://via.placeholder.com/800x450?text=Sin+imagen'">
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2 text-truncate">${nombre}</h5>
                            <div class="mb-3"><div class="fw-semibold text-brown">$ ${precio}</div></div>
                            <div class="mt-auto d-flex justify-content-start gap-2">
                                <button type="button" class="btn btn-sm btn-primary btn-detalle" data-id="${id}" data-nombre="${nombre}" data-precio="${precio}" data-descripcion="${descripcion}" data-imagen="${imagen}" data-stock="${stock}" data-estado="${estado}" data-bs-toggle="modal" data-bs-target="#productoModal">
                                    <i class="bi bi-eye me-1"></i> Ver Detalle
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary btn-editar" data-id="${id}" data-nombre="${nombre}" data-precio="${precio}" data-descripcion="${descripcion}" data-imagen="${imagen}" data-stock="${stock}" data-estado="${estado}" data-bs-toggle="modal" data-bs-target="#productoModal">
                                    <i class="bi bi-pencil me-1"></i> Editar
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-eliminar" data-id="${id}">
                                    <i class="bi bi-trash me-1"></i> Eliminar
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                document.getElementById('productsGrid').prepend(col);

                // hide modal
                const bs = bootstrap.Modal.getInstance(modalEl);
                if (bs) bs.hide();
            });
        });
    });
    </script>
    @endpush
</div>
@endsection
