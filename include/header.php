<?php
$app_root     = realpath(__DIR__ . '/..');
$doc_root     = realpath($_SERVER['DOCUMENT_ROOT']);
$rel          = ($app_root && $doc_root) ? trim(substr($app_root, strlen($doc_root)), '/\\') : '';
$base_depth   = $rel === '' ? 0 : count(explode(DIRECTORY_SEPARATOR, $rel));
$script_dir   = trim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$script_depth = $script_dir === '' ? 0 : count(preg_split('#[\\\\/]+#', $script_dir));
$base_path    = str_repeat('../', max(0, $script_depth - $base_depth));
$assets_path = $base_path . 'assets/';
$pages_path = $base_path . 'pages/';
?>
<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-img-container">
        <img src="<?php echo $assets_path; ?>img/index/menu/logo.webp" alt="" class="loading-img" id="loadingEstado">
        <img src="<?php echo $assets_path; ?>img/index/menu/logo.webp" alt="" class="loading-img" id="loadingLogo">
        <img src="<?php echo $assets_path; ?>img/index/menu/EM-Negro.webp" alt="" class="loading-img" id="loadingEmNegro">
    </div>
</div>

<header class="site-header">
    <a class="header-logo" href="<?php echo $base_path; ?>index.php">
        Estado <span>Mental</span>
    </a>
    
    <button class="menu-toggle" onclick="toggleMenu()">
        <span>Menu</span>
        <i class="bi bi-list"></i>
    </button>
</header>

<!-- Full Screen Menu -->
<div class="menu-overlay" id="menuOverlay">
    <div class="menu-logo-overlay">
        <img src="<?php echo $assets_path; ?>img/index/menu/EM-Negro.webp" alt="Estado Mental">
    </div>
    
    <button class="menu-close" onclick="toggleMenu()">
        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x preview-icon"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
    </button>
    
    <nav class="menu-nav">
        <a class="menu-link <?php echo ($active_page === 'inicio') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>index.php">Inicio</a>
        <a class="menu-link <?php echo ($active_page === 'productos') ? 'active' : ''; ?>" href="<?php echo $pages_path; ?>productos/productos.php">Productos</a>
        <a class="menu-link <?php echo ($active_page === 'promociones') ? 'active' : ''; ?>" href="<?php echo $pages_path; ?>promociones/promociones.php">Ofertas</a>
        <a class="menu-link <?php echo ($active_page === 'carrito') ? 'active' : ''; ?>" href="<?php echo $pages_path; ?>carrito/carrito.php">Carrito</a>
    </nav>
    
    <div class="menu-footer">
        <img src="<?php echo $assets_path; ?>img/index/menu/logo.webp" alt="Estado Mental" class="menu-logo-img">
        <p class="menu-tagline">Arte Urbano · Cultura Callejera</p>
    </div>
    <p class="menu-location">LIMA, PERÚ</p>
</div>

<script src="<?php echo $assets_path; ?>js/main.js" defer></script>
