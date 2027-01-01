<?php
// Consultas y utilidades compartidas

require_once __DIR__ . '/../db/conexion.php';

function heroBanner(string $base = ''): string {
    static $banners = ['ban1.webp', 'ban2.webp', 'ban3.webp', 'ban4.webp', 'ban5.webp', 'ban6.webp'];
    return $base . 'assets/img/productos/banners/' . $banners[array_rand($banners)];
}

function renderCarruselMovil(string $id, array $slides): void {
    $id = htmlspecialchars($id, ENT_QUOTES);
?>
<div id="<?php echo $id; ?>" class="auto-carousel mobile-carousel carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
    <div class="carousel-inner">
        <?php foreach ($slides as $i => $html): ?>
        <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?>"><?php echo $html; ?></div>
        <?php endforeach; ?>
    </div>
    <div class="carousel-indicators">
        <?php foreach ($slides as $i => $html): ?>
        <button type="button" data-bs-target="#<?php echo $id; ?>" data-bs-slide-to="<?php echo $i; ?>"
                class="<?php echo $i === 0 ? 'active' : ''; ?>" aria-label="Slide <?php echo $i + 1; ?>"></button>
        <?php endforeach; ?>
    </div>
</div>
<?php
}

function obtenerProductos(int $cat = 0, string $q = '', int $limite = 0): array {
    $sql = "SELECT p.*, c.nombre AS categoria, m.nombre AS marca
            FROM productos p
            JOIN categorias c ON p.id_categoria = c.id
            JOIN marca      m ON p.id_marca     = m.id
            WHERE p.activo = 1";
    $params = [];

    if ($cat > 0) {
        $sql .= " AND p.id_categoria = :cat";
        $params[':cat'] = $cat;
    }
    if ($q !== '') {
        $sql .= " AND (LOWER(p.nombre) LIKE :q OR LOWER(c.nombre) LIKE :q OR LOWER(m.nombre) LIKE :q)";
        $params[':q'] = '%' . mb_strtolower($q, 'UTF-8') . '%';
    }
    $sql .= " ORDER BY p.id ASC";
    if ($limite > 0) {
        $sql .= " LIMIT :limite";
        $params[':limite'] = $limite;
    }

    $stmt = getConexion()->prepare($sql);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->execute();
    return $stmt->fetchAll();
}

function obtenerPromociones(int $cat = 0): array {
    $sql = "SELECT pr.*,
                   p.nombre      AS producto_nombre,
                   p.descripcion AS producto_desc,
                   p.precio      AS precio_original,
                   p.imagen,
                   p.stock,
                   c.nombre      AS categoria,
                   m.nombre      AS marca
            FROM promociones pr
            JOIN productos  p ON pr.id_producto   = p.id
            JOIN categorias c ON p.id_categoria   = c.id
            JOIN marca      m ON p.id_marca       = m.id
            WHERE pr.activa = 1
              AND CURRENT_DATE BETWEEN pr.fecha_inicio AND pr.fecha_fin
              AND p.activo = 1";
    $params = [];

    if ($cat > 0) {
        $sql .= " AND p.id_categoria = :cat";
        $params[':cat'] = $cat;
    }
    $sql .= " ORDER BY pr.descuento_pct DESC";

    $stmt = getConexion()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}
