<?php
if (!isset($base_path)) {
    $app_root     = realpath(__DIR__ . '/..');
    $doc_root     = realpath($_SERVER['DOCUMENT_ROOT']);
    $rel          = ($app_root && $doc_root) ? trim(substr($app_root, strlen($doc_root)), '/\\') : '';
    $base_depth   = $rel === '' ? 0 : count(explode(DIRECTORY_SEPARATOR, $rel));
    $script_dir   = trim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $script_depth = $script_dir === '' ? 0 : count(preg_split('#[\\\\/]+#', $script_dir));
    $base_path    = str_repeat('../', max(0, $script_depth - $base_depth));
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
                    <img src="<?php echo $assets_path; ?>img/index/footer/logo2.webp" alt="Estado Mental" class="footer-brand-img">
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
                                <i class="bi bi-geo-alt me-2"></i>
                                Lima, Perú
                            </li>
                            <li>
                                <i class="bi bi-telephone me-2"></i>
                                +51 999 000 000
                            </li>
                            <li>
                                <i class="bi bi-envelope me-2"></i>
                                info@estadomentalgraff.com
                            </li>
                            <li>
                                <i class="bi bi-clock me-2"></i>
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


<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Widget del chatbot (n8n) -->
<link href="https://cdn.jsdelivr.net/npm/@n8n/chat@2.4.3/dist/style.css" rel="stylesheet">
<script type="module">
  import { createChat } from 'https://cdn.jsdelivr.net/npm/@n8n/chat@2.4.3/dist/chat.bundle.es.js';

  createChat({
    webhookUrl: 'http://localhost:5678/webhook/bb97b675-419b-4ae9-989c-fc7cbe4ff4f4/chat',
    loadPreviousSession: false,
    showWindowCloseButton: true,
    defaultLanguage: 'en',  
    initialMessages: ['¡Hola! ¿Buscas algo para pintar o bocetar?'],
    i18n: {
      en: {
        title: 'Estado Mental',
        subtitle: 'Te ayudo a elegir tus materiales',
        footer: '',
        getStarted: 'Nueva conversación',
        inputPlaceholder: 'Escribe tu pregunta...'
      }
    }
  });
</script>

</body>
</html>