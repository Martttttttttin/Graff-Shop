<?php
// ============================================================
//  pages/promociones/promociones.php
// ============================================================
session_start();
require_once '../../db/conexion.php';

$pdo = getConexion();

// ── Consulta promociones activas (join con productos) ────
$stmt = $pdo->query("
    SELECT pr.*,
           p.nombre      AS producto_nombre,
           p.descripcion AS producto_desc,
           p.precio      AS precio_original,
           p.imagen,
           p.stock,
           c.nombre      AS categoria
    FROM promociones pr
    JOIN productos   p  ON pr.id_producto   = p.id
    JOIN categorias  c  ON p.id_categoria   = c.id
    WHERE pr.activa = 1
      AND CURDATE() BETWEEN pr.fecha_inicio AND pr.fecha_fin
      AND p.activo = 1
    ORDER BY pr.descuento_pct DESC
");
$promociones = $stmt->fetchAll();

// ── Días restantes helper ────────────────────────────────
function diasRestantes(string $fecha_fin): int {
    $hoy = new DateTime('today');
    $fin = new DateTime($fecha_fin);
    return max(0, (int)$hoy->diff($fin)->days);
}

// ── Carrito badge ────────────────────────────────────────
$cant_carrito = !empty($_SESSION['carrito'])
    ? array_sum(array_column($_SESSION['carrito'], 'cantidad'))
    : 0;

$page_title   = "Ofertas — Estado Mental Graff Shop";
$active_page = "promociones";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="shortcut icon" href="../../assets/img/index/muneco-de-vudu.webp">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Fontshare Satoshi -->
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/base.css">
    <link rel="stylesheet" href="../../assets/css/index.css">
    <link rel="stylesheet" href="../../assets/css/productos.css">
    <link rel="stylesheet" href="../../assets/css/promociones.css">
</head>
<body>

<?php
$script_dir = dirname($_SERVER['SCRIPT_NAME']);
$depth = substr_count($script_dir, '/') - 1;
$base_path = str_repeat('../', max(0, $depth));
?>
<?php include '../../include/header.php'; ?>

<!-- ── PAGE HERO ─────────────────────────────────────── -->
<?php $hero_img = $base_path . 'assets/img/index/' . ['escarabay-amsterdam-2356536.webp','chrisboardoo-los-angeles-4906300.webp','samueles-graffiti-1036875.webp','epartocle-graffiti-4209876.webp'][array_rand(['escarabay-amsterdam-2356536.webp','chrisboardoo-los-angeles-4906300.webp','samueles-graffiti-1036875.webp','epartocle-graffiti-4209876.webp'])]; ?>
<section class="page-hero" style="--hero-bg-image: url('<?php echo $hero_img; ?>');">
    <div class="page-hero-bg"></div>
    <div class="page-hero-noise"></div>
    <div class="page-hero-gradient"></div>
    <div class="container page-hero-content">
        <p class="page-hero-label">// Tiempo Limitado</p>
        <h1 class="page-hero-title">Ofertas &<br><span style="color:var(--spray-red)">Promociones</span></h1>
        <p class="page-hero-sub">
            Descuentos exclusivos en los mejores materiales. Corre, el tiempo corre
            igual que la pintura fresca.
        </p>
        <nav class="mt-3" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0; display:flex; align-items:center; gap:0.3rem;">
                <li class="breadcrumb-item" style="font-size:.8rem;">
                    <a href="../../index.php" style="color:var(--muted);">Inicio</a>
                </li>
                <li class="breadcrumb-item active" style="color:var(--accent); font-size:.8rem;">
                    Ofertas
                </li>
            </ol>
        </nav>
    </div>
</section>

<!-- ── BANNER URGENCIA ───────────────────────────────── -->
<?php if (!empty($promociones)): ?>
<div class="urgency-bar">
    <div class="container d-flex align-items-center justify-content-center gap-2 flex-wrap">
        <i class="bi bi-lightning-charge-fill"></i>
        <span>
            <strong><?php echo count($promociones); ?> ofertas activas</strong>
            &mdash; Precios válidos por tiempo limitado. ¡Aprovecha ahora!
        </span>
        <i class="bi bi-lightning-charge-fill"></i>
    </div>
</div>
<?php endif; ?>

<!-- ── GRID PROMOCIONES ──────────────────────────────── -->
<section class="products-section">
    <div class="container">

        <?php if (empty($promociones)): ?>
            <div class="no-results">
                <i class="bi bi-tag-fill"></i>
                <p>No hay promociones activas en este momento.</p>
                <a href="../productos/productos.php" class="btn-hero-primary mt-3 d-inline-block">
                    Ver todos los productos
                </a>
            </div>
        <?php else: ?>

        <p class="mb-4" style="color:var(--muted); font-size:.85rem;">
            <?php echo count($promociones); ?> oferta<?php echo count($promociones) !== 1 ? 's' : ''; ?> disponible<?php echo count($promociones) !== 1 ? 's' : ''; ?>
        </p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            <?php foreach ($promociones as $pr):
                $dias   = diasRestantes($pr['fecha_fin']);
                $stock  = (int)$pr['stock'];
                if ($stock <= 0)       { $sc = 'out'; $sl = 'Sin stock'; }
                elseif ($stock <= 10)  { $sc = 'low'; $sl = "Últimas $stock"; }
                else                   { $sc = 'in';  $sl = 'Disponible'; }

                $urgente = $dias <= 3;

                $data = htmlspecialchars(json_encode([
                    'id'             => $pr['id_producto'],
                    'nombre'         => $pr['producto_nombre'],
                    'categoria'      => $pr['categoria'],
                    'precio'         => $pr['precio_promo'],
                    'precio_orig'    => $pr['precio_original'],
                    'imagen'         => $pr['imagen'],
                    'descripcion'    => $pr['producto_desc'],
                    'desc_promo'     => $pr['descripcion_promo'],
                    'descuento_pct'  => $pr['descuento_pct'],
                    'stock'          => $stock,
                    'dias'           => $dias,
                ], JSON_UNESCAPED_UNICODE), ENT_QUOTES);
            ?>
            <div class="col">
                <div class="product-card promo-card <?php echo $urgente ? 'urgent' : ''; ?>">
                    <div class="product-img-wrap">
                        <img src="<?php echo htmlspecialchars($pr['imagen']); ?>"
                             alt="<?php echo htmlspecialchars($pr['producto_nombre']); ?>"
                             loading="lazy">
                        <!-- Ribbon descuento -->
                        <div class="discount-ribbon">−<?php echo $pr['descuento_pct']; ?>%</div>
                        <!-- Stock -->
                        <span class="stock-badge <?php echo $sc; ?>"><?php echo $sl; ?></span>
                    </div>

                    <div class="product-body">
                        <p class="product-category"><?php echo htmlspecialchars($pr['categoria']); ?></p>
                        <p class="product-name"><?php echo htmlspecialchars($pr['producto_nombre']); ?></p>
                        <p class="product-desc-short promo-titulo">
                            <?php echo htmlspecialchars($pr['titulo']); ?>
                        </p>

                        <!-- Countdown días -->
                        <div class="promo-countdown <?php echo $urgente ? 'urgente' : ''; ?> mb-2">
                            <i class="bi bi-clock<?php echo $urgente ? '-fill' : ''; ?>"></i>
                            <?php if ($dias === 0): ?>
                                ¡Termina hoy!
                            <?php elseif ($dias === 1): ?>
                                ¡Último día!
                            <?php else: ?>
                                <?php echo $dias; ?> días restantes
                            <?php endif; ?>
                        </div>

                        <div class="product-footer">
                            <div>
                                <p class="price-original">
                                    S/ <?php echo number_format($pr['precio_original'], 2); ?>
                                </p>
                                <p class="product-price" style="color:var(--spray-red);">
                                    S/ <?php echo number_format($pr['precio_promo'], 2); ?>
                                </p>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn-detail"
                                        onclick="abrirDetallePromo(<?php echo $data; ?>)">
                                    <i class="bi bi-eye me-1"></i>Detalles
                                </button>
                                <button class="btn-cart <?php echo $stock <= 0 ? 'disabled' : ''; ?>"
                                        <?php echo $stock <= 0 ? 'disabled' : ''; ?>
                                        onclick="agregarCarrito(this,
                                            <?php echo $pr['id_producto']; ?>,
                                            <?php echo htmlspecialchars(json_encode($pr['producto_nombre'], JSON_UNESCAPED_UNICODE)); ?>,
                                            <?php echo $pr['precio_promo']; ?>,
                                            <?php echo htmlspecialchars(json_encode($pr['imagen'])); ?>)">
                                    <i class="bi bi-bag-plus"></i>
                                    <?php echo $stock <= 0 ? 'Sin stock' : 'Comprar'; ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php endif; ?>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════
     MODAL DETALLE PROMO
