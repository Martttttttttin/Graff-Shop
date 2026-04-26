<?php
$cols = $cols ?? 'row-cols-1 row-cols-sm-2 row-cols-lg-3';
$show_link = $show_link ?? true;
$link_text = $link_text ?? 'Ver más';
$link_href = $link_href ?? 'productos/productos.php';
?>
<div class="row <?php echo $cols; ?> g-4">
    <?php foreach ($productos as $p): ?>
    <div class="col">
        <div class="product-card h-100">
            <div class="product-img-wrap">
                <img src="<?php echo htmlspecialchars($p['imagen']); ?>" alt="<?php echo htmlspecialchars($p['nombre']); ?>">
            </div>
            <div class="product-body">
                <p class="product-category"><?php echo htmlspecialchars($p['categoria'] ?? $p['cat'] ?? ''); ?></p>
                <p class="product-name"><?php echo htmlspecialchars($p['nombre']); ?></p>
                <div class="product-footer">
                    <span class="product-price"><?php echo $p['precio_formato'] ?? 'S/ ' . number_format($p['precio'], 2); ?></span>
                    <?php if ($show_link): ?>
                    <a href="<?php echo $link_href; ?>" class="btn-hero-outline">
                        <?php echo $link_text; ?>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
