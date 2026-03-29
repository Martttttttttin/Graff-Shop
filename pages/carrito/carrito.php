<?php
// ============================================================
//  pages/carrito/carrito.php
// ============================================================
session_start();

if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

$items    = array_values($_SESSION['carrito']);
$subtotal = array_reduce($items, fn($c, $i) => $c + ($i['precio'] * $i['cantidad']), 0.0);
$cant_total = array_sum(array_column($items, 'cantidad'));

$page_title   = "Carrito — Estado Mental Graff Shop";
$current_page = "carrito";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="shortcut icon" href="../../assets/img/index/muneco-de-vudu.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;600;700&family=Barlow+Condensed:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/base.css">
    <link rel="stylesheet" href="../../assets/css/index.css">
    <link rel="stylesheet" href="../../assets/css/productos.css">
    <style>
        .cart-section { background: var(--ink-black); padding: 2.5rem 0 5rem; }

        /* Tabla carrito */
        .cart-table { width: 100%; border-collapse: collapse; }
        .cart-table thead tr {
            border-bottom: 1px solid var(--border);
        }
        .cart-table th {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--muted);
            padding: 0 0 0.8rem;
        }
        .cart-table td {
            padding: 1.2rem 0;
            border-bottom: 1px solid var(--border);
            vertical-align: middle;
        }
        .cart-item-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 2px;
            border: 1px solid var(--border);
        }
        .cart-item-name {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            color: var(--tag-white);
        }
        .cart-item-price {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.2rem;
            color: var(--spray-yellow);
            letter-spacing: 1px;
        }
        .cart-item-subtotal {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.3rem;
            color: var(--tag-white);
            letter-spacing: 1px;
        }
        .btn-remove {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--muted);
            width: 30px;
            height: 30px;
            border-radius: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.85rem;
        }
        .btn-remove:hover { border-color: var(--spray-red); color: var(--spray-red); }

        /* Summary box */
        .cart-summary {
            background: var(--concrete);
            border: 1px solid var(--border);
            border-radius: 2px;
            padding: 1.8rem;
            position: sticky;
            top: 80px;
        }
        .summary-title {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.6rem;
            letter-spacing: 2px;
            color: var(--tag-white);
            margin-bottom: 1.2rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border-bottom: 1px solid var(--border);
            font-size: 0.9rem;
            color: var(--muted);
        }
        .summary-row.total {
            border-bottom: none;
            margin-top: 0.6rem;
            padding-top: 0.8rem;
        }
        .summary-row.total span:first-child {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: var(--tag-white);
        }
        .summary-total-price {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2.2rem;
            color: var(--spray-yellow);
            letter-spacing: 2px;
        }
        .btn-checkout {
            width: 100%;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            background: var(--spray-red);
            color: #fff;
            border: none;
            padding: 0.9rem;
            border-radius: 2px;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
        }
        .btn-checkout:hover { background: #c41a10; color: #fff; transform: translateY(-1px); }

        .btn-clear {
            width: 100%;
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
            padding: 0.55rem;
            border-radius: 2px;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 0.6rem;
        }
        .btn-clear:hover { border-color: var(--spray-red); color: var(--spray-red); }

        .empty-cart {
            text-align: center;
            padding: 5rem 0;
            color: var(--muted);
        }
        .empty-cart i { font-size: 4rem; color: rgba(255,255,255,0.06); display: block; margin-bottom: 1rem; }
        .empty-cart h3 {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 2rem;
            letter-spacing: 2px;
            color: rgba(240,237,232,0.3);
            margin-bottom: 0.5rem;
        }
    </style>
</head>
<body>

<?php include '../../include/header.php'; ?>

<!-- Hero -->
<?php $hero_img = $base_path . 'assets/img/index/' . ['jirikraus-graffiti-4902309.jpg','engin_akyurt-graffiti-3045445.jpg','chrisboardoo-los-angeles-4906300.jpg','lgmedia04-graffiti-6907864.jpg'][array_rand(['jirikraus-graffiti-4902309.jpg','engin_akyurt-graffiti-3045445.jpg','chrisboardoo-los-angeles-4906300.jpg','lgmedia04-graffiti-6907864.jpg'])]; ?>
<section class="page-hero" style="--hero-bg-image: url('<?php echo $hero_img; ?>');">
    <div class="page-hero-bg"></div>
    <div class="page-hero-noise"></div>
    <div class="page-hero-gradient"></div>
    <div class="container page-hero-content">
        <p class="page-hero-label">// Tu selección</p>
        <h1 class="page-hero-title">Carrito de<br>Compras</h1>
        <nav class="mt-3" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item"><a href="../../index.php" style="color:var(--muted);font-size:.8rem;">Inicio</a></li>
                <li class="breadcrumb-item active" style="color:var(--spray-red);font-size:.8rem;">Carrito</li>
            </ol>
        </nav>
    </div>
</section>

<section class="cart-section">
    <div class="container">

        <?php if (empty($items)): ?>
        <!-- Carrito vacío -->
        <div class="empty-cart">
            <i class="bi bi-bag-x"></i>
            <h3>Tu carrito está vacío</h3>
            <p style="margin-bottom:2rem;">Agrega productos para verlos aquí.</p>
            <a href="../productos/productos.php"
                style="font-family:'Barlow Condensed';font-weight:700;font-size:1rem;letter-spacing:1.5px;text-transform:uppercase;background:var(--spray-red);color:#fff;padding:.7rem 2rem;border-radius:2px;text-decoration:none;">
                Ver productos
            </a>
        </div>

        <?php else: ?>
        <div class="row g-5">

            <!-- Columna items -->
            <div class="col-lg-8" id="cartItemsWrap">
                <table class="cart-table" style="table-layout:fixed;">
                    <thead>
                        <tr>
                            <th colspan="2" style="width:40%;">Producto</th>
                            <th style="width:15%;">Precio</th>
                            <th style="width:20%;padding-left:10px;">Cantidad</th>
                            <th style="width:15%;">Subtotal</th>
                            <th style="width:10%;"></th>
                        </tr>
                    </thead>
                    <tbody id="cartBody">
                    <?php foreach ($items as $item): ?>
                        <tr id="row-<?php echo $item['id']; ?>">
                        <td colspan="2" style="display:table-cell;">
                            <div style="display:flex; align-items:center; gap:1rem;">
                                <img src="<?php echo htmlspecialchars($item['imagen']); ?>"
                                    alt="<?php echo htmlspecialchars($item['nombre']); ?>"
                                    class="cart-item-img">
                                <span class="cart-item-name"><?php echo htmlspecialchars($item['nombre']); ?></span>
                            </div>
                        </td>
                            <td style="white-space: nowrap;">
                                <span class="cart-item-price">
                                    S/ <?php echo number_format($item['precio'], 2); ?>
                                </span>
                            </td>
                            <td>
                                <div class="qty-control" style="margin-left:-18px;">
                                    <button class="qty-btn"
                                            onclick="actualizarCantidad(<?php echo $item['id']; ?>, -1)">−</button>
                                    <span class="qty-display" id="qty-<?php echo $item['id']; ?>"><?php echo $item['cantidad']; ?></span>
                                    <button class="qty-btn"
                                            onclick="actualizarCantidad(<?php echo $item['id']; ?>, 1)">+</button>
                                </div>
                            </td>
                            <td>
                                <span class="cart-item-subtotal" id="sub-<?php echo $item['id']; ?>">
                                    S/ <?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn-remove"
                                        onclick="eliminarItem(<?php echo $item['id']; ?>)"
                                        title="Eliminar">
                                    <i class="bi bi-x"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>

                <div class="mt-3 d-flex gap-2 flex-wrap">
                    <a href="../productos/productos.php"
                       style="font-family:'Barlow Condensed';font-weight:700;font-size:.82rem;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);border:1px solid var(--border);padding:.45rem 1.1rem;border-radius:2px;text-decoration:none;transition:all .2s;"
                       onmouseover="this.style.color='var(--tag-white)'"
                       onmouseout="this.style.color='var(--muted)'">
                        <i class="bi bi-arrow-left me-1"></i> Seguir comprando
                    </a>
                </div>
            </div>

            <!-- Columna resumen -->
            <div class="col-lg-4">
                <div class="cart-summary">
                    <div class="summary-title">Resumen</div>

                    <div class="summary-row">
                        <span>Productos (<span id="sumCant"><?php echo $cant_total; ?></span>)</span>
                        <span>S/ <span id="sumSub"><?php echo number_format($subtotal, 2); ?></span></span>
                    </div>
                    <div class="summary-row">
                        <span>Envío</span>
                        <span style="color:var(--spray-yellow);">A coordinar</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span class="summary-total-price">
                            S/ <span id="sumTotal"><?php echo number_format($subtotal, 2); ?></span>
                        </span>
                    </div>

                    <div class="mt-4">
                        <!-- WhatsApp checkout -->
                        <a id="btnWhatsapp" href="#" target="_blank" class="btn-checkout">
                            <i class="bi bi-whatsapp"></i> Pedir por WhatsApp
                        </a>
                        <button class="btn-clear" onclick="vaciarCarrito()">
                            <i class="bi bi-trash3 me-1"></i> Vaciar carrito
                        </button>
                    </div>

                    <p style="font-size:.75rem; color:var(--muted); margin-top:1rem; line-height:1.5;">
                        <i class="bi bi-shield-check text-success me-1"></i>
                        Compra segura. Te contactaremos para coordinar el pago y envío.
                    </p>
                </div>
            </div>

        </div>
        <?php endif; ?>

    </div>
</section>

<?php include '../../include/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const AJAX_URL  = '../../ajax/carrito_handler.php';
const WA_NUMBER = '51999000000'; // ← Cambia por el número real

// ── Generar link WhatsApp con resumen ────────────────────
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

// ── Actualizar cantidad ──────────────────────────────────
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

// ── Eliminar item ────────────────────────────────────────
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

// ── Vaciar carrito ───────────────────────────────────────
function vaciarCarrito() {
    if (!confirm('¿Vaciar todo el carrito?')) return;
    const data = new FormData();
    data.append('accion', 'vaciar');
    fetch(AJAX_URL, { method: 'POST', body: data })
        .then(r => r.json())
        .then(() => location.reload());
}

// ── Recalcular UI sin recargar ───────────────────────────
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

    // Badge header
    const badge = document.getElementById('cartBadge');
    if (badge) {
        badge.textContent = cantTotal;
        badge.style.display = cantTotal > 0 ? 'flex' : 'none';
    }

    generarLinkWA();
}

// Inicializar
generarLinkWA();
</script>

</body>
</html>