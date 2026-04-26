<?php
$page_title   = "Nosotros — Estado Mental Graff Shop";
$active_page = "nosotros";

$base_path = '../../';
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
</head>
<body>

<?php include '../../include/header.php'; ?>

<!-- HERO -->
<section style="position: relative; min-height: 80vh; display: flex; align-items: center; background: var(--ink-black);">
    <div class="container-fluid px-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div style="display: flex; align-items: center; gap: 2rem; margin-left: -2rem; padding-top: 22rem;">
                    <img src="../../assets/img/index/estado2.webp" alt="Estado" style="height: 180px; margin-top: -2rem;">
                    <img src="../../assets/img/index/logo2.webp" alt="Logo" style="height: 160px;">
                    <img src="../../assets/img/index/EM-Blanco.webp" alt="EM" style="height: 160px;">
                </div>
            </div>
            <div class="col-lg-4" style="padding-top: 10rem; margin-left: -16rem;">
<p style="font-family: 'Satoshi'; font-size: 2.4rem; font-weight: 700; letter-spacing: 4px; text-transform: uppercase; color: var(--accent); margin-bottom: 1rem;">
                    Our brand as a form of expression
                </p>
                <p style="font-family: 'Satoshi'; font-size: 1.1rem; line-height: 1.8; color: var(--smoke-white); text-align: justify; max-width: 900px;">
                    El globo representa la escena global — el graffiti no tiene fronteras, no respeta idiomas ni ciudades ni muros. El EM es la firma de la marca, el tag que lo identifica todo: dos letras que concentran lo que somos. Y el lettering es la prueba visual de que Estado Mental existe como fuerza dentro de la cultura, no como observador de ella. Juntos forman lo que ves cuando ves la marca: una identidad construida desde adentro, con el mismo lenguaje que usamos en la calle.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- NUESTRO NOMBRE -->
<section style="padding: 6rem 0; background: var(--smoke-white);">
    <div class="container">
        <p style="font-size: 0.75rem; letter-spacing: 4px; text-transform: uppercase; color: var(--muted); text-align: center; margin-bottom: 2rem;">
            [ nuestro nombre ]
        </p>
        <p style="max-width: 640px; margin: 0 auto; text-align: center; font-size: 1.1rem; line-height: 1.9; color: var(--ink-black);">
            Le pusimos <strong>Estado Mental</strong> porque el graffiti no es solo una técnica —
            es una disposición, una forma de ver el mundo. Antes de tomar el aerosol,
            ya pasaste por algo. <strong>Crear sin pedir permiso.</strong>
        </p>
        <div style="display: flex; justify-content: center; align-items: center; gap: 16rem; margin-top: 2rem; width: 100%;">
            <img src="../../assets/img/about/2.webp" alt="About 2" style="width: 65%; height: 550px; object-fit: cover;">
            <img src="../../assets/img/about/7.webp" alt="About 7" style="width: 40%; height: 550px; object-fit: cover;">
        </div>
    </div>
</section>

<!-- NUESTRA HISTORIA -->
<section style="padding: 6rem 0; background: var(--smoke-white);">
    <div class="container">
        <p style="font-size: 0.75rem; letter-spacing: 4px; text-transform: uppercase; color: var(--muted); margin-bottom: 2rem;">
        [ nuestro historia ]
        </p>
        <blockquote style="font-size: 1.5rem; font-style: italic; text-align: center; max-width: 700px; margin: 0 auto 3rem; color: var(--ink-black);">
            "Creada para los que ven una pared en blanco
            y piensan <strong>'ahí hay algo'</strong> —
            no los que buscan permiso."
        </blockquote>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; max-width: 800px; margin: 0 auto;">
            <p style="font-size: 1rem; line-height: 1.8; color: var(--ink-black);">
                Estado Mental Graff Shop nació de la frustración de no encontrar
                un espacio que realmente entendiera la escena local. Las tiendas
                que existían vendían materiales, pero no hablaban el mismo idioma.
            </p>
            <p style="font-size: 1rem; line-height: 1.8; color: var(--ink-black);">
                Armamos la tienda desde adentro del movimiento. Cada producto que
                vendemos es algo que nosotros mismos usaríamos. 
                Somos parte de la escena, y eso cambia todo.
            </p>
        </div>
</div>
</section>

<!-- GALERÍA DE FOTOS -->
<section style="padding: 4rem 2rem; background: var(--smoke-white);">
    <p style="font-size: 0.75rem; letter-spacing: 4px; text-transform: uppercase; color: var(--muted); text-align: center; margin-bottom: 2rem;">
        Galería de fotos
    </p>
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 2rem; max-width: 1400px; margin: 0 auto;">
        <?php
        $imgs = [
            1 => 'Fuck Cops',
            3 => 'Tagging',
            4 => 'Vandalism',
            5 => 'Mission At Night',
            6 => 'Merch'
        ];
        foreach ($imgs as $num => $title):
        ?>
            <div style="position: relative; overflow: hidden; cursor: pointer;">
                <img src="../../assets/img/about/<?php echo $num; ?>.webp" alt="<?php echo $title; ?>" style="width: 100%; height: 450px; object-fit: cover; transition: transform 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
                <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: flex-end; padding: 1rem; opacity: 0; transition: opacity 0.3s;" onmouseover="this.style.opacity='1'" onmouseout="this.style.opacity='0'">
                    <span style="color: #fff; font-weight: 700; font-size: 1.2rem;"><?php echo $title; ?></span>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- COMMUNITY CTA -->
<section style="padding: 6rem 2rem; text-align: center; background: var(--smoke-white);">
    <p style="font-size: 0.75rem; letter-spacing: 4px; text-transform: uppercase; color: var(--muted); margin-bottom: 1.5rem;">
    [ únete a la escena ]
    </p>
    <h2 style="font-size: clamp(2rem, 5vw, 4rem); font-weight: 700; text-transform: uppercase; margin-bottom: 1rem; color: var(--ink-black);">
        Sigue el <span style="color: var(--accent);">movimiento</span>
    </h2>
    <p style="max-width: 480px; margin: 0 auto 2rem; color: var(--muted);">
        Nuevos productos, drops exclusivos y lo que está pasando
        en la escena urbana local.
    </p>
    <a href="https://instagram.com" target="_blank" class="btn-hero-primary">
        <i class="bi bi-instagram"></i> @estadomentalgraff
    </a>
</section>

<?php include '../../include/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>