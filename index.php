<?php
require_once 'include/helpers.php';
$page_title = "Estado Mental Graff Shop";
$active_page = "inicio";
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <!-- Fontshare Clash Display -->
    <link href="https://api.fontshare.com/v2/css?f[]=clash-display@400,500,600,700&display=swap" rel="stylesheet">
    <link href="assets/css/estilos.css" rel="stylesheet">

</head>

<body id="inicio">

<?php include 'include/header.php'; ?>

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
                <p class="hero-eyebrow">// Spray · Caps · Cultura de calle</p>
                <h1 class="hero-title">
                    Lo que<br>
                    se mueve<br>
                    no se borra
                </h1>
                <p class="hero-sub">
                    Aerosoles, caps y herramientas profesionales para llevar tu arte
                    a cualquier muro. Equipo real para salir a pintar.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="pages/productos/productos.php" class="btn-hero-primary">
                        Ver Productos <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right preview-icon"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    <a href="#galeria" class="btn-hero-outline">
                        Galería
                    </a>
                </div>
            </div>
        </div>
    </div>

    <a href="#about" class="hero-scroll-hint">
        <span>DESCUBRE</span>
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
    </a>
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
        <div class="row about-row align-items-start g-4">

            <!-- Imágenes -->
            <div class="col-lg-5 about-images-col">
                <div class="about-img-grid">
                    <img src="assets/img/index/somos/Adek.webp" alt="Adek Graffiti">
                    <img src="assets/img/index/somos/3333.webp">
                </div>
            </div>

            <!-- Texto -->
            <div class="col-lg-7 about-text-col">
                <div class="about-copy">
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
                <div class="about-cta">
                    <a href="pages/nosotros/about.php" class="btn-ui">
                        Leer más <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right preview-icon"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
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

        <?php
        $gallery_images = [
            ['src' => 'assets/img/index/inspiracion/lgmedia04-graffiti-6907864.webp', 'alt' => 'Graffiti urbano', 'author' => 'lgmedia'],
            ['src' => 'assets/img/index/inspiracion/escarabay-amsterdam-2356536.webp', 'alt' => 'Amsterdam Street Art', 'author' => 'escarabay'],
            ['src' => 'assets/img/index/inspiracion/chrisboardoo-los-angeles-4906300.webp', 'alt' => 'Los Angeles Graffiti', 'author' => 'chrisboardoo'],
            ['src' => 'assets/img/index/inspiracion/engin_akyurt-graffiti-3045445.webp', 'alt' => 'Graffiti abstracto', 'author' => 'engin_akyurt'],
            ['src' => 'assets/img/index/inspiracion/epartocle-graffiti-4209876.webp',  'alt' => 'Arte urbano', 'author' => 'epartocle'],
            ['src' => 'assets/img/index/inspiracion/jirikraus-graffiti-4902309.webp', 'alt' => 'Mural colorido', 'author' => 'jirikraus'],
        ];
        ?>

        <div class="gallery-grid desktop-grid">
            <?php foreach ($gallery_images as $img): ?>
                <div class="gallery-item" data-lightbox-item>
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

        <?php
        $carrusel_slides = [];
        foreach ($gallery_images as $img) {
            $carrusel_slides[] = '
                <div class="gallery-item" data-lightbox-item>
                    <img src="' . $img['src'] . '" alt="' . $img['alt'] . '">
                    <div class="gallery-overlay">
                        <div class="gallery-info">
                            <span class="gallery-title">' . $img['alt'] . '</span>
                            <span class="gallery-author">@' . $img['author'] . '</span>
                        </div>
                    </div>
                </div>';
        }
        renderCarruselMovil('galeriaCarousel', $carrusel_slides);
        ?>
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
                <a href="pages/productos/productos.php" class="btn-ui">
                    Ver todo el catálogo <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-right preview-icon"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <?php
        $productos = obtenerProductos(0, '', 6);
        foreach ($productos as &$p) {
            $p['imagen'] = preg_replace('#^(\.\./)+#', '', $p['imagen']);
        }
        unset($p);

        $cols = 'row-cols-1 row-cols-sm-2 row-cols-lg-3';
        $link_href = 'pages/productos/productos.php';
        $link_text = 'Ver producto';
        $modo = 'destacados';
        ?>
        <div class="desktop-grid">
            <?php include 'pages/productos/card-producto.php'; ?>
        </div>

        <?php
        $carrusel_slides = [];
        foreach ($productos as $p) {
            $carrusel_slides[] = '
                <div class="product-card h-100">
                    <div class="product-img-wrap">
                        <img src="' . htmlspecialchars($p['imagen']) . '" alt="' . htmlspecialchars($p['nombre']) . '" loading="lazy">
                    </div>
                    <div class="product-body">
                        <p class="product-category">' . htmlspecialchars($p['categoria'] ?? '') . '</p>
                        <p class="product-name">' . htmlspecialchars($p['nombre']) . '</p>
                        <div class="product-footer">
                            <span class="product-price">S/ ' . number_format((float)$p['precio'], 2) . '</span>
                            <a href="pages/productos/detalle.php?id=' . (int)$p['id'] . '" class="btn-ui">Ver producto</a>
                        </div>
                    </div>
                </div>';
        }
        renderCarruselMovil('destacadosCarousel', $carrusel_slides);
        ?>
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
            <a href="pages/promociones/promociones.php" class="btn-hero-primary">
            Ver Ofertas <i class="bi bi-lightning-charge-fill ms-1"></i>
        </a>
    </div>
</section>


<!-- ═══════════════════════════════════════════════════════
     FOOTER
════════════════════════════════════════════════════════ -->
<?php include 'include/footer.php'; ?>

</body>
</html>
