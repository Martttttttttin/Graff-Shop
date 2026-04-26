<?php
if (!isset($base_path)) {
    $script_dir = dirname($_SERVER['SCRIPT_NAME']);
    $depth = substr_count($script_dir, '/') - 1;
    $base_path = str_repeat('../', max(0, $depth));
}
if (!isset($assets_path)) {
    $assets_path = $base_path . 'assets/';
}
if (!isset($pages_path)) {
    $pages_path = $base_path . 'pages/';
}
?>
<footer class="site-footer">
    <div class="footer-top">
        <div class="container">
            <div class="row g-5">

                <!-- Logo -->
                <div class="col-12 col-lg-1">
                    <img src="<?php echo $assets_path; ?>img/index/logo2.webp" alt="Estado Mental" class="footer-brand-img">
                </div>

                <!-- Marca -->
                <div class="col-lg-3">
                    <div class="footer-cols-inner">
                        <div class="footer-brand-name">Estado <span>Mental</span></div>
                        <p class="footer-desc">
                            Tu tienda de graffiti y arte urbano. Materiales profesionales, 
                            cultura auténtica y comunidad real.
                        </p>
                    </div>
                </div>

                <!-- Navegación -->
                <div class="col-6 col-lg-2">
                    <div class="footer-cols-inner">
                        <p class="footer-heading">Tienda</p>
                        <ul class="footer-links">
                            <li><span class="footer-link-item"><a href="<?php echo $pages_path; ?>productos/productos.php">Todos los productos</a></span></li>
                            <li><span class="footer-link-item"><a href="<?php echo $pages_path; ?>promociones/promociones.php">Ofertas</a></span></li>
                            <li><span class="footer-link-item"><a href="<?php echo $base_path; ?>index.php#productos">Novedades</a></span></li>
                            <li><span class="footer-link-item"><a href="<?php echo $base_path; ?>index.php#productos">Marcas</a></span></li>
                        </ul>
                    </div>
                </div>

                <!-- Info -->
                <div class="col-6 col-lg-2">
                    <div class="footer-cols-inner">
                        <p class="footer-heading">Información</p>
                        <ul class="footer-links">
                            <li><span class="footer-link-item"><a href="<?php echo $base_path; ?>index.php#about">Nosotros</a></span></li>
                            <li><span class="footer-link-item"><a href="#">Envíos</a></span></li>
                            <li><span class="footer-link-item"><a href="#">Devoluciones</a></span></li>
                            <li><span class="footer-link-item"><a href="#">Contacto</a></span></li>
                        </ul>
                    </div>
                </div>

                <!-- Contacto -->
                <div class="col-lg-4">
                    <div class="footer-cols-inner">
                        <p class="footer-heading">Contacto</p>
                        <ul class="footer-links">
                            <li>
                                <i class="bi bi-geo-alt me-2" style="color:var(--spray-red)"></i>
                                Lima, Perú
                            </li>
                            <li>
                                <i class="bi bi-telephone me-2" style="color:var(--spray-red)"></i>
                                +51 999 000 000
                            </li>
                            <li>
                                <i class="bi bi-envelope me-2" style="color:var(--spray-red)"></i>
                                info@estadomentalgraff.com
                            </li>
                            <li>
                                <i class="bi bi-clock me-2" style="color:var(--spray-red)"></i>
                                Lun – Sáb: 10am – 7pm
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center w-100">
                <span>
                    &copy; <?php echo date('Y'); ?> Estado Mental Graff Shop. Todos los derechos reservados.
                </span>
                <div class="footer-social">
                    <a href="#" class="social-btn"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-btn"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-btn"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="social-btn"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>


<!-- Botón volver arriba -->
<button id="backTop" onclick="window.scrollTo({top:0, behavior:'smooth'})">
    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
        <path d="m18 15-6-6-6 6"/>
    </svg>
</button>


<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?php echo $assets_path; ?>js/index.js"></script>

</body>
</html>
