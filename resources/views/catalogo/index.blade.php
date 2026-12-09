
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Catálogo | MiniProyecto3</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --cream: #F7F3EA;
            --green: #174D3B;
            --sage: #D7DFCF;
            --pink: #E6BDB8;
            --ink: #272922;
            --white: #FFFFFF;
            --muted: #77786F;
            --line: #E9E4DA;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
        }

        button, input, textarea, select {
            font: inherit;
        }

        button {
            cursor: pointer;
        }

        .topbar {
            background: rgba(255,255,255,.95);
            padding: 18px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 18px rgba(0,0,0,.04);
        }

        .logo {
            font-family: 'Playfair Display', serif;
            color: var(--green);
            font-weight: 700;
            font-size: 24px;
            letter-spacing: 2px;
        }

        .top-actions {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .user-name {
            color: var(--muted);
            font-size: 13px;
        }

        .logout {
            background: var(--green);
            color: white;
            border: 0;
            border-radius: 30px;
            padding: 11px 20px;
        }

        .container {
            width: min(1180px, 92%);
            margin: 35px auto 65px;
        }

        .hero {
            min-height: 340px;
            padding: 55px;
            border-radius: 24px;
            background:
                radial-gradient(circle at 82% 45%, #E6BDB8 0 16%, transparent 16.5%),
                linear-gradient(110deg, #E7EBDD, #F5E9E3);
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
        }

        .hero-content {
            max-width: 590px;
        }

        .eyebrow {
            color: var(--green);
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 2px;
            font-size: 11px;
        }

        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
        }

        .hero h1 {
            font-size: clamp(36px, 5vw, 57px);
            line-height: 1.12;
            margin: 18px 0;
        }

        .hero h1 span {
            color: var(--green);
            font-style: italic;
        }

        .hero p {
            color: #53574F;
            line-height: 1.8;
        }

        .primary-btn {
            border: none;
            background: var(--green);
            color: white;
            border-radius: 30px;
            padding: 13px 25px;
            font-weight: 600;
            margin-top: 15px;
        }

        .hero-decoration {
            font-size: 115px;
            color: rgba(23,77,59,.65);
            padding-right: 9%;
        }

        .section {
            margin-top: 45px;
        }

        .section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .section-heading h2 {
            margin: 0;
            font-size: 29px;
        }

        .categories {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .category-chip {
            border: 1px solid var(--line);
            background: white;
            border-radius: 30px;
            padding: 11px 21px;
            color: var(--green);
            transition: .2s;
        }

        .category-chip.active,
        .category-chip:hover {
            background: var(--green);
            color: white;
        }

        .search-box {
            width: min(340px, 100%);
            border: 1px solid var(--line);
            border-radius: 30px;
            padding: 12px 18px;
            background: white;
            outline-color: var(--green);
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 20px;
        }

        .product-card {
            background: white;
            border-radius: 17px;
            overflow: hidden;
            border: 1px solid var(--line);
            transition: transform .2s, box-shadow .2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 25px rgba(0,0,0,.07);
        }

        .product-image {
            width: 100%;
            height: 235px;
            background: #E9E9DE;
            object-fit: cover;
            display: block;
            cursor: pointer;
        }

        .image-placeholder {
            height: 235px;
            display: grid;
            place-items: center;
            color: var(--green);
            font-size: 55px;
            background: linear-gradient(135deg, #E8EBDD, #F1DDD9);
        }

        .product-info {
            padding: 17px;
        }

        .product-info h3 {
            margin: 0 0 7px;
            font-size: 19px;
        }

        .product-category {
            color: var(--muted);
            font-size: 12px;
        }

        .product-price {
            color: var(--green);
            font-size: 19px;
            font-weight: 700;
            margin: 14px 0 5px;
        }

        .product-stock {
            color: var(--muted);
            font-size: 12px;
        }

        .card-actions {
            display: flex;
            gap: 8px;
            margin-top: 14px;
        }

        .small-btn {
            flex: 1;
            padding: 9px;
            border-radius: 20px;
            border: 1px solid var(--line);
            background: white;
            color: var(--green);
            font-size: 12px;
        }

        .small-btn.danger {
            color: #A34343;
        }

        .admin-card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 15px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .admin-card h3 {
            margin: 0;
            font-size: 21px;
        }

        .admin-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .admin-count {
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
        }

        .admin-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
        }

        .empty-state {
            background: white;
            padding: 45px 20px;
            border-radius: 18px;
            text-align: center;
            color: var(--muted);
            grid-column: 1 / -1;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 20;
            background: rgba(24,35,29,.55);
            padding: 20px;
            overflow-y: auto;
            align-items: center;
            justify-content: center;
        }

        .modal.open {
            display: flex;
        }

        .modal-content {
            background: white;
            width: min(550px, 100%);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,.18);
        }

        .modal-content h2 {
            margin-top: 0;
        }

        .form-field {
            margin-bottom: 16px;
        }

        .form-field label {
            display: block;
            margin-bottom: 7px;
            font-size: 13px;
            font-weight: 600;
        }

        .form-field input,
        .form-field textarea,
        .form-field select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--line);
            border-radius: 9px;
            background: #FFFEFC;
        }

        .form-field textarea {
            min-height: 90px;
            resize: vertical;
        }

        .check-field {
            display: flex;
            gap: 10px;
            align-items: center;
            margin: 14px 0;
        }

        .check-field input {
            width: auto;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 22px;
        }

        .secondary-btn {
            padding: 11px 20px;
            background: white;
            border: 1px solid var(--line);
            border-radius: 25px;
        }

        .message {
            display: none;
            margin: 20px 0;
            padding: 13px 17px;
            border-radius: 10px;
            background: #E6F1E9;
            color: var(--green);
            line-height: 1.5;
        }

        .message.error {
            background: #F9E7E5;
            color: #9C3636;
        }

        .detail-images {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 9px;
            margin-bottom: 18px;
        }

        .detail-images img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            border-radius: 9px;
        }

        footer {
            margin-top: 70px;
            padding: 35px 5%;
            background: var(--green);
            color: white;
            text-align: center;
        }

        footer strong {
            font-family: 'Playfair Display', serif;
            letter-spacing: 2px;
        }

        @media(max-width: 850px) {
            .product-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .admin-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero {
                padding: 35px;
            }

            .hero-decoration {
                display: none;
            }
        }

        @media(max-width: 540px) {
            .product-grid,
            .admin-grid {
                grid-template-columns: 1fr;
            }

            .topbar {
                padding: 15px 4%;
            }

            .user-name {
                display: none;
            }

            .hero {
                padding: 27px;
            }

            .search-box {
                width: 100%;
            }

            .section-heading {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<header class="topbar">
    <div class="logo">✿ MINIPROYECTO3</div>

    <div class="top-actions">
        <span class="user-name">
            {{ auth()->user()->name }} · {{ auth()->user()->role }}
        </span>

        <a href="{{ route('sales.index') }}" class="logout">Ventas</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="logout" type="submit">Cerrar sesión</button>
        </form>
    </div>
</header>

<main class="container">

    @if($canManageProducts)

        <section class="hero">
            <div class="hero-content">
                <span class="eyebrow">Nueva colección</span>
                <h1>Descubre tu próximo <span>favorito.</span></h1>
                <p>
                    Encuentra productos únicos, conoce sus detalles
                    y descubre nuevas opciones para tu estilo.
                </p>
                <button class="primary-btn"
                        onclick="document.getElementById('productos-section').scrollIntoView({behavior:'smooth'})">
                    Explorar catálogo →
                </button>
            </div>

            <div class="hero-decoration">✿</div>
        </section>

        <section class="section">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Explora nuestras colecciones</span>
                    <h2>Compra por categoría</h2>
                </div>
            </div>

            <div id="categoryFilters" class="categories"></div>
        </section>

        <section class="section" id="productos-section">
            <div class="section-heading">
                <div>
                    <span class="eyebrow">Nuestra selección</span>
                    <h2>Productos disponibles</h2>
                </div>

                <div style="display:flex;gap:12px;flex-wrap:wrap;">
                    <input type="search"
                           id="searchProducts"
                           class="search-box"
                           placeholder="Buscar productos...">

                    <button class="primary-btn" style="margin:0"
                            onclick="openProductModal()">
                        + Agregar producto
                    </button>
                </div>
            </div>

            <div id="productMessage" class="message"></div>
            <div id="productGrid" class="product-grid"></div>
        </section>

    @else

        <section class="section">
            <span class="eyebrow">Panel de administración</span>

            <div class="section-heading">
                <div>
                    <h1 style="font-size:42px;margin:12px 0;">
                        Gestión de categorías
                    </h1>
                    <p style="color:var(--muted)">
                        Administra las categorías de productos de la tienda.
                    </p>
                </div>

                <button class="primary-btn" onclick="openCategoryModal()">
                    + Nueva categoría
                </button>
            </div>

            <div id="categoryMessage" class="message"></div>
            <div id="adminCategories" class="admin-grid"></div>
        </section>

    @endif

</main>

<footer>
    <strong>✿ MINIPROYECTO3</strong>
    <p>Calidad, estilo y productos para cada ocasión.</p>
</footer>

<!-- FORMULARIO DE PRODUCTOS -->

@if($canManageProducts)

<div id="productModal" class="modal">
    <div class="modal-content">

        <h2 id="productModalTitle">Nuevo producto</h2>

        <form id="productForm" enctype="multipart/form-data">

            <div class="form-field">
                <label>Nombre del producto *</label>
                <input name="name" id="productName" required maxlength="255">
            </div>

            <div class="form-field">
                <label>Categoría *</label>
                <select name="category_id" id="productCategory" required>
                    <option value="">Selecciona una categoría</option>
                </select>
            </div>

            <div class="form-field">
                <label>Descripción</label>
                <textarea name="description" id="productDescription"></textarea>
            </div>

            <div class="form-field">
                <label>Precio *</label>
                <input type="number" name="price" id="productPrice"
                       min="0.01" step="0.01" required>
            </div>

            <div class="form-field">
                <label>Existencias *</label>
                <input type="number" name="stock" id="productStock"
                       min="0" step="1" required>
            </div>

            <div class="form-field">
                <label>Fotografías del producto</label>
                <input type="file" name="images[]" id="productImages"
                       accept=".jpg,.jpeg,.png,.webp" multiple>
                <small style="color:var(--muted)">
                    Puedes seleccionar hasta 10 imágenes de máximo 2 MB cada una.
                    Al editar, las fotografías nuevas se agregarán a las existentes.
                </small>
            </div>

            <label class="check-field">
                <input type="checkbox" id="productActive" checked>
                Producto activo
            </label>

            <div class="modal-actions">
                <button type="button" class="secondary-btn"
                        onclick="closeModal('productModal')">
                    Cancelar
                </button>

                <button type="submit" class="primary-btn" style="margin:0">
                    Guardar producto
                </button>
            </div>

        </form>
    </div>
</div>

<div id="productDetailModal" class="modal">
    <div class="modal-content">
        <h2 id="detailName"></h2>
        <div id="detailImages" class="detail-images"></div>
        <div id="detailInfo"></div>

        <div class="modal-actions">
            <button class="primary-btn" style="margin:0"
                    onclick="closeModal('productDetailModal')">
                Cerrar
            </button>
        </div>
    </div>
</div>

@endif

<!-- FORMULARIO DE CATEGORÍAS -->

@if($canManageCategories)

<div id="categoryModal" class="modal">
    <div class="modal-content">

        <h2 id="categoryModalTitle">Nueva categoría</h2>

        <form id="categoryForm">

            <div class="form-field">
                <label>Nombre *</label>
                <input type="text" id="categoryName"
                       name="name" maxlength="255" required>
            </div>

            <div class="form-field">
                <label>Descripción</label>
                <textarea id="categoryDescription"
                          name="description"></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="secondary-btn"
                        onclick="closeModal('categoryModal')">
                    Cancelar
                </button>

                <button type="submit" class="primary-btn" style="margin:0">
                    Guardar categoría
                </button>
            </div>

        </form>
    </div>
</div>

@endif

<script>
const categoryEndpoint = @json(url('/catalogo/categorias'));
const productEndpoint = @json(url('/catalogo/productos'));
const salesEndpoint = @json(route('sales.store'));
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

const currentUserId = @json(auth()->id());
const canManageCategories = @json($canManageCategories);
const canManageProducts = @json($canManageProducts);

let categories = [];
let products = [];
const checkoutTokens = {};
let editingCategoryId = null;
let editingProductId = null;
let selectedCategory = 'all';

const escapeHTML = (value) => String(value ?? '').replace(/[&<>"']/g, char => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;'
}[char]));

async function api(url, options = {}) {
    const headers = {
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
        ...(options.headers || {})
    };

    const response = await fetch(url, {
        credentials: 'same-origin',
        ...options,
        headers
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        const validationErrors = data.errors
            ? Object.values(data.errors).flat().join(' ')
            : '';

        throw new Error(
            validationErrors ||
            data.message ||
            `Ocurrió un error (${response.status}).`
        );
    }

    return data;
}

function showMessage(elementId, message, error = false) {
    const element = document.getElementById(elementId);

    if (!element) return;

    element.textContent = message;
    element.classList.toggle('error', error);
    element.style.display = 'block';

    setTimeout(() => {
        element.style.display = 'none';
    }, 5000);
}

function openModal(id) {
    document.getElementById(id).classList.add('open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
}

// Cargar categorías.
async function loadCategories() {
    const response = await api(categoryEndpoint);
    categories = response.data || [];

    if (canManageCategories) {
        renderAdminCategories();
    }

    if (canManageProducts) {
        renderCategoryFilters();
        fillProductCategories();
    }
}

// Categorías para clientes.
function renderCategoryFilters() {
    const container = document.getElementById('categoryFilters');

    if (!container) return;

    container.innerHTML = `
        <button class="category-chip ${selectedCategory === 'all' ? 'active' : ''}"
                data-category="all">
            Todas
        </button>
        ${categories.map(category => `
            <button class="category-chip ${String(selectedCategory) === String(category.id) ? 'active' : ''}"
                    data-category="${category.id}">
                ${escapeHTML(category.name)}
            </button>
        `).join('')}
    `;

    container.querySelectorAll('[data-category]').forEach(button => {
        button.addEventListener('click', () => {
            selectedCategory = button.dataset.category;
            renderCategoryFilters();
            renderProducts();
        });
    });
}

// Opciones del formulario de producto.
function fillProductCategories() {
    const select = document.getElementById('productCategory');

    if (!select) return;

    select.innerHTML = `
        <option value="">Selecciona una categoría</option>
        ${categories.map(category => `
            <option value="${category.id}">
                ${escapeHTML(category.name)}
            </option>
        `).join('')}
    `;
}

// Categorías para administrador y gerente.
function renderAdminCategories() {
    const container = document.getElementById('adminCategories');

    if (!container) return;

    if (!categories.length) {
        container.innerHTML = `
            <div class="empty-state">
                Todavía no hay categorías registradas.
            </div>
        `;
        return;
    }

    container.innerHTML = categories.map(category => `
        <article class="admin-card">
            <h3>${escapeHTML(category.name)}</h3>
            <p>${escapeHTML(category.description || 'Sin descripción')}</p>
            <span class="admin-count">
                ${category.products_count || 0} productos asociados
            </span>

            <div class="card-actions">
                <button class="small-btn"
                        data-edit-category="${category.id}">
                    Editar
                </button>

                <button class="small-btn danger"
                        data-delete-category="${category.id}">
                    Eliminar
                </button>
            </div>
        </article>
    `).join('');

    container.querySelectorAll('[data-edit-category]').forEach(button => {
        button.addEventListener('click', () => {
            const category = categories.find(item =>
                String(item.id) === button.dataset.editCategory
            );
            openCategoryModal(category);
        });
    });

    container.querySelectorAll('[data-delete-category]').forEach(button => {
        button.addEventListener('click', () => {
            deleteCategory(button.dataset.deleteCategory);
        });
    });
}

// Cargar productos.
async function loadProducts() {
    const response = await api(productEndpoint);
    products = response.data || [];
    products.forEach(product => {
        checkoutTokens[product.id] ??= crypto.randomUUID();
    });
    renderProducts();
}

// Mostrar productos.
function renderProducts() {
    const container = document.getElementById('productGrid');

    if (!container) return;

    const search = document.getElementById('searchProducts')
        .value.toLowerCase()
        .trim();

    const filtered = products.filter(product => {
        const matchesCategory =
            selectedCategory === 'all' ||
            String(product.category_id) === String(selectedCategory);

        const matchesSearch =
            product.name.toLowerCase().includes(search) ||
            (product.description || '').toLowerCase().includes(search);

        return matchesCategory && matchesSearch;
    });

    if (!filtered.length) {
        container.innerHTML = `
            <div class="empty-state">
                No encontramos productos con esos criterios.
            </div>
        `;
        return;
    }

    container.innerHTML = filtered.map(product => {
        const ownProduct = Number(product.seller_id) === Number(currentUserId);
        const firstImage = product.images?.[0]?.url;

        return `
            <article class="product-card">
                ${
                    firstImage
                    ? `<img class="product-image"
                            data-detail="${product.id}"
                            src="${escapeHTML(firstImage)}"
                            alt="${escapeHTML(product.name)}">`
                    : `<div class="image-placeholder"
                            data-detail="${product.id}">✿</div>`
                }

                <div class="product-info">
                    <span class="product-category">
                        ${escapeHTML(product.category?.name || 'Sin categoría')}
                    </span>

                    <h3>${escapeHTML(product.name)}</h3>

                    <div class="product-price">
                        $${Number(product.price).toFixed(2)}
                    </div>

                    <div class="product-stock">
                        Existencias: ${product.stock}
                        · ${product.images?.length || 0} fotografías
                    </div>

                    <div style="margin-top:6px;font-size:11px;color:#777">
                        Vendedor: ${escapeHTML(product.seller?.name || 'No disponible')}
                    </div>

                    <div class="card-actions">
                        <button class="small-btn"
                                data-detail="${product.id}">
                            Ver detalle
                        </button>

                        ${ownProduct ? `
                            <button class="small-btn"
                                    data-edit-product="${product.id}">
                                Editar
                            </button>

                            <button class="small-btn danger"
                                    data-delete-product="${product.id}">
                                Eliminar
                            </button>
                        ` : (canManageProducts && product.active && product.stock > 0 ? `
                            <form action="${salesEndpoint}" method="POST" class="purchase-form">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <input type="hidden" name="checkout_key" value="${checkoutTokens[product.id]}">
                                <input type="hidden" name="items[0][product_id]" value="${product.id}">
                                <label>
                                    Cantidad
                                    <input type="number" name="items[0][quantity]" min="1" max="${product.stock}" value="1" required>
                                </label>
                                <button class="small-btn" type="submit">Comprar</button>
                            </form>
                        ` : '')}
                    </div>
                </div>
            </article>
        `;
    }).join('');

    container.querySelectorAll('[data-detail]').forEach(element => {
        element.addEventListener('click', () => {
            showProductDetail(element.dataset.detail);
        });
    });

    container.querySelectorAll('[data-edit-product]').forEach(button => {
        button.addEventListener('click', () => {
            const product = products.find(item =>
                String(item.id) === button.dataset.editProduct
            );
            openProductModal(product);
        });
    });

    container.querySelectorAll('[data-delete-product]').forEach(button => {
        button.addEventListener('click', () => {
            deleteProduct(button.dataset.deleteProduct);
        });
    });
}

// Abrir formulario de categorías.
function openCategoryModal(category = null) {
    editingCategoryId = category ? category.id : null;

    document.getElementById('categoryModalTitle').textContent =
        category ? 'Editar categoría' : 'Nueva categoría';

    document.getElementById('categoryName').value =
        category?.name || '';

    document.getElementById('categoryDescription').value =
        category?.description || '';

    document.getElementById('categoryForm').reset();

    if (category) {
        document.getElementById('categoryName').value = category.name;
        document.getElementById('categoryDescription').value =
            category.description || '';
    }

    openModal('categoryModal');
}

// Guardar categoría.
document.getElementById('categoryForm')?.addEventListener('submit', async event => {
    event.preventDefault();

    const data = {
        name: document.getElementById('categoryName').value,
        description: document.getElementById('categoryDescription').value
    };

    try {
        if (editingCategoryId) {
            await api(`${categoryEndpoint}/${editingCategoryId}`, {
                method: 'PUT',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            });
        } else {
            await api(categoryEndpoint, {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            });
        }

        closeModal('categoryModal');
        showMessage('categoryMessage', 'Categoría guardada correctamente.');
        await loadCategories();

    } catch (error) {
        showMessage('categoryMessage', error.message, true);
    }
});

// Eliminar categoría.
async function deleteCategory(id) {
    if (!confirm('¿Deseas eliminar esta categoría?')) return;

    try {
        await api(`${categoryEndpoint}/${id}`, {method: 'DELETE'});

        showMessage('categoryMessage', 'Categoría eliminada correctamente.');
        await loadCategories();

    } catch (error) {
        showMessage('categoryMessage', error.message, true);
    }
}

// Abrir formulario de productos.
function openProductModal(product = null) {
    editingProductId = product ? product.id : null;

    document.getElementById('productModalTitle').textContent =
        product ? 'Editar producto' : 'Nuevo producto';

    document.getElementById('productForm').reset();

    fillProductCategories();

    if (product) {
        document.getElementById('productName').value = product.name;
        document.getElementById('productCategory').value = product.category_id;
        document.getElementById('productDescription').value =
            product.description || '';
        document.getElementById('productPrice').value = product.price;
        document.getElementById('productStock').value = product.stock;
        document.getElementById('productActive').checked =
            Boolean(product.active);
    } else {
        document.getElementById('productActive').checked = true;
    }

    openModal('productModal');
}

// Guardar producto y fotografías.
document.getElementById('productForm')?.addEventListener('submit', async event => {
    event.preventDefault();

    const form = event.currentTarget;
    const formData = new FormData(form);

    formData.set(
        'active',
        document.getElementById('productActive').checked ? '1' : '0'
    );

    const files = document.getElementById('productImages').files;

    if (files.length > 10) {
        showMessage('productMessage', 'Puedes seleccionar como máximo 10 imágenes.', true);
        return;
    }

    try {
        let url = productEndpoint;

        if (editingProductId) {
            url += `/${editingProductId}`;
            formData.append('_method', 'PUT');
        }

        await api(url, {
            method: 'POST',
            body: formData
        });

        closeModal('productModal');

        showMessage(
            'productMessage',
            editingProductId
                ? 'Producto actualizado correctamente.'
                : 'Producto registrado correctamente.'
        );

        await loadProducts();

    } catch (error) {
        showMessage('productMessage', error.message, true);
    }
});

// Eliminar producto.
async function deleteProduct(id) {
    if (!confirm('¿Estás segura de que deseas eliminar este producto?')) return;

    try {
        await api(`${productEndpoint}/${id}`, {
            method: 'DELETE'
        });

        showMessage('productMessage', 'Producto eliminado correctamente.');
        await loadProducts();

    } catch (error) {
        showMessage('productMessage', error.message, true);
    }
}

// Ver detalle y galería.
function showProductDetail(id) {
    const product = products.find(item => String(item.id) === String(id));

    if (!product) return;

    document.getElementById('detailName').textContent = product.name;

    const images = document.getElementById('detailImages');

    images.innerHTML = product.images?.length
        ? product.images.map(image => `
            <img src="${escapeHTML(image.url)}"
                 alt="${escapeHTML(product.name)}">
          `).join('')
        : '<p>Este producto todavía no tiene fotografías.</p>';

    document.getElementById('detailInfo').innerHTML = `
        <p>${escapeHTML(product.description || 'Sin descripción')}</p>
        <h3 style="color:var(--green)">
            $${Number(product.price).toFixed(2)}
        </h3>
        <p>Stock: ${product.stock}</p>
        <p>Categoría: ${escapeHTML(product.category?.name || '')}</p>
        <p>Vendedor: ${escapeHTML(product.seller?.name || '')}</p>
    `;

    openModal('productDetailModal');
}

// Buscar productos.
document.getElementById('searchProducts')?.addEventListener('input', renderProducts);

// Cargar información inicial.
async function initializeCatalog() {
    try {
        await loadCategories();

        if (canManageProducts) {
            await loadProducts();
        }

    } catch (error) {
        if (canManageProducts) {
            showMessage('productMessage', error.message, true);
        } else {
            showMessage('categoryMessage', error.message, true);
        }
    }
}

initializeCatalog();
</script>

</body>
</html>
