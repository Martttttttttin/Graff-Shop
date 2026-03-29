<?php
$page_title = "Estado Mental Graff Shop";
$current_page = "inicio";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;600;700&family=Barlow+Condensed:wght@400;700;900&display=swap" rel="stylesheet">

    <link href="../assets/css/base.css" rel="stylesheet">
    <link href="../assets/css/index.css" rel="stylesheet">

</head>

<body id="inicio">

<!-- ═══════════════════════════════════════════════════════
     HEADER
════════════════════════════════════════════════════════ -->
<?php include '../include/header.php'; ?>


<!-- ═══════════════════════════════════════════════════════
     HERO
════════════════════════════════════════════════════════ -->
<section id="hero">
    <div class="hero-bg"></div>
    <div class="hero-noise"></div>
    <div class="hero-gradient"></div>

    <div class="container">
        <div class="row">
            <div class="col-lg-7 hero-content">
                <p class="hero-eyebrow">// Arte Urbano · Cultura Callejera</p>
                <h1 class="hero-title">
                    Estado<br>
                    <em>Mental</em><br>
                    Graff Shop
                </h1>
                <p class="hero-sub">
                    Tu espacio para el graffiti auténtico. Herramientas, aerosoles y cultura
                    urbana para artistas que no piden permiso.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="productos/productos.php" class="btn-hero-primary">
                        Ver Productos <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="#galeria" class="btn-hero-outline">
                        Galería
                    </a>
                </div>
                <div class="hero-stats">
                    <div>
                        <div class="stat-number">200+</div>
                        <div class="stat-label">Productos</div>
                    </div>
                    <div>
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Clientes</div>
                    </div>
                    <div>
                        <div class="stat-number">10+</div>
                        <div class="stat-label">Marcas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════
     MARQUEE
════════════════════════════════════════════════════════ -->
<div class="marquee-strip">
    <div class="marquee-inner">
        <?php
        $tags = ['Graffiti', 'Arte Urbano', 'Street Art', 'Aerosoles', 'Caps', 'Markers', 'Bocetos', 'Murales', 'Cultura Urbana', 'Tags', 'Wildstyle', 'Throw-ups'];
        $repeated = array_merge($tags, $tags);
        foreach ($repeated as $tag):
        ?>
            <span class="marquee-item">✦ <?php echo $tag; ?></span>
        <?php endforeach; ?>
    </div>
</div>


<!-- ═══════════════════════════════════════════════════════
     ACERCA DE
════════════════════════════════════════════════════════ -->
<section id="about">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Imágenes -->
            <div class="col-lg-5">
                <div class="about-img-grid">
                    <img src="../assets/img/index/estado mental 1.png" alt="Estado Mental">
                    <img src="../assets/img/index/Adek.jpeg" alt="Adek Graffiti">
                    <img src="../assets/img/index/3333.jpg">
                </div>
            </div>

            <!-- Texto -->
            <div class="col-lg-7">
                <p class="section-label">// Quiénes Somos</p>
                <h2 class="section-title">Más que una tienda,<br>un movimiento</h2>
                <div class="divider-red"></div>
                <p class="mb-4" style="color:var(--muted); line-height:1.8;">
                    Estado Mental Graff Shop nació de las calles y vive en ellas. 
                    Somos el punto de encuentro para artistas urbanos de todos los niveles: 
                    desde quien hace su primer tag hasta el muralista con años en la calle.
                </p>
                <p class="mb-4" style="color:var(--muted); line-height:1.8;">
                    Aquí encontrarás aerosoles, marcadores, caps y todo lo que necesitas 
                    para plasmar tu visión en cualquier superficie. La creatividad no tiene límites.
                </p>

                <div class="mt-4">
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-palette2"></i></div>
                        <div class="feature-text">
                            <h6>Materiales Pro</h6>
                            <p>Aerosoles, marcadores y caps de las mejores marcas del mundo.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-people"></i></div>
                        <div class="feature-text">
                            <h6>Comunidad Real</h6>
                            <p>Espacio para artistas, talleres y encuentros de la escena local.</p>
                        </div>
                    </div>
                    <div class="feature-item">
                        <div class="feature-icon"><i class="bi bi-truck"></i></div>
                        <div class="feature-text">
                            <h6>Envíos Nacionales</h6>
                            <p>Llevamos el arte a cualquier rincón del país.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════
     GALERÍA
