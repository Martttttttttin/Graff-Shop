<?php
$script_dir = dirname($_SERVER['SCRIPT_NAME']);
$depth = substr_count($script_dir, '/') - 1;
$base_path = str_repeat('../', max(0, $depth));
$assets_path = $base_path . 'assets/';
$pages_path = $base_path . 'pages/';
?>
<header class="site-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg py-2">

            <!-- Marca -->
            <a class="navbar-brand" href="<?php echo $pages_path; ?>index.php" onclick="if(event.target !== this) return; window.location.hash=''">
                <span class="brand-name">Estado <span>Mental</span></span>
            </a>

            <!-- Toggler móvil -->
            <button class="navbar-toggler border-0 shadow-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mainNav"
                    aria-controls="mainNav" aria-expanded="false">
                <i class="bi bi-list text-white fs-4"></i>
            </button>

            <!-- Links -->
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'inicio') ? 'active' : ''; ?>" href="<?php echo $pages_path; ?>index.php" onclick="window.location.hash=''">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'productos') ? 'active' : ''; ?>" href="<?php echo $pages_path; ?>productos/productos.php">Productos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($current_page === 'promociones') ? 'active' : ''; ?>" href="<?php echo $pages_path; ?>promociones/promociones.php">Ofertas</a>
                    </li>
                </ul>
                <a href="<?php echo $pages_path; ?>carrito/carrito.php" class="btn-header ms-2 position-relative">
                    <i class="bi bi-cart me-1"></i> Carrito
                    <span id="cartBadge" class="cart-badge" style="display:none;">0</span>
                </a>
            </div>

        </nav>
    </div>
</header>
