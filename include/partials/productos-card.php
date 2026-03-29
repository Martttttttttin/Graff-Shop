<?php foreach ($productos as $p):
    $stock = (int)($p['stock'] ?? 0);
    if ($stock <= 0)           { $stock_class = 'out'; $stock_label = 'Sin stock'; }
    elseif ($stock <= 10)      { $stock_class = 'low'; $stock_label = "Últimas $stock"; }
    else                       { $stock_class = 'in';  $stock_label = 'Disponible'; }

    $desc_short = isset($p['descripcion']) && mb_strlen($p['descripcion']) > 80
        ? mb_substr($p['descripcion'], 0, 80) . '...'
        : ($p['descripcion'] ?? '');

    $data = htmlspecialchars(json_encode([
        'id'          => $p['id'],
        'nombre'      => $p['nombre'],
        'categoria'   => $p['categoria'] ?? $p['cat'] ?? '',
        'precio'      => $p['precio'],
        'imagen'      => $p['imagen'],
        'descripcion' => $p['descripcion'] ?? '',
        'stock'       => $stock,
    ], JSON_UNESCAPED_UNICODE), ENT_QUOTES);
?>
<div class="col product-item"
     data-nombre="<?php echo strtolower(htmlspecialchars($p['nombre'])); ?>"
     data-cat="<?php echo $p['id_categoria'] ?? ''; ?>">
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
            <p class="product-category"><?php echo htmlspecialchars($p['categoria'] ?? $p['cat'] ?? ''); ?></p>
            <p class="product-name"><?php echo htmlspecialchars($p['nombre']); ?></p>
            <?php if (!empty($desc_short)): ?>
            <p class="product-desc-short"><?php echo htmlspecialchars($desc_short); ?></p>
            <?php endif; ?>
            <div class="product-footer">
                <div>
                    <p class="product-price">S/ <?php echo number_format($p['precio'], 2); ?></p>
                </div>
                <div class="d-flex gap-2">
                    <?php if (isset($p['id'])): ?>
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
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
