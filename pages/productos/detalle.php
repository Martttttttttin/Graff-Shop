<?php

session_start();
require_once '../../include/helpers.php';

$pdo = getConexion();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$esPromo = !empty($_GET['promo']);

$stmt = $pdo->prepare(
    "SELECT p.*, c.nombre AS categoria, m.nombre AS marca
     FROM productos p
     JOIN categorias c ON p.id_categoria = c.id
     JOIN marca      m ON p.id_marca     = m.id
     WHERE p.id = :id AND p.activo = 1"
);
$stmt->execute([':id' => $id]);
$p = $stmt->fetch();

if (!$p) {
    header('Location: productos.php');
    exit;
}

$promo = null;
if ($esPromo) {
    $sp = $pdo->prepare(
        "SELECT * FROM promociones
         WHERE id_producto = :id AND activa = 1
           AND CURRENT_DATE BETWEEN fecha_inicio AND fecha_fin
         ORDER BY descuento_pct DESC LIMIT 1"
    );
    $sp->execute([':id' => $id]);
    $promo = $sp->fetch() ?: null;
}

$precio = $promo ? (float)$promo['precio_promo'] : (float)$p['precio'];
$stock  = (int)$p['stock'];
if ($stock <= 0)      { $stock_class = 'out'; $stock_label = 'Sin stock'; }
elseif ($stock <= 10) { $stock_class = 'low'; $stock_label = "Últimas $stock unidades"; }
else                  { $stock_class = 'in';  $stock_label = 'Disponible'; }

$img_rel = preg_replace('#^(\.\./)+#', '', $p['imagen']);
$img_url = '../../' . $img_rel;

$sr = $pdo->prepare(
    "SELECT p.*, c.nombre AS categoria
     FROM productos p
     JOIN categorias c ON p.id_categoria = c.id
     WHERE p.activo = 1 AND p.id <> :id
     ORDER BY (p.id_categoria = :cat) DESC, p.id ASC"
);
$sr->execute([':id' => $id, ':cat' => $p['id_categoria']]);
$slides = array_chunk($sr->fetchAll(), 3);

$hero_img = heroBanner('../../');

$page_title  = htmlspecialchars($p['nombre']) . ' — Estado Mental Graff Shop';
$active_page = $promo ? 'promociones' : 'productos';
$base_path   = '../../';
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

