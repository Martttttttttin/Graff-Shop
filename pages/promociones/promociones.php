<?php
// ============================================================
//  pages/promociones/promociones.php
// ============================================================
session_start();
require_once '../../include/helpers.php';

$promociones = obtenerPromociones();
$categorias  = getConexion()->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();

$page_title   = "Ofertas — Estado Mental Graff Shop";
$active_page = "promociones";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="shortcut icon" href="../../assets/img/index/menu/logo.webp">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Fontshare Clash Display -->
    <link href="https://api.fontshare.com/v2/css?f[]=clash-display@400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/estilos.css">
</head>
<body>

<?php
$app_root     = realpath(__DIR__ . '/../..');
$doc_root     = realpath($_SERVER['DOCUMENT_ROOT']);
$rel          = ($app_root && $doc_root) ? trim(substr($app_root, strlen($doc_root)), '/\\') : '';
$base_depth   = $rel === '' ? 0 : count(explode(DIRECTORY_SEPARATOR, $rel));
$script_dir   = trim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$script_depth = $script_dir === '' ? 0 : count(preg_split('#[\\\\/]+#', $script_dir));
$base_path    = str_repeat('../', max(0, $script_depth - $base_depth));
?>
<?php include '../../include/header.php'; ?>

<!-- ── PAGE HERO ─────────────────────────────────────── -->
<?php $hero_img = heroBanner($base_path); ?>
<section class="page-hero" style="--hero-bg-image: url('<?php echo $hero_img; ?>');">
    <div class="page-hero-bg"></div>
    <div class="page-hero-noise"></div>
    <div class="page-hero-gradient"></div>
    <div class="container page-hero-content">
        <p class="page-hero-label">// Tiempo Limitado</p>
        <h1 class="page-hero-title">Ofertas &<br>Promociones</h1>
        <p class="page-hero-sub">
            Descuentos exclusivos en los mejores materiales. Corre, el tiempo corre
            igual que la pintura fresca.
        </p>
        <nav class="mt-3" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
                <li class="breadcrumb-item active">Ofertas</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ── FILTROS ────────────────────────────────────────── -->
<div class="filter-bar">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center gap-2" id="promoFilterBar">
            <a href="#" class="filter-btn active" data-cat="0">Todas</a>
            <?php foreach ($categorias as $c): ?>
                <a href="#" class="filter-btn" data-cat="<?php echo (int)$c['id']; ?>">
                    <i class="bi <?php echo htmlspecialchars($c['icono']); ?> me-1"></i>
                    <?php echo htmlspecialchars($c['nombre']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ── GRID PROMOCIONES ──────────────────────────────── -->
<section class="products-section">
    <div class="container">
        <p class="mb-4" style="color:var(--muted); font-size:.85rem;">
            <span id="promoCount"><?php echo count($promociones); ?></span> oferta<?php echo count($promociones) !== 1 ? 's' : ''; ?> disponible<?php echo count($promociones) !== 1 ? 's' : ''; ?>
        </p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4" id="promoGrid">
            <?php $modo = 'promo'; include '../productos/card-producto.php'; ?>
        </div>

        <div id="promoNoResults" class="no-results <?php echo empty($promociones) ? '' : 'd-none'; ?>">
            <i class="bi bi-tag-fill"></i>
            <p>No hay promociones activas en esta categoría.</p>
        </div>
    </div>
</section>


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

</body>
</html>