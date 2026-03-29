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
    const b = document.getElementById('cartBadge');
    if (!b) return;
    b.textContent = total;
    b.style.display = total > 0 ? 'flex' : 'none';
}

fetch(AJAX_URL + '?accion=obtener')
    .then(r => r.json())
    .then(res => { if (res.ok) actualizarBadge(res.cantidad); });
