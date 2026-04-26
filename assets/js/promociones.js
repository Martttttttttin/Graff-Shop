const AJAX_URL = '../../ajax/carrito_handler.php';
let promoActiva = {};

function abrirDetallePromo(pr) {
    promoActiva = pr;

    document.getElementById('mp_nombre').textContent      = pr.nombre;
    document.getElementById('mp_nombreBody').textContent  = pr.nombre;
    document.getElementById('mp_cat').textContent         = pr.categoria;
    document.getElementById('mp_desc').textContent        = pr.descripcion;
    document.getElementById('mp_titPromo').textContent   = '"' + pr.desc_promo + '"';
    document.getElementById('mp_img').src                = pr.imagen;
    document.getElementById('mp_img').alt                = pr.nombre;
    document.getElementById('mp_ribbon').textContent     = '−' + pr.descuento_pct + '%';
    document.getElementById('mp_precioOrig').textContent = 'S/ ' + parseFloat(pr.precio_orig).toFixed(2);
    document.getElementById('mp_precioPromo').textContent= 'S/ ' + parseFloat(pr.precio).toFixed(2);
    document.getElementById('mp_qty').value = 1;

    const cdEl = document.getElementById('mp_countdown');
    if (pr.dias === 0)      cdEl.innerHTML = '<i class="bi bi-alarm-fill"></i> ¡Termina hoy!';
    else if (pr.dias === 1) cdEl.innerHTML = '<i class="bi bi-alarm-fill"></i> ¡Último día!';
    else                    cdEl.innerHTML = `<i class="bi bi-clock"></i> ${pr.dias} días restantes`;
    cdEl.className = 'promo-countdown' + (pr.dias <= 3 ? ' urgente' : '');

    let sc = 'in', sl = 'Disponible';
    if (pr.stock <= 0)       { sc = 'out'; sl = 'Sin stock'; }
    else if (pr.stock <= 10) { sc = 'low'; sl = `Últimas ${pr.stock} unidades`; }
    document.getElementById('mp_stock').innerHTML = `<span class="stock-badge ${sc}">${sl}</span>`;

    const btn = document.getElementById('mp_btnCart');
    if (pr.stock <= 0) {
        btn.disabled = true;
        btn.classList.add('disabled');
        btn.innerHTML = '<i class="bi bi-x-circle"></i> Sin stock';
    } else {
        btn.disabled = false;
        btn.classList.remove('disabled');
        btn.innerHTML = '<i class="bi bi-bag-plus"></i> Agregar al carrito';
        btn.onclick = () => agregarDesdeModalPromo();
    }

    new bootstrap.Modal(document.getElementById('modalPromo')).show();
}

function changeQtyPromo(delta) {
    const inp = document.getElementById('mp_qty');
    let val = parseInt(inp.value) + delta;
    if (val < 1) val = 1;
    if (promoActiva.stock > 0 && val > promoActiva.stock) val = promoActiva.stock;
    inp.value = val;
}

function agregarDesdeModalPromo() {
    const qty = parseInt(document.getElementById('mp_qty').value) || 1;
    agregarCarrito(
        document.getElementById('mp_btnCart'),
        promoActiva.id,
        promoActiva.nombre,
        promoActiva.precio,
        promoActiva.imagen,
        qty
    );
    bootstrap.Modal.getInstance(document.getElementById('modalPromo')).hide();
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
            const orig = btn.innerHTML;
            btn.classList.add('added');
            btn.innerHTML = '<i class="bi bi-check-lg"></i> ¡Listo!';
            setTimeout(() => { btn.classList.remove('added'); btn.innerHTML = orig; }, 1800);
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
    const b = document.getElementById('cartBadge');
    if (!b) return;
    b.textContent = total;
    b.style.display = total > 0 ? 'flex' : 'none';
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

fetch(AJAX_URL + '?accion=obtener')
    .then(r => r.json())
    .then(res => { if (res.ok) actualizarBadge(res.cantidad); });