<section class="page-hero detail-hero" style="min-height:auto; padding:6.5rem 0 2.5rem; --hero-bg-image: url('<?php echo $hero_img; ?>');">
    <div class="page-hero-bg"></div>
    <div class="page-hero-gradient"></div>
    <div class="container page-hero-content">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
                <li class="breadcrumb-item"><a href="<?php echo $promo ? '../promociones/promociones.php' : 'productos.php'; ?>"><?php echo $promo ? 'Ofertas' : 'Productos'; ?></a></li>
                <li class="breadcrumb-item active"><?php echo htmlspecialchars($p['nombre']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<section class="detail-section">
    <div class="container">
        <div class="detail-layout row g-4">
            <div class="col-12 detail-head">
                <div class="detail-meta">
                    <span class="detail-meta-item"><i class="fa-solid fa-tag"></i> <?php echo htmlspecialchars($p['categoria']); ?></span>
                    <span class="detail-meta-sep"></span>
                    <span class="detail-meta-item"><i class="fa-solid fa-certificate"></i> <?php echo htmlspecialchars($p['marca']); ?></span>
                </div>
                <h1 class="detail-title"><?php echo htmlspecialchars($p['nombre']); ?></h1>
            </div>

            <div class="col-lg-6 detail-media">
                <div class="detail-img-wrap">
                    <img src="<?php echo htmlspecialchars($img_url); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
                    <?php if ($promo): ?>
                        <div class="discount-ribbon" style="font-size:1.3rem;">−<?php echo (int)$promo['descuento_pct']; ?>%</div>
                    <?php endif; ?>
                    <span class="stock-badge <?php echo $stock_class; ?>"><?php echo $stock_label; ?></span>
                </div>
            </div>

            <div class="col-lg-6 detail-info">
                <div class="detail-info-card collapsed" id="detailDescCard">
                    <button class="detail-info-heading" type="button" id="detailDescToggle" aria-expanded="false" aria-controls="detailDescBody">
                        <span class="detail-info-heading-left">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>Descripción del producto</span>
                        </span>
                        <i class="fa-solid fa-chevron-down detail-info-chevron"></i>
                    </button>
                    <ul class="detail-features" id="detailDescBody">
                        <?php
                        $iconoLinea = function(string $texto): string {
                            $t = mb_strtolower($texto);
                            if (str_contains($t, 'contenido') || str_contains($t, ' ml') || str_contains($t, 'hojas') || str_contains($t, ' mm')) return 'fa-solid fa-ruler';
                            if (str_contains($t, 'compatib') || str_contains($t, 'caps') || str_contains($t, 'válvul')) return 'fa-solid fa-puzzle-piece';
                            if (str_contains($t, 'rendimiento') || str_contains($t, 'cobertura') || str_contains($t, 'seca')) return 'fa-solid fa-bolt';
                            if (str_contains($t, 'protecci') || str_contains($t, 'seguridad') || str_contains($t, 'mascarilla')) return 'fa-solid fa-shield-halved';
                            if (str_contains($t, 'ideal') || str_contains($t, 'perfecto') || str_contains($t, 'recomend')) return 'fa-solid fa-star';
                            return 'fa-solid fa-check';
                        };
                        $lineas = array_filter(array_map('trim', preg_split('/(?<=\.)\s+/', $p['descripcion'] ?? '')));
                        foreach ($lineas as $linea):
                        ?>
                        <li>
                            <span class="detail-feature-icon"><i class="<?php echo $iconoLinea($linea); ?>"></i></span>
                            <span><?php echo htmlspecialchars($linea); ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="detail-actions">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="detail-label">Cantidad</span>
                        <div class="qty-control">
                            <button class="qty-btn" type="button" onclick="changeDetalleQty(-1)" aria-label="Restar"><i class="fa-solid fa-minus"></i></button>
                            <input type="number" id="detalleQty" class="qty-input" value="1" min="1" max="99">
                            <button class="qty-btn" type="button" onclick="changeDetalleQty(1)" aria-label="Sumar"><i class="fa-solid fa-plus"></i></button>
                        </div>
                    </div>

                    <div class="detail-price-block">
                        <?php if ($promo): ?>
                            <span class="detail-price-old">S/ <?php echo number_format((float)$p['precio'], 2); ?></span>
                        <?php endif; ?>
                        <span class="detail-price" <?php echo $promo ? 'style="color:var(--spray-red);"' : ''; ?>>
                            S/ <?php echo number_format($precio, 2); ?>
                        </span>
                    </div>

                    <button id="detalleBtnCart" class="btn-ui detail-add-btn <?php echo $stock <= 0 ? 'disabled' : ''; ?>"
                            <?php echo $stock <= 0 ? 'disabled' : ''; ?>
                            onclick="agregarCarrito(this,
                                <?php echo (int)$p['id']; ?>,
                                <?php echo htmlspecialchars(json_encode($p['nombre'], JSON_UNESCAPED_UNICODE)); ?>,
                                <?php echo $precio; ?>,
                                <?php echo htmlspecialchars(json_encode($img_rel, JSON_UNESCAPED_UNICODE)); ?>,
                                parseInt(document.getElementById('detalleQty').value) || 1)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart preview-icon"><path d="m2.05 2.05 1.099-.028a1 1 0 0 1 1.008.815l2.69 14.347A1 1 0 0 0 7.83 18H18"/><path d="M4.563 5h16.435a1 1 0 0 1 .981 1.204l-1.026 6.226A2 2 0 0 1 18.962 14H6.25"/><circle cx="18" cy="20" r="2"/><circle cx="8" cy="20" r="2"/></svg>
                        <?php echo $stock <= 0 ? 'Sin stock' : 'Agregar al carrito'; ?>
                    </button>

                    <p class="detail-safe-note"><i class="fa-solid fa-shield-halved"></i> Compra segura. Te contactaremos para coordinar el pago y envío.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($slides)): ?>
<section class="related-section">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <p class="section-label" style="color:var(--muted);">// También te puede gustar</p>
                <h2 class="section-title" style="color:var(--ink-black);">Productos que podrían<br>interesarte</h2>
            </div>
        </div>

        <div id="relatedCarousel" class="auto-carousel carousel slide" data-bs-ride="carousel" data-bs-interval="3000" data-bs-pause="hover">
            <div class="carousel-inner">
                <?php foreach ($slides as $i => $slide): ?>
                <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>">
                    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                        <?php foreach ($slide as $r):
                            $r_img = '../../' . preg_replace('#^(\.\./)+#', '', $r['imagen']);
                            $r_stock = (int)$r['stock'];
                        ?>
                        <div class="col">
                            <div class="product-card h-100">
                                <div class="product-img-wrap">
                                    <img src="<?php echo htmlspecialchars($r_img); ?>" alt="<?php echo htmlspecialchars($r['nombre']); ?>" loading="lazy">
                                </div>
                                <div class="product-body">
                                    <p class="product-category"><?php echo htmlspecialchars($r['categoria']); ?></p>
                                    <p class="product-name"><?php echo htmlspecialchars($r['nombre']); ?></p>
                                    <div class="product-footer">
                                        <span class="product-price">S/ <?php echo number_format((float)$r['precio'], 2); ?></span>
                                        <a href="detalle.php?id=<?php echo (int)$r['id']; ?>" class="btn-ui">Ver producto</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="carousel-indicators">
                <?php foreach ($slides as $i => $slide): ?>
                <button type="button" data-bs-target="#relatedCarousel" data-bs-slide-to="<?php echo $i; ?>"
                        class="<?php echo $i === 0 ? 'active' : ''; ?>"
                        <?php echo $i === 0 ? 'aria-current="true"' : ''; ?>
                        aria-label="Slide <?php echo $i + 1; ?>"></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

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
