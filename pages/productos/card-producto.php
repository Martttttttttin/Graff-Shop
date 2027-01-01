<?php

// Card reutilizable
// Modos: 'catalogo' | 'destacados' | 'promo'

$modo = $modo ?? 'catalogo';

$badgeStock = function(int $stock): void {
    if ($stock <= 0)      { $sc = 'out'; $sl = 'Sin stock'; }
    elseif ($stock <= 10) { $sc = 'low'; $sl = "Últimas $stock"; }
    else                  { $sc = 'in';  $sl = 'Disponible'; }
    echo '<span class="stock-badge ' . $sc . '">' . $sl . '</span>';
};

$botonesCard = function(int $id, string $nombre, float $precio, string $imagen, int $stock, string $detalleHref): void {
?>
    <div class="d-flex gap-2">
        <a href="<?php echo $detalleHref; ?>" class="btn-ui">
            <i class="fa-solid fa-eye me-1"></i>Detalles
        </a>
        <button class="btn-ui <?php echo $stock <= 0 ? 'disabled' : ''; ?>"
                <?php echo $stock <= 0 ? 'disabled' : ''; ?>
                onclick="agregarCarrito(this,
                    <?php echo $id; ?>,
                    <?php echo htmlspecialchars(json_encode($nombre, JSON_UNESCAPED_UNICODE)); ?>,
                    <?php echo $precio; ?>,
                    <?php echo htmlspecialchars(json_encode($imagen)); ?>)">
            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-cart preview-icon"><path d="m2.05 2.05 1.099-.028a1 1 0 0 1 1.008.815l2.69 14.347A1 1 0 0 0 7.83 18H18"/><path d="M4.563 5h16.435a1 1 0 0 1 .981 1.204l-1.026 6.226A2 2 0 0 1 18.962 14H6.25"/><circle cx="18" cy="20" r="2"/><circle cx="8" cy="20" r="2"/></svg>
            <?php echo $stock <= 0 ? 'Sin stock' : 'Comprar'; ?>
        </button>
    </div>
<?php
};

if ($modo === 'destacados'):
    $cols = $cols ?? 'row-cols-1 row-cols-sm-2 row-cols-lg-3';
    $link_href = $link_href ?? 'pages/productos/productos.php';
    $link_text = $link_text ?? 'Ver producto';
?>
<div class="row <?php echo $cols; ?> g-4">
    <?php foreach ($productos as $p): ?>
    <div class="col">
        <div class="product-card h-100">
            <div class="product-img-wrap">
                <img src="<?php echo htmlspecialchars($p['imagen']); ?>"
                     alt="<?php echo htmlspecialchars($p['nombre']); ?>"
                     loading="lazy">
            </div>
            <div class="product-body">
                <p class="product-category"><?php echo htmlspecialchars($p['categoria'] ?? ''); ?></p>
                <p class="product-name"><?php echo htmlspecialchars($p['nombre']); ?></p>
                <div class="product-footer">
                    <span class="product-price">S/ <?php echo number_format((float)$p['precio'], 2); ?></span>
                    <a href="<?php echo isset($p['id']) ? 'pages/productos/detalle.php?id=' . (int)$p['id'] : $link_href; ?>" class="btn-ui">
                        <?php echo $link_text; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php elseif ($modo === 'promo'): ?>
    <?php foreach ($promociones as $pr):
        $stock = (int)$pr['stock'];
        $precio_original = (float)$pr['precio_original'];
        $precio_promo    = (float)$pr['precio_promo'];
        $descuento       = $precio_original > 0
            ? (int)round((1 - $precio_promo / $precio_original) * 100)
            : (int)$pr['descuento_pct'];
    ?>
    <div class="col">
        <div class="product-card promo-card h-100">
            <div class="product-img-wrap">
                <img src="<?php echo htmlspecialchars($pr['imagen']); ?>"
                     alt="<?php echo htmlspecialchars($pr['producto_nombre']); ?>"
                     loading="lazy">
                <div class="discount-ribbon">−<?php echo $descuento; ?>%</div>
                <?php $badgeStock($stock); ?>
            </div>
            <div class="product-body">
                <p class="product-category"><?php echo htmlspecialchars($pr['categoria']); ?></p>
                <p class="product-name"><?php echo htmlspecialchars($pr['producto_nombre']); ?></p>
                <p class="product-desc-short promo-titulo"><?php echo htmlspecialchars($pr['titulo']); ?></p>
                <div class="product-footer">
                    <div>
                        <p class="price-original">S/ <?php echo number_format($precio_original, 2); ?></p>
                        <p class="product-price" style="color:var(--spray-red);">S/ <?php echo number_format($precio_promo, 2); ?></p>
                    </div>
                    <?php $botonesCard(
                        (int)$pr['id_producto'],
                        $pr['producto_nombre'],
                        $precio_promo,
                        $pr['imagen'],
                        $stock,
                        '../productos/detalle.php?id=' . (int)$pr['id_producto'] . '&promo=1'
                    ); ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>

<?php else:?>
    <?php foreach ($productos as $p):
        $stock = (int)($p['stock'] ?? 0);
    ?>
    <div class="col product-item"
         data-nombre="<?php echo strtolower(htmlspecialchars($p['nombre'])); ?>"
         data-cat="<?php echo $p['id_categoria'] ?? ''; ?>">
        <div class="product-card">
            <div class="product-img-wrap">
                <img src="<?php echo htmlspecialchars($p['imagen']); ?>"
                     alt="<?php echo htmlspecialchars($p['nombre']); ?>"
                     loading="lazy">
                <?php $badgeStock($stock); ?>
            </div>
            <div class="product-body">
                <p class="product-desc-short"><?php echo htmlspecialchars($p['nombre']); ?></p>
                <div class="product-footer">
                    <div>
                        <p class="product-price">S/ <?php echo number_format((float)$p['precio'], 2); ?></p>
                    </div>
                    <?php $botonesCard(
                        (int)$p['id'],
                        $p['nombre'],
                        (float)$p['precio'],
                        $p['imagen'],
                        $stock,
                        'detalle.php?id=' . (int)$p['id']
                    ); ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
<?php endif; ?>