═══════════════════════════════════════════════════ -->
<div class="modal fade" id="modalPromo" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="mp_nombre">Oferta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-5 position-relative">
                        <img id="mp_img" src="" alt="" class="modal-img" style="height:100%; min-height:280px;">
                        <div id="mp_ribbon" class="discount-ribbon" style="font-size:1.3rem; top:.8rem;"></div>
                    </div>
                    <div class="col-md-7 p-4">
                        <p class="modal-cat" id="mp_cat"></p>
                        <h4 class="modal-title mb-1" id="mp_nombreBody"></h4>
                        <p style="font-size:.82rem; color:var(--muted); font-style:italic; margin-bottom:.8rem;" id="mp_titPromo"></p>
                        <p class="modal-desc mb-3" id="mp_desc"></p>

                        <!-- Precios -->
                        <div class="promo-price-block mb-3">
                            <div>
                                <div style="font-size:.7rem; color:var(--muted); text-transform:uppercase; letter-spacing:1px;">Precio normal</div>
                                <div style="font-family:'Barlow Condensed'; font-size:1.3rem; color:var(--muted); text-decoration:line-through;" id="mp_precioOrig"></div>
                            </div>
                            <div>
                                <div style="font-size:.7rem; color:var(--spray-red); text-transform:uppercase; letter-spacing:1px;">Precio oferta</div>
                                <div class="modal-price-big" style="color:var(--spray-red);" id="mp_precioPromo"></div>
                            </div>
                        </div>

                        <!-- Countdown -->
                        <div id="mp_countdown" class="promo-countdown mb-3"></div>

                        <!-- Stock -->
                        <div id="mp_stock" class="mb-3"></div>

                        <!-- Cantidad -->
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span style="font-family:'Satoshi'; font-size:.8rem; letter-spacing:1px; text-transform:uppercase; color:var(--muted);">Cantidad</span>
                            <div class="qty-control">
                                <button class="qty-btn" onclick="changeQtyPromo(-1)">−</button>
                                <input type="number" id="mp_qty" class="qty-input" value="1" min="1" max="99">
                                <button class="qty-btn" onclick="changeQtyPromo(1)">+</button>
                            </div>
                        </div>

                        <button id="mp_btnCart" class="btn-cart w-100 justify-content-center py-2"
                                style="font-size:.9rem; gap:.5rem; background:var(--spray-red);">
                            <i class="bi bi-bag-plus"></i> Agregar al carrito
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Toast -->
<div class="cart-toast" id="cartToast">
    <i class="bi bi-check-circle-fill"></i>
    <span id="toastMsg">¡Agregado al carrito!</span>
</div>

<!-- Floating Cart Button -->
<button class="floating-cart-btn" data-bs-toggle="offcanvas" data-bs-target="#cartOffcanvas" aria-controls="cartOffcanvas">
    <i class="bi bi-cart3"></i>
    <span class="floating-cart-badge" id="cartBadge" style="display:none;">0</span>
</button>

<!-- Cart Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="cartOffcanvas">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Tu Carrito</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body" id="cartItemsContainer">
        <p class="text-muted text-center py-5" id="cartEmptyMsg">Tu carrito está vacío</p>
    </div>
    <div class="offcanvas-footer" id="cartFooter" style="display:none;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold">Total</span>
            <span class="fw-bold" id="cartTotal">S/ 0.00</span>
        </div>
        <a href="../carrito/carrito.php" class="btn btn-dark w-100">Ver Carrito Completo</a>
    </div>
</div>

<?php include '../../include/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/promociones.js"></script>

</body>
</html>