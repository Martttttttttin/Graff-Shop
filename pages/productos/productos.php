<?php
// ============================================================
//  pages/productos/productos.php
// ============================================================
session_start();
require_once '../../include/helpers.php';

$categorias = getConexion()->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
$cat_id     = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;
$productos  = obtenerProductos($cat_id);

$page_title  = "Productos — Estado Mental Graff Shop";
$active_page = "productos";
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
    <link href="https://api.fontshare.com/v2/css?f[]=clash-display@400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/estilos.css">
</head>
<body>

<?php include '../../include/header.php'; ?>

<!-- ── PAGE HERO ─────────────────────────────────────── -->
<?php $hero_img = heroBanner($base_path); ?>
<section class="page-hero" style="--hero-bg-image: url('<?php echo $hero_img; ?>');">
    <div class="page-hero-bg"></div>
    <div class="page-hero-noise"></div>
    <div class="container page-hero-content">
        <p class="page-hero-label">// Catálogo Completo</p>
        <h1 class="page-hero-title">Nuestros<br>Productos</h1>
        <p class="page-hero-sub">
            Aerosoles, caps, markers y más. Todo lo que necesitas
            para llevar tu arte a otro nivel.
        </p>
        <nav class="mt-3" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
                <li class="breadcrumb-item active">Productos</li>
            </ol>
        </nav>
    </div>
</section>

<!-- ── FILTROS ────────────────────────────────────────── -->
<div class="filter-bar">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center gap-2" id="filterBar">
            <a href="productos.php"
               class="filter-btn <?php echo $cat_id === 0 ? 'active' : ''; ?>"
               data-cat="0">
                Todos
            </a>
            <?php foreach ($categorias as $c): ?>
                <a href="productos.php?cat=<?php echo $c['id']; ?>"
                   class="filter-btn <?php echo $cat_id === (int)$c['id'] ? 'active' : ''; ?>"
                   data-cat="<?php echo (int)$c['id']; ?>">
                    <i class="bi <?php echo htmlspecialchars($c['icono']); ?> me-1"></i>
                    <?php echo htmlspecialchars($c['nombre']); ?>
                </a>
            <?php endforeach; ?>
            <div class="ms-auto search-wrap">
                <i class="bi bi-search"></i>
                <input type="text" id="searchInput" class="search-input"
                       placeholder="Buscar producto...">
            </div>
        </div>
    </div>
</div>

<!-- ── GRID ───────────────────────────────────────────── -->
<section class="products-section">
    <div class="container">
        <p class="mb-4" style="color:var(--muted); font-size:.85rem;">
            <span id="productCount"><?php echo count($productos); ?></span>
            producto<?php echo count($productos) !== 1 ? 's' : ''; ?> encontrado<?php echo count($productos) !== 1 ? 's' : ''; ?>
        </p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4" id="productGrid">
            <?php $modo = 'catalogo'; include 'card-producto.php'; ?>
        </div>

        <div id="noResults" class="no-results d-none">
            <i class="bi bi-search"></i>
            <p>No se encontraron productos con ese nombre.</p>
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