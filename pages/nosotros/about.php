<?php
$page_title   = "Nosotros — Estado Mental Graff Shop";
$current_page = "nosotros";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="shortcut icon" href="../../assets/img/index/estadolcon.webp">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Barlow+Condensed:wght@300;400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/index.css">
    </head>
<body>
 
<?php include '../../include/header.php'; ?>
 
 
<!-- ════════════════════════════════════
     HERO
════════════════════════════════════ -->
<section class="about-hero">
    <img src="../../assets/img/index/lgmedia04-graffiti-6907864.webp"
         alt="Estado Mental Graff Shop">
    <div class="about-hero-overlay"></div>
    <div class="about-hero-text">
        <h1>Estado<br><em>Mental</em></h1>
        <div class="about-hero-location">
            <span>Arte Urbano</span>
            <span class="dot"></span>
            <span>Lima, Perú</span>
            <span class="dot"></span>
            <span>Cultura Callejera</span>
        </div>
    </div>
</section>
 
 
<!-- ════════════════════════════════════
     NUESTRO NOMBRE
════════════════════════════════════ -->
<section class="section-name">
    <div class="container">
        <div class="reveal">
            <p class="label-bracket">[&nbsp;&nbsp;&nbsp;nuestro nombre&nbsp;&nbsp;&nbsp;]</p>
            <div class="divider-thin mb-5"></div>
            <p class="name-text">
                Le pusimos <strong>Estado Mental</strong> porque el graffiti no es solo una técnica —
                es una disposición, una forma de ver el mundo. Antes de tomar el aerosol,
                ya pasaste por algo. Una idea que no te deja dormir,
                una pared que llevas semanas observando, ese momento exacto en que
                dejas de pensar y simplemente <strong>actúas</strong>.
                <br><br>
                No importa si eres principiante o llevas años en la calle.
                El estado mental es el mismo: <strong>crear sin pedir permiso</strong>.
            </p>
        </div>
    </div>
</section>
 
 
<!-- ════════════════════════════════════
     IMAGEN GRANDE CON TEXTO SUPERPUESTO
════════════════════════════════════ -->
<section class="section-big-img">
    <img src="../../assets/img/index/samueles-graffiti-1036875.webp"
         alt="Arte urbano Lima">
    <div class="big-img-overlay">
        <p class="big-img-tagline">Una expresión moderna</p>
        <p class="big-img-main">De la calle</p>
        <p class="big-img-sub">Lima, Perú</p>
    </div>
</section>
 
 
<!-- ════════════════════════════════════
     STRIP SCROLL DE IMÁGENES
════════════════════════════════════ -->
<section class="strip-scroll">
    <div class="strip-track" id="stripTrack">
        <?php
        $strip_imgs = [
            ['src' => '../../assets/img/index/Adek.webp',                          'alt' => 'Adek graffiti'],
            ['src' => '../../assets/img/index/hreisho-graph-2655248.webp',         'alt' => 'Graffiti urbano'],
            ['src' => '../../assets/img/index/engin_akyurt-graffiti-3045445.webp', 'alt' => 'Arte callejero'],
            ['src' => '../../assets/img/index/jirikraus-graffiti-4902309.webp',    'alt' => 'Mural'],
            ['src' => '../../assets/img/index/epartocle-graffiti-4209876.webp',    'alt' => 'Graffiti'],
            ['src' => '../../assets/img/index/escarabay-amsterdam-2356536.webp',   'alt' => 'Amsterdam graffiti'],
            ['src' => '../../assets/img/index/3333.webp',                          'alt' => 'Arte urbano'],
            ['src' => '../../assets/img/index/chrisboardoo-los-angeles-4906300.webp', 'alt' => 'Los Angeles'],
        ];
        foreach ($strip_imgs as $img): ?>
            <div class="strip-item">
                <img src="<?php echo $img['src']; ?>"
                     alt="<?php echo $img['alt']; ?>"
                     loading="lazy">
            </div>
        <?php endforeach; ?>
    </div>
    <p class="strip-label">arrastra para explorar</p>
</section>
 
 
<!-- ════════════════════════════════════
     NUESTRA HISTORIA
