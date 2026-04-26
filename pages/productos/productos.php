<?php
// ============================================================
//  pages/productos/productos.php
// ============================================================
session_start();
require_once '../../db/conexion.php';

$pdo = getConexion();

$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();

$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

$sql = "SELECT p.*, c.nombre AS categoria
        FROM productos p
        JOIN categorias c ON p.id_categoria = c.id
        WHERE p.activo = 1";

$params = [];
if ($cat_id > 0) {
    $sql    .= " AND p.id_categoria = :cat";
    $params[':cat'] = $cat_id;
}
$sql .= " ORDER BY p.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$productos = $stmt->fetchAll();

$cant_carrito = !empty($_SESSION['carrito'])
    ? array_sum(array_column($_SESSION['carrito'], 'cantidad'))
    : 0;

$page_title  = "Productos — Estado Mental Graff Shop";
$active_page = "productos";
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
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@400,500,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/base.css">
    <link rel="stylesheet" href="../../assets/css/index.css">
    <link rel="stylesheet" href="../../assets/css/productos.css">
</head>
<body>

<?php include '../../include/header.php'; ?>

<!-- ── PAGE HERO ─────────────────────────────────────── -->
<?php $hero_img = $base_path . 'assets/img/index/' . ['lgmedia04-graffiti-6907864.webp','epartocle-graffiti-4209876.webp','engin_akyurt-graffiti-3045445.webp','jirikraus-graffiti-4902309.webp'][array_rand(['lgmedia04-graffiti-6907864.webp','epartocle-graffiti-4209876.webp','engin_akyurt-graffiti-3045445.webp','jirikraus-graffiti-4902309.webp'])]; ?>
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
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0; display:flex; align-items:center; gap:0.3rem;">
                <li class="breadcrumb-item" style="font-size:.8rem;">
                    <a href="../../index.php" style="color:var(--muted);">Inicio</a>
                </li>
                <li class="breadcrumb-item active" style="color:var(--accent); font-size:.8rem;">
                    Productos
                </li>
            </ol>
        </nav>
    </div>
</section>

<!-- ── FILTROS ────────────────────────────────────────── -->
<div class="filter-bar">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="productos.php"
               class="filter-btn <?php echo $cat_id === 0 ? 'active' : ''; ?>">
                Todos
            </a>
            <?php foreach ($categorias as $c): ?>
                <a href="productos.php?cat=<?php echo $c['id']; ?>"
                   class="filter-btn <?php echo $cat_id === (int)$c['id'] ? 'active' : ''; ?>">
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
            <?php include '../../include/partials/productos-card.php'; ?>
        </div>

        <div id="noResults" class="no-results d-none">
            <i class="bi bi-search"></i>
            <p>No se encontraron productos con ese nombre.</p>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════
     MODAL DETALLE
═══════════════════════════════════════════════════ -->
<div class="modal fade" id="modalDetalle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="modalNombre">Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-0">
                <div class="row g-0">
                    <!-- Imagen -->
                    <div class="col-md-5">
                        <img id="modalImg" src="" alt="" class="modal-img" style="height:100%; min-height:280px;">
                    </div>
                    <!-- Info -->
                    <div class="col-md-7 p-4" style="padding-top: 3rem !important;">
                        <!-- Detalles por línea -->
                        <div class="mb-3" style="display:grid; grid-template-columns:90px 1fr; gap:.6rem 1.2rem;">
                            <span style="font-family:'Satoshi'; font-size:.72rem; font-weight:700; letter-spacing:2px; text-transform:uppercase; color:var(--ink-black); padding-top:3px;">Detalles</span>
                            <div id="modalDesc" style="font-family:'Satoshi'; font-size:.88rem; color:var(--ink-black); line-height:2;"></div>
                        </div>

                        <div class="d-flex align-items-end gap-3 mb-3">
                            <div>
                                <div style="font-family:'Satoshi'; font-size:.75rem; color:var(--ink-black); text-transform:uppercase; letter-spacing:1px; margin-bottom:2px;">Precio</div>
                                <div class="modal-price-big" id="modalPrecio">S/ 0.00</div>
                            </div>
                            <div id="modalStockWrap"></div>
                        </div>

                        <!-- Cantidad -->
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span style="font-family:'Satoshi'; font-size:.8rem; letter-spacing:1px; text-transform:uppercase; color:var(--ink-black);">Cantidad</span>
                            <div class="qty-control">
                                <button class="qty-btn" onclick="changeQty(-1)">−</button>
                                <input type="number" id="modalQty" class="qty-input" value="1" min="1" max="99">
                                <button class="qty-btn" onclick="changeQty(1)">+</button>
                            </div>
                        </div>

                        <button id="modalBtnCart" class="btn-cart w-100 justify-content-center py-2"
                                style="font-size:.9rem; gap:.5rem;">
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
<script src="../../assets/js/productos.js"></script>

</body>
</html>