const AJAX_URL = '../../ajax/carrito_handler.php';
let productoActivo = {};

function abrirDetalle(prod) {
    productoActivo = prod;

    document.getElementById('modalNombre').textContent     = prod.nombre;
    document.getElementById('modalNombreBody').textContent = prod.nombre;
    document.getElementById('modalCat').textContent        = prod.categoria;
    document.getElementById('modalDesc').textContent       = prod.descripcion;
    document.getElementById('modalPrecio').textContent     = 'S/ ' + parseFloat(prod.precio).toFixed(2);
    document.getElementById('modalImg').src                = prod.imagen;
    document.getElementById('modalImg').alt                = prod.nombre;
    document.getElementById('modalQty').value              = 1;

    const stockEl = document.getElementById('modalStockWrap');
    let sc = 'in', sl = 'Disponible';
    if (prod.stock <= 0)        { sc = 'out'; sl = 'Sin stock'; }
    else if (prod.stock <= 10)  { sc = 'low'; sl = `Últimas ${prod.stock} unidades`; }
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
            actualizarBadge(res.total);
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
