<?php
$page_title   = "Nosotros — Estado Mental Graff Shop";
$active_page = "nosotros";

$base_path = '../../';
require_once '../../include/helpers.php';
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

<!-- HERO -->
<section class="about-hero-section">
    <div class="container-fluid px-xl-5">
        <div class="row about-hero-row align-items-center">
            <div class="col-lg-8 about-hero-logos-col">
                <div class="about-hero-logos">
                    <img src="../../assets/img/about/hero/estado2.webp" alt="Estado" class="about-hero-logo-estado">
                    <img src="../../assets/img/about/hero/logo2.webp" alt="Logo" class="about-hero-logo">
                    <img src="../../assets/img/about/hero/EM-Blanco.webp" alt="EM" class="about-hero-logo">
                </div>
            </div>
            <div class="col-lg-4 about-hero-copy-col">
                <div class="about-hero-copy">
                    <p class="about-hero-heading">
                        Our brand as a form of expression
                    </p>
                    <p class="about-hero-text">
                        El globo representa la escena global — el graffiti no tiene fronteras, no respeta idiomas ni ciudades ni muros. El EM es la firma de la marca, el tag que lo identifica todo: dos letras que concentran lo que somos. Y el lettering es la prueba visual de que Estado Mental existe como fuerza dentro de la cultura, no como observador de ella. Juntos forman lo que ves cuando ves la marca: una identidad construida desde adentro, con el mismo lenguaje que usamos en la calle.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- NUESTRO NOMBRE -->
<section class="about-section">
    <div class="container">
        <p class="about-eyebrow text-center">
            [ nuestro nombre ]
        </p>
        <p class="about-lead">
            Le pusimos <strong>Estado Mental</strong> porque el graffiti no es solo una técnica —
            es una disposición, una forma de ver el mundo. Antes de tomar el aerosol,
            ya pasaste por algo. <strong>Crear sin pedir permiso.</strong>
        </p>
        <div class="about-pair">
            <img src="../../assets/img/about/2.webp" alt="About 2">
            <img src="../../assets/img/about/7.webp" alt="About 7">
        </div>
    </div>
</section>

<!-- NUESTRA HISTORIA -->
<section class="about-section">
    <div class="container">
        <p class="about-eyebrow">
        [ nuestro historia ]
        </p>
        <blockquote class="about-quote">
            "Creada para los que ven una pared en blanco
            y piensan <strong>'ahí hay algo'</strong> —
            no los que buscan permiso."
        </blockquote>
        <div class="about-story">
            <p>
                Estado Mental Graff Shop nació de la frustración de no encontrar
                un espacio que realmente entendiera la escena local. Las tiendas
                que existían vendían materiales, pero no hablaban el mismo idioma.
            </p>
            <p>
                Armamos la tienda desde adentro del movimiento. Cada producto que
                vendemos es algo que nosotros mismos usaríamos.
                Somos parte de la escena, y eso cambia todo.
            </p>
        </div>
    </div>
</section>

<!-- GALERÍA DE FOTOS -->
<section class="about-gallery-section">
    <p class="about-eyebrow text-center">
        Galería de fotos
    </p>
    <?php
    $imgs = [
        1 => 'Fuck Cops',
        3 => 'Tagging',
        4 => 'Vandalism',
        5 => 'Mission At Night',
        6 => 'Merch'
    ];
    ?>
    <div class="about-gallery desktop-grid">
        <?php foreach ($imgs as $num => $title): ?>
            <div class="about-gallery-item" data-lightbox-item>
                <img src="../../assets/img/about/<?php echo $num; ?>.webp" alt="<?php echo $title; ?>" loading="lazy">
                <div class="about-gallery-overlay">
                    <span class="about-gallery-title"><?php echo $title; ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <?php
    $carrusel_slides = [];
    foreach ($imgs as $num => $title) {
        $carrusel_slides[] = '
            <div class="about-gallery-item" data-lightbox-item>
                <img src="../../assets/img/about/' . $num . '.webp" alt="' . $title . '" loading="lazy">
                <div class="about-gallery-overlay">
                    <span class="about-gallery-title">' . $title . '</span>
                </div>
            </div>';
    }
    renderCarruselMovil('aboutGaleriaCarousel', $carrusel_slides);
    ?>
</section>

<?php include '../../include/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
