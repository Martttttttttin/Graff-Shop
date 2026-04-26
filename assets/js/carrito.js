const AJAX_URL  = '../../ajax/carrito_handler.php';
const WA_NUMBER = '51945331391';

function generarLinkWA() {
    fetch(AJAX_URL + '?accion=obtener')
        .then(r => r.json())
        .then(res => {
            if (!res.ok || !res.items.length) return;
            let msg = '🎨 *Pedido — Estado Mental Graff Shop*\n\n';
            res.items.forEach(i => {
                msg += `• ${i.nombre} x${i.cantidad} = S/ ${(i.precio * i.cantidad).toFixed(2)}\n`;
            });
            msg += `\n*Total: S/ ${res.subtotal.toFixed(2)}*`;
            const url = `https://wa.me/${WA_NUMBER}?text=${encodeURIComponent(msg)}`;
            document.getElementById('btnWhatsapp').href = url;
        });
}

function actualizarCantidad(id, delta) {
    const qtyEl = document.getElementById(`qty-${id}`);
    let val = parseInt(qtyEl.textContent) + delta;
    if (val < 1) { eliminarItem(id); return; }
    qtyEl.textContent = val;
    setCantidad(id, val);
}

function setCantidad(id, val) {
    val = parseInt(val);
    if (isNaN(val) || val < 1) val = 1;

    const data = new FormData();
    data.append('accion',   'actualizar');
    data.append('id',       id);
    data.append('cantidad', val);

    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => { if (res.ok) recalcularUI(res.carrito); });
}

function eliminarItem(id) {
    const row = document.getElementById(`row-${id}`);
    if (row) { row.style.opacity = '0'; row.style.transition = 'opacity .3s'; }

    const data = new FormData();
    data.append('accion', 'eliminar');
    data.append('id',     id);

    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(res => {
            if (res.ok) {
                setTimeout(() => {
                    if (row) row.remove();
                    recalcularUI(res.carrito);
                    if (Object.keys(res.carrito).length === 0) location.reload();
                }, 300);
            }
        });
}

function vaciarCarrito() {
    document.getElementById('confirmToast').classList.add('show');
    document.getElementById('confirmBackdrop').classList.add('show');
}

function cerrarConfirmToast() {
    document.getElementById('confirmToast').classList.remove('show');
    document.getElementById('confirmBackdrop').classList.remove('show');
}

function confirmVaciar() {
    cerrarConfirmToast();
    const data = new FormData();
    data.append('accion', 'vaciar');
    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(() => location.reload());
}

function recalcularUI(carrito) {
    const items = Object.values(carrito);
    let subtotal = 0;
    let cantTotal = 0;

    items.forEach(i => {
        const sub = i.precio * i.cantidad;
        subtotal  += sub;
        cantTotal += i.cantidad;

        const subEl = document.getElementById(`sub-${i.id}`);
        const qtyEl = document.getElementById(`qty-${i.id}`);
        if (subEl) subEl.textContent = 'S/ ' + sub.toFixed(2);
        if (qtyEl) qtyEl.textContent = i.cantidad;
    });

    document.getElementById('sumCant').textContent  = cantTotal;
    document.getElementById('sumSub').textContent   = subtotal.toFixed(2);
    document.getElementById('sumTotal').textContent = subtotal.toFixed(2);

    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = cantTotal;
        badge.style.display = cantTotal > 0 ? 'flex' : 'none';
    }

    generarLinkWA();
}

generarLinkWA();
