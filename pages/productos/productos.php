<?php
// ============================================================
//  pages/productos/productos.php
// ============================================================
session_start();
require_once '../../db/conexion.php';

$pdo = getConexion();

// ── Leer categorías ──────────────────────────────────────
$categorias = $pdo->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();

// ── Filtro activo ────────────────────────────────────────
$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

// ── Consulta productos ───────────────────────────────────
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

// ── Cantidad en carrito (para badge) ────────────────────
$cant_carrito = !empty($_SESSION['carrito'])
    ? array_sum(array_column($_SESSION['carrito'], 'cantidad'))
    : 0;

$page_title    = "Productos — Estado Mental Graff Shop";
$current_page  = "productos";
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
</head>
<body>

<?php include '../../include/header.php'; ?>

<!-- ── PAGE HERO ─────────────────────────────────────── -->
<?php $hero_img = $base_path . 'assets/img/index/' . ['lgmedia04-graffiti-6907864.jpg','epartocle-graffiti-4209876.jpg','engin_akyurt-graffiti-3045445.jpg','jirikraus-graffiti-4902309.jpg'][array_rand(['lgmedia04-graffiti-6907864.jpg','epartocle-graffiti-4209876.jpg','engin_akyurt-graffiti-3045445.jpg','jirikraus-graffiti-4902309.jpg'])]; ?>
<section class="page-hero" style="--hero-bg-image: url('<?php echo $hero_img; ?>');">
    <div class="page-hero-bg"></div>
    <div class="page-hero-noise"></div>
    <div class="page-hero-gradient"></div>
    <div class="container page-hero-content">
        <p class="page-hero-label">// Catálogo Completo</p>
        <h1 class="page-hero-title">Nuestros<br>Productos</h1>
        <p class="page-hero-sub">
            Aerosoles, caps, markers y más. Todo lo que necesitas
            para llevar tu arte a otro nivel.
        </p>
        <!-- Breadcrumb -->
        <nav class="mt-3" aria-label="breadcrumb">
            <ol class="breadcrumb mb-0" style="background:transparent; padding:0;">
                <li class="breadcrumb-item">
                    <a href="../../index.php" style="color:var(--muted); font-size:.8rem;">Inicio</a>
                </li>
                <li class="breadcrumb-item active" style="color:var(--spray-red); font-size:.8rem;">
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
            <!-- Categorías -->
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

            <!-- Búsqueda -->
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

        <!-- Contador -->
        <p class="mb-4" style="color:var(--muted); font-size:.85rem;">
            <span id="productCount"><?php echo count($productos); ?></span>
            producto<?php echo count($productos) !== 1 ? 's' : ''; ?> encontrado<?php echo count($productos) !== 1 ? 's' : ''; ?>
        </p>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4" id="productGrid">
            <?php foreach ($productos as $p):
                $stock = (int)$p['stock'];
                if ($stock <= 0)           { $stock_class = 'out'; $stock_label = 'Sin stock'; }
                elseif ($stock <= 10)      { $stock_class = 'low'; $stock_label = "Últimas $stock"; }
                else                       { $stock_class = 'in';  $stock_label = 'Disponible'; }

                $desc_short = mb_strlen($p['descripcion']) > 80
                    ? mb_substr($p['descripcion'], 0, 80) . '...'
                    : $p['descripcion'];

                // Escapar para data-attributes JSON
                $data = htmlspecialchars(json_encode([
                    'id'          => $p['id'],
                    'nombre'      => $p['nombre'],
                    'categoria'   => $p['categoria'],
                    'precio'      => $p['precio'],
                    'imagen'      => $p['imagen'],
                    'descripcion' => $p['descripcion'],
                    'stock'       => $stock,
                ], JSON_UNESCAPED_UNICODE), ENT_QUOTES);
            ?>
            <div class="col product-item"
                 data-nombre="<?php echo strtolower(htmlspecialchars($p['nombre'])); ?>"
                 data-cat="<?php echo $p['id_categoria']; ?>">
                <div class="product-card">
                    <div class="product-img-wrap">
                        <img src="<?php echo htmlspecialchars($p['imagen']); ?>"
                             alt="<?php echo htmlspecialchars($p['nombre']); ?>"
                             loading="lazy">
                        <span class="stock-badge <?php echo $stock_class; ?>">
                            <?php echo $stock_label; ?>
                        </span>
                    </div>
                    <div class="product-body">
                        <p class="product-category"><?php echo htmlspecialchars($p['categoria']); ?></p>
                        <p class="product-name"><?php echo htmlspecialchars($p['nombre']); ?></p>
                        <p class="product-desc-short"><?php echo htmlspecialchars($desc_short); ?></p>
                        <div class="product-footer">
                            <div>
                                <p class="product-price">S/ <?php echo number_format($p['precio'], 2); ?></p>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn-detail"
                                        onclick="abrirDetalle(<?php echo $data; ?>)">
                                    <i class="bi bi-eye me-1"></i>Detalles
                                </button>
                                <button class="btn-cart <?php echo $stock <= 0 ? 'disabled' : ''; ?>"
                                        <?php echo $stock <= 0 ? 'disabled' : ''; ?>
                                        onclick="agregarCarrito(this,
                                            <?php echo $p['id']; ?>,
                                            <?php echo htmlspecialchars(json_encode($p['nombre'], JSON_UNESCAPED_UNICODE)); ?>,
                                            <?php echo $p['precio']; ?>,
                                            <?php echo htmlspecialchars(json_encode($p['imagen'])); ?>)">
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

        <!-- Sin resultados -->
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
                    <div class="col-md-7 p-4">
                        <p class="modal-cat" id="modalCat"></p>
                        <h4 class="modal-title mb-2" id="modalNombreBody"></h4>
                        <p class="modal-desc mb-3" id="modalDesc"></p>

                        <div class="d-flex align-items-end gap-3 mb-3">
                            <div>
                                <div style="font-size:.75rem; color:var(--muted); text-transform:uppercase; letter-spacing:1px; margin-bottom:2px;">Precio</div>
                                <div class="modal-price-big" id="modalPrecio">S/ 0.00</div>
                            </div>
                            <div id="modalStockWrap"></div>
                        </div>

                        <!-- Cantidad -->
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <span style="font-family:'Barlow Condensed'; font-size:.8rem; letter-spacing:1px; text-transform:uppercase; color:var(--muted);">Cantidad</span>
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


<?php include '../../include/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../assets/js/productos.js"></script>

</body>
</html>