════════════════════════════════════════════════════════ -->
<section id="galeria">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-6">
                <p class="section-label">// Inspiración</p>
                <h2 class="section-title">Arte en las<br>paredes</h2>
            </div>
            <div class="col-lg-6 d-flex align-items-end">
                <p class="section-subtitle">
                    Una muestra del universo visual que nos inspira. 
                    Graffiti, murales y arte urbano de la escena global.
                </p>
            </div>
        </div>

        <div class="gallery-grid">
            <?php
            $gallery_images = [
                ['src' => '../assets/img/index/lgmedia04-graffiti-6907864.jpg', 'alt' => 'Graffiti urbano', 'author' => 'lgmedia'],
                ['src' => '../assets/img/index/escarabay-amsterdam-2356536.jpg', 'alt' => 'Amsterdam Street Art', 'author' => 'escarabay'],
                ['src' => '../assets/img/index/chrisboardoo-los-angeles-4906300.jpg', 'alt' => 'Los Angeles Graffiti', 'author' => 'chrisboardoo'],
                ['src' => '../assets/img/index/engin_akyurt-graffiti-3045445.jpg', 'alt' => 'Graffiti abstracto', 'author' => 'engin_akyurt'],
                ['src' => '../assets/img/index/epartocle-graffiti-4209876.jpg',  'alt' => 'Arte urbano', 'author' => 'epartocle'],
                ['src' => '../assets/img/index/jirikraus-graffiti-4902309.jpg', 'alt' => 'Mural colorido', 'author' => 'jirikraus'],
            ];
            foreach ($gallery_images as $img):
            ?>
                <div class="gallery-item">
                    <img src="<?php echo $img['src']; ?>" alt="<?php echo $img['alt']; ?>">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <span class="gallery-title"><?php echo $img['alt']; ?></span>
                            <span class="gallery-author">@<?php echo $img['author']; ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════
     PRODUCTOS DESTACADOS
════════════════════════════════════════════════════════ -->
<section id="productos">
    <div class="container">
        <div class="row align-items-end mb-5">
            <div class="col-lg-7">
                <p class="section-label">// Lo Mejor de la Tienda</p>
                <h2 class="section-title">Productos<br>Destacados</h2>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="productos/productos.php" class="btn-hero-outline">
                    Ver todo el catálogo <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <?php
        $products = [
            ['img' => '../assets/img/productos/1m.jpg', 'cat' => 'Aerosoles', 'name' => 'Montana Black 400ml', 'price' => 'S/ 25.00'],
            ['img' => '../assets/img/productos/2m.jpg', 'cat' => 'Caps',      'name' => 'Pack Caps Variados',   'price' => 'S/ 18.00'],
            ['img' => '../assets/img/productos/3m.jpg', 'cat' => 'Markers',   'name' => 'Marker Uni Posca',      'price' => 'S/ 35.00'],
            ['img' => '../assets/img/productos/6m.jpg', 'cat' => 'Aerosoles', 'name' => 'Spray Molotow 600ml',  'price' => 'S/ 32.00'],
            ['img' => '../assets/img/productos/7m.jpg', 'cat' => 'Bocetos',   'name' => 'Sketchbook A4 Pro',    'price' => 'S/ 22.00'],
            ['img' => '../assets/img/productos/8m.png', 'cat' => 'Accesorios','name' => 'Guantes Nitrilo x10',  'price' => 'S/ 12.00'],
        ];
        ?>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            <?php foreach ($products as $p): ?>
            <div class="col">
                <div class="product-card h-100">
                    <div class="product-img-wrap">
                        <img src="<?php echo $p['img']; ?>" alt="<?php echo $p['name']; ?>">
                    </div>
                    <div class="product-body">
                        <p class="product-category"><?php echo $p['cat']; ?></p>
                        <p class="product-name"><?php echo $p['name']; ?></p>
                        <div class="product-footer">
                            <span class="product-price"><?php echo $p['price']; ?></span>
                            <a href="productos/productos.php" class="btn-product">
                                Ver más
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════
     CTA BANNER
════════════════════════════════════════════════════════ -->
<section id="cta" class="py-5">
    <div class="container text-center py-4">
        <p class="section-label justify-content-center d-flex">// Ofertas Especiales</p>
        <h2 class="section-title mb-3">¿Listo para pintar<br>el mundo?</h2>
        <p style="color:rgba(240,237,232,0.65); max-width:480px; margin:0 auto 2rem; line-height:1.7;">
            Revisa nuestras promociones exclusivas y consigue tus materiales al mejor precio.
            El arte no espera.
        </p>
        <a href="promociones/promociones.php" class="btn-hero-primary">
            Ver Ofertas <i class="bi bi-lightning-charge-fill ms-1"></i>
        </a>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════
     FOOTER
════════════════════════════════════════════════════════ -->
<?php include '../include/footer.php'; ?>

<script>
const AJAX_URL = '../ajax/carrito_handler.php';
function actualizarBadge(total) {
    const badge = document.getElementById('cartBadge');
    if (!badge) return;
    badge.textContent = total;
    badge.style.display = total > 0 ? 'flex' : 'none';
}
fetch(AJAX_URL + '?accion=obtener')
    .then(r => r.json())
    .then(res => { if (res.ok) actualizarBadge(res.cantidad); });
</script>

</body>
</html>
