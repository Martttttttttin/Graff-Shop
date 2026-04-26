const AJAX_URL = '../../ajax/carrito_handler.php';
let productoActivo = {};

function abrirDetalle(prod) {
    productoActivo = prod;

    document.getElementById('modalNombre').textContent = prod.nombre;
    document.getElementById('modalPrecio').textContent = 'S/ ' + parseFloat(prod.precio).toFixed(2);
    document.getElementById('modalImg').src            = prod.imagen;
    document.getElementById('modalImg').alt            = prod.nombre;
    document.getElementById('modalQty').value          = 1;

    // Descripción por líneas
    document.getElementById('modalDesc').innerHTML = prod.descripcion
        ? prod.descripcion.split('. ')
            .filter(l => l.trim())
            .map(l => `<div>${l.trim().replace(/\.$/, '')}</div>`)
            .join('')
        : '';

    const stockEl = document.getElementById('modalStockWrap');
    let sc = 'in', sl = 'Disponible';
    if (prod.stock <= 0)       { sc = 'out'; sl = 'Sin stock'; }
    else if (prod.stock <= 10) { sc = 'low'; sl = `Últimas ${prod.stock} unidades`; }
    stockEl.innerHTML = `<span class="stock-badge ${sc}">${sl}</span>`;

    const btn = document.getElementById('modalBtnCart');
    if (prod.stock <= 0) {
        btn.disabled = true;
        btn.classList.add('disabled');
        btn.innerHTML = '<i class="bi bi-x-circle"></i> Sin stock';
    } else {
        btn.disabled = false;
        btn.classList.remove('disabled');
        btn.innerHTML = '<i class="bi bi-bag-plus"></i> Agregar al carrito';
        btn.onclick = () => agregarDesdeModal();
    }

    new bootstrap.Modal(document.getElementById('modalDetalle')).show();
}

function changeQty(delta) {
    const inp = document.getElementById('modalQty');
    let val = parseInt(inp.value) + delta;
    if (val < 1) val = 1;
    if (productoActivo.stock > 0 && val > productoActivo.stock) val = productoActivo.stock;
    inp.value = val;
}

function agregarDesdeModal() {
    const qty = parseInt(document.getElementById('modalQty').value) || 1;
    agregarCarrito(
        document.getElementById('modalBtnCart'),
        productoActivo.id,
        productoActivo.nombre,
        productoActivo.precio,
        productoActivo.imagen,
        qty
    );
    bootstrap.Modal.getInstance(document.getElementById('modalDetalle')).hide();
}

function agregarCarrito(btn, id, nombre, precio, imagen, cantidad = 1) {
    const data = new FormData();
    data.append('accion',   'agregar');
    data.append('id',       id);
    data.append('nombre',   nombre);
    data.append('precio',   precio);
    data.append('imagen',   imagen);
    data.append('cantidad', cantidad);

    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
            if (!res.ok) return;
            const original = btn.innerHTML;
            btn.classList.add('added');
            btn.innerHTML = '<i class="bi bi-check-lg"></i> ¡Listo!';
            setTimeout(() => {
                btn.classList.remove('added');
                btn.innerHTML = original;
            }, 1800);
            mostrarToast(`${nombre} agregado al carrito`);
            actualizarBadge(res.cantidad);
            renderCartOffcanvas(res.items);
        });
}

function mostrarToast(msg) {
    const t = document.getElementById('cartToast');
    document.getElementById('toastMsg').textContent = msg;
    t.classList.add('show');
    setTimeout(() => t.classList.remove('show'), 2800);
}

function actualizarBadge(total) {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;
    badge.textContent = total;
    badge.style.display = total > 0 ? 'flex' : 'none';
}

function renderCartOffcanvas(items) {
    const container = document.getElementById('cartItemsContainer');
    const footer = document.getElementById('cartFooter');
    const emptyMsg = document.getElementById('cartEmptyMsg');
    const totalEl = document.getElementById('cartTotal');
    
    if (!items || items.length === 0) {
        if (emptyMsg) emptyMsg.style.display = 'block';
        if (footer) footer.style.display = 'none';
        container.querySelectorAll('.cart-item-row').forEach(r => r.remove());
        return;
    }
    
    if (emptyMsg) emptyMsg.style.display = 'none';
    if (footer) footer.style.display = 'block';
    
    container.querySelectorAll('.cart-item-row').forEach(r => r.remove());
    
    let subtotal = 0;
    items.forEach(item => {
        subtotal += item.precio * item.cantidad;
        const row = document.createElement('div');
        row.className = 'cart-item-row d-flex gap-2 mb-3 pb-3 border-bottom';
        row.style.borderColor = 'var(--border)';
        row.innerHTML = `
            <img src="${item.imagen}" alt="${item.nombre}" style="width:60px; height:60px; object-fit:cover; border-radius:4px;">
            <div class="flex-grow-1">
                <div style="font-family:'Satoshi'; font-size:.85rem; font-weight:500; color:var(--ink-black);">${item.nombre}</div>
                <div style="font-family:'Satoshi'; font-size:.8rem; color:var(--muted);">Cant: ${item.cantidad}</div>
                <div style="font-family:'Satoshi'; font-size:.85rem; font-weight:700; color:var(--ink-black);">S/ ${(item.precio * item.cantidad).toFixed(2)}</div>
            </div>
            <button class="btn btn-sm text-danger" onclick="eliminarDelCarrito(${item.id})"><i class="bi bi-trash"></i></button>
        `;
        container.appendChild(row);
    });
    
    if (totalEl) totalEl.textContent = 'S/ ' + subtotal.toFixed(2);
}

function eliminarDelCarrito(id) {
    const data = new FormData();
    data.append('accion', 'eliminar');
    data.append('id', id);
    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                actualizarBadge(res.cantidad);
                renderCartOffcanvas(res.carrito);
            }
        });
}

// Ocultar botón flotante cuando el footer entra en vista
const fBtn = document.querySelector('.floating-cart-btn');
const fter = document.querySelector('.site-footer');
if (fBtn && fter) {
    window.addEventListener('scroll', () => {
        const fterTop = fter.getBoundingClientRect().top;
        fBtn.style.opacity = fterTop < window.innerHeight ? '0' : '1';
        fBtn.style.pointerEvents = fterTop < window.innerHeight ? 'none' : 'auto';
    });
}

// Cargar carrito al abrir offcanvas
document.getElementById('cartOffcanvas')?.addEventListener('show.bs.offcanvas', () => {
    fetch(AJAX_URL + '?accion=obtener')
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                renderCartOffcanvas(res.items);
            }
        });
});

document.getElementById('searchInput').addEventListener('input', function () {
    const q     = this.value.toLowerCase().trim();
    const items = document.querySelectorAll('.product-item');
    let visible = 0;
    items.forEach(item => {
        const match = item.dataset.nombre.includes(q);
        item.style.display = match ? '' : 'none';
        if (match) visible++;
    });
    document.getElementById('productCount').textContent = visible;
    document.getElementById('noResults').classList.toggle('d-none', visible > 0);
});

fetch(AJAX_URL + '?accion=obtener')
    .then(r => r.json())
    .then(res => { if (res.ok) actualizarBadge(res.cantidad); });