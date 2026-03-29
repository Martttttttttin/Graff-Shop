<?php
$script_dir = dirname($_SERVER['SCRIPT_NAME']);
$depth = substr_count($script_dir, '/') - 1;
$base_path = str_repeat('../', max(0, $depth));
$assets_path = $base_path . 'assets/';
$pages_path = $base_path . 'pages/';
?>
<footer class="site-footer">
    <div class="footer-top">
        <div class="container">
            <div class="row g-5">

                <!-- Marca -->
                <div class="col-lg-4">
                    <div class="footer-brand-name">Estado <span>Mental</span></div>
                    <p class="footer-desc">
                        Tu tienda de graffiti y arte urbano. Materiales profesionales, 
                        cultura auténtica y comunidad real.
                    </p>
                    <div class="footer-social mt-3">
                        <a href="#" class="social-btn"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-tiktok"></i></a>
                        <a href="#" class="social-btn"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>

                <!-- Navegación -->
                <div class="col-6 col-lg-2">
                    <p class="footer-heading">Tienda</p>
                    <ul class="footer-links">
                        <li><a href="<?php echo $pages_path; ?>productos/productos.php">Todos los productos</a></li>
                        <li><a href="<?php echo $pages_path; ?>promociones/promociones.php">Ofertas</a></li>
                        <li><a href="<?php echo $pages_path; ?>index.php#productos">Novedades</a></li>
                        <li><a href="<?php echo $pages_path; ?>index.php#productos">Marcas</a></li>
                    </ul>
                </div>

                <!-- Info -->
                <div class="col-6 col-lg-2">
                    <p class="footer-heading">Información</p>
                    <ul class="footer-links">
                        <li><a href="<?php echo $pages_path; ?>index.php#about">Nosotros</a></li>
                        <li><a href="#">Envíos</a></li>
                        <li><a href="#">Devoluciones</a></li>
                        <li><a href="#">Contacto</a></li>
                    </ul>
                </div>

                <!-- Contacto -->
                <div class="col-lg-4">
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

    <div class="footer-bottom">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>
                &copy; <?php echo date('Y'); ?> Estado Mental Graff Shop. Todos los derechos reservados.
            </span>
            <span>
                Hecho con <i class="bi bi-heart-fill text-danger"></i> para la cultura urbana
            </span>
        </div>
    </div>
</footer>


<!-- Botón volver arriba -->
<button id="backTop" onclick="window.scrollTo({top:0, behavior:'smooth'})">
    <i class="bi bi-chevron-up"></i>
</button>


<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?php echo $assets_path; ?>js/index.js"></script>

</body>
</html>