════════════════════════════════════ -->
<section class="section-story">
    <div class="container">
        <div class="reveal">
            <p class="label-bracket mb-4">(&nbsp;&nbsp;&nbsp;nuestra historia&nbsp;&nbsp;&nbsp;)</p>
            <blockquote class="story-quote">
                Creada para los que ven una pared en blanco
                y piensan <strong>"ahí hay algo"</strong> —
                no los que buscan permiso para hacerlo.
            </blockquote>
        </div>
        <div class="story-body reveal">
            <p>
                Estado Mental Graff Shop nació de la frustración de no encontrar
                un espacio que realmente entendiera la escena local. Las tiendas
                que existían vendían materiales, pero no hablaban el mismo idioma.
                No entendían qué mueve a alguien a salir a las 3am a pintar.
            </p>
            <p>
                Armamos la tienda desde adentro del movimiento. Cada producto que
                vendemos es algo que nosotros mismos usaríamos. Cada marca que
                elegimos tiene algo que decir. No somos intermediarios —
                somos parte de la escena, y eso cambia todo.
            </p>
        </div>
    </div>
</section>
 
 
<!-- ════════════════════════════════════
     SPLIT: IMAGEN + TEXTO (1)
════════════════════════════════════ -->
<div class="section-split reveal">
    <div class="split-img">
        <img src="../../assets/img/index/estado.webp" alt="Estado Mental">
    </div>
    <div class="split-text">
        <p class="split-eyebrow">// Lo que ofrecemos</p>
        <h2 class="split-title">Materiales<br>que hablan</h2>
        <p class="split-desc">
            Aerosoles, caps, markers y todo lo que necesitas para
            plasmar tu visión. Trabajamos solo con marcas que
            conocemos y en las que confiamos. Sin relleno, sin ruido.
        </p>
    </div>
</div>
 
 
<!-- ════════════════════════════════════
     FULLWIDTH IMG + QUOTE
════════════════════════════════════ -->
<section class="section-full-img">
    <img src="../../assets/img/index/epartocle-graffiti-4209876.webp"
         alt="Graffiti quote">
    <div class="full-img-content">
        <blockquote>
            El arte urbano no necesita galería. La ciudad entera es el lienzo.
        </blockquote>
    </div>
</section>
 
 
<!-- ════════════════════════════════════
     SPLIT: TEXTO + IMAGEN (2) — invertido
════════════════════════════════════ -->
<div class="section-split reveal">
    <div class="split-text">
        <p class="split-eyebrow">// Comunidad real</p>
        <h2 class="split-title">No somos<br>solo una tienda</h2>
        <p class="split-desc">
            Somos el punto de encuentro. Acá se juntan principiantes
            que dan su primer tag y veteranos con años de paredes.
            Todos con el mismo estado mental.
        </p>
    </div>
    <div class="split-img">
        <img src="../../assets/img/index/jirikraus-graffiti-4902309.webp"
             alt="Comunidad graffiti">
    </div>
</div>
 
<!-- ════════════════════════════════════
     COMMUNITY CTA
════════════════════════════════════ -->
<section class="section-community reveal">
    <p class="community-label">únete a la escena</p>
    <h2 class="community-title">Sigue el<br><span>movimiento</span></h2>
    <p class="community-sub">
        Nuevos productos, drops exclusivos y lo que está pasando
        en la escena urbana local. Todo en Instagram.
    </p>
    <a href="https://instagram.com" target="_blank" class="btn-community">
        <i class="bi bi-instagram"></i> @estadomentalgraff
    </a>
</section>
 
 
<?php include '../../include/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// ── Scroll reveal ─────────────────────────────────────
const reveals = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (e.isIntersecting) {
            e.target.classList.add('visible');
            observer.unobserve(e.target);
        }
    });
}, { threshold: 0.12 });
reveals.forEach(r => observer.observe(r));
 
// ── Drag to scroll strip ──────────────────────────────
const track = document.getElementById('stripTrack');
let isDown = false, startX, scrollLeft;
 
track.addEventListener('mousedown', e => {
    isDown = true;
    startX = e.pageX - track.offsetLeft;
    scrollLeft = track.scrollLeft;
    track.style.userSelect = 'none';
});
track.addEventListener('mouseleave', () => { isDown = false; });
track.addEventListener('mouseup',    () => { isDown = false; });
track.addEventListener('mousemove',  e => {
    if (!isDown) return;
    e.preventDefault();
    const x = e.pageX - track.offsetLeft;
    track.scrollLeft = scrollLeft - (x - startX) * 1.4;
});
 
// Touch support
track.addEventListener('touchstart', e => {
    startX = e.touches[0].pageX - track.offsetLeft;
    scrollLeft = track.scrollLeft;
});
track.addEventListener('touchmove', e => {
    const x = e.touches[0].pageX - track.offsetLeft;
    track.scrollLeft = scrollLeft - (x - startX) * 1.4;
});
</script>
 
</body>
</html>