<?php
$script_dir = dirname($_SERVER['SCRIPT_NAME']);
$depth = substr_count($script_dir, '/') - 1;
$base_path = str_repeat('../', max(0, $depth));
$assets_path = $base_path . 'assets/';
$pages_path = $base_path . 'pages/';
?>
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
        <img src="<?php echo $assets_path; ?>img/index/EM-Negro.webp" alt="Estado Mental">
    </div>
    
    <button class="menu-close" onclick="toggleMenu()">
        <i class="bi bi-x-lg"></i>
    </button>
    
    <nav class="menu-nav">
        <a class="menu-link <?php echo ($active_page === 'inicio') ? 'active' : ''; ?>" href="<?php echo $base_path; ?>index.php">Inicio</a>
        <a class="menu-link <?php echo ($active_page === 'productos') ? 'active' : ''; ?>" href="<?php echo $pages_path; ?>productos/productos.php">Productos</a>
        <a class="menu-link <?php echo ($active_page === 'promociones') ? 'active' : ''; ?>" href="<?php echo $pages_path; ?>promociones/promociones.php">Ofertas</a>
        <a class="menu-link <?php echo ($active_page === 'carrito') ? 'active' : ''; ?>" href="<?php echo $pages_path; ?>carrito/carrito.php">Carrito</a>
    </nav>
    
    <div class="menu-footer">
        <img src="<?php echo $assets_path; ?>img/index/logo.webp" alt="Estado Mental" class="menu-logo-img">
        <p class="menu-tagline">Arte Urbano · Cultura Callejera</p>
    </div>
    <p class="menu-location">LIMA, PERÚ</p>
</div>

<script>
function toggleMenu() {
    document.getElementById('menuOverlay').classList.toggle('open');
    document.body.style.overflow = document.getElementById('menuOverlay').classList.contains('open') ? 'hidden' : '';
}

(function() {
    const header = document.querySelector('.site-header');
    window.addEventListener('scroll', () => {
        if (window.pageYOffset > 50) {
            header.classList.add('hide');
        } else {
            header.classList.remove('hide');
        }
    });
})();
</script>
