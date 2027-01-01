<?php
session_start();
require_once '../../include/helpers.php';

if (!isset($_SESSION['carrito'])) $_SESSION['carrito'] = [];

$items    = array_values($_SESSION['carrito']);
$subtotal = array_reduce($items, fn($c, $i) => $c + ($i['precio'] * $i['cantidad']), 0.0);
$cant_total = array_sum(array_column($items, 'cantidad'));

$page_title   = "Carrito — Estado Mental Graff Shop";
$active_page = "carrito";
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
    <!-- Fontshare Clash Display -->
    <link href="https://api.fontshare.com/v2/css?f[]=clash-display@400,500,600,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/estilos.css">
</head>
<body>

<?php include '../../include/header.php'; ?>

<!-- Hero -->
<?php $hero_img = heroBanner('../../'); ?>
<section class="page-hero" style="--hero-bg-image: url('<?php echo $hero_img; ?>');">
    <div class="page-hero-bg"></div>
    <div class="page-hero-noise"></div>
    <div class="page-hero-gradient"></div>
    <div class="container page-hero-content">
        <p class="page-hero-label">// Tu selección</p>
        <h1 class="page-hero-title">Carrito de<br>Compras</h1>
        <nav class="mt-3" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="../../index.php">Inicio</a></li>
                <li class="breadcrumb-item active">Carrito</li>
            </ol>
        </nav>
    </div>
</section>

<section class="cart-section">
    <div class="container">

        <?php if (empty($items)): ?>
        <!-- Carrito vacío -->
        <div class="empty-cart">
            <i class="bi bi-bag-x"></i>
            <h3>Tu carrito está vacío</h3>
            <p style="margin-bottom:2rem;">Agrega productos para verlos aquí.</p>
            <a href="../productos/productos.php"
               class="btn-hero-primary mt-3 d-inline-block">
                Ver productos
            </a>
        </div>

        <?php else: ?>
        <div class="row g-5">

            <!-- Columna items -->
            <div class="col-lg-8" id="cartItemsWrap">
                <div class="cart-items-card">
                    <div class="cart-card-header">
                        <span>Tus productos</span>
                        <span class="cart-items-count" id="cartItemsCount"><?php echo $cant_total; ?> ítem<?php echo $cant_total !== 1 ? 's' : ''; ?></span>
                    </div>
                    <div class="cart-items-list" id="cartBody">
                    <?php foreach ($items as $item): ?>
                        <div class="cart-row" id="row-<?php echo $item['id']; ?>">
                            <div class="cart-row-product">
                                <div class="cart-row-img">
                                    <img src="<?php echo htmlspecialchars('../../' . preg_replace('#^(\.\./)+#', '', $item['imagen'])); ?>"
                                         alt="<?php echo htmlspecialchars($item['nombre']); ?>">
                                </div>
                                <div class="cart-row-name"><?php echo htmlspecialchars($item['nombre']); ?></div>
                            </div>
                            <div class="cart-row-field cart-row-field--price">
                                <span class="cart-row-label">Precio</span>
                                <span class="cart-item-price">S/ <?php echo number_format($item['precio'], 2); ?></span>
                            </div>
                            <div class="cart-row-field cart-row-field--qty">
                                <span class="cart-row-label">Cantidad</span>
                                <div class="qty-control cart-qty" role="group" aria-label="Cantidad">
                                    <button class="qty-btn"
                                            onclick="actualizarCantidad(<?php echo $item['id']; ?>, -1)"
                                            aria-label="Restar"><svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-minus preview-icon"><path d="M5 12h14"/></svg></button>
                                    <span class="qty-display" id="qty-<?php echo $item['id']; ?>"><?php echo $item['cantidad']; ?></span>
                                    <button class="qty-btn"
                                            onclick="actualizarCantidad(<?php echo $item['id']; ?>, 1)"
                                            aria-label="Sumar"><svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus preview-icon"><path d="M5 12h14"/><path d="M12 5v14"/></svg></button>
                                </div>
                            </div>
                            <div class="cart-row-field cart-row-field--subtotal">
                                <span class="cart-row-label">Subtotal</span>
                                <span class="cart-item-subtotal" id="sub-<?php echo $item['id']; ?>">S/ <?php echo number_format($item['precio'] * $item['cantidad'], 2); ?></span>
                            </div>
                            <button class="btn-remove"
                                    onclick="eliminarItem(<?php echo $item['id']; ?>)"
                                    title="Eliminar" aria-label="Eliminar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x preview-icon"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                            </button>
                        </div>
                    <?php endforeach; ?>
                    </div>
                    <div class="cart-items-footer">
                        <a href="../productos/productos.php" class="cart-continue">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-left preview-icon icon-svg"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg> Seguir comprando
                        </a>
                        <span class="cart-items-total">Total <strong>S/ <span id="cartTotalMain"><?php echo number_format($subtotal, 2); ?></span></strong></span>
                    </div>
                </div>
            </div>

            <!-- Columna resumen -->
            <div class="col-lg-4">
                <form id="datosCliente" class="client-form" autocomplete="off">
                    <div class="client-form-title">
                        <span class="client-form-icon"><i class="fa-solid fa-user"></i></span>
                        Datos del comprador
                    </div>
                    <div class="client-form-body">
                        <div class="client-form-row">
                            <div class="client-field">
                                <label for="cliNombre">Nombre</label>
                                <input type="text" id="cliNombre" class="client-input" placeholder="Ej: Carlos" required>
                            </div>
                            <div class="client-field">
                                <label for="cliApellido">Apellido</label>
                                <input type="text" id="cliApellido" class="client-input" placeholder="Ej: Ramírez" required>
                            </div>
                        </div>
                        <div class="client-field">
                            <label for="cliUbicacion">Localidad / Distrito</label>
                            <input type="text" id="cliUbicacion" class="client-input" placeholder="Ej: Miraflores, Lima" required>
                        </div>
                        <div class="client-field">
                            <label for="cliDni">DNI</label>
                            <input type="text" id="cliDni" class="client-input" placeholder="12345678" inputmode="numeric" required>
                        </div>
                        <p class="client-form-note">
                            <i class="fa-solid fa-lock"></i> Solo para verificar tu identidad al retirar o coordinar el pedido.
                        </p>
                    </div>
                </form>

                <div class="cart-summary">
                    <div class="cart-card-header">
                        <span class="client-form-icon"><svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-receipt-text preview-icon"><path d="M13 16H8"/><path d="M14 8H8"/><path d="M16 12H8"/><path d="M4 3a1 1 0 0 1 1-1 1.3 1.3 0 0 1 .7.2l.933.6a1.3 1.3 0 0 0 1.4 0l.934-.6a1.3 1.3 0 0 1 1.4 0l.933.6a1.3 1.3 0 0 0 1.4 0l.933-.6a1.3 1.3 0 0 1 1.4 0l.934.6a1.3 1.3 0 0 0 1.4 0l.933-.6A1.3 1.3 0 0 1 19 2a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1 1.3 1.3 0 0 1-.7-.2l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.934.6a1.3 1.3 0 0 1-1.4 0l-.933-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-1.4 0l-.934-.6a1.3 1.3 0 0 0-1.4 0l-.933.6a1.3 1.3 0 0 1-.7.2 1 1 0 0 1-1-1z"/></svg></span>
                        Resumen
                    </div>
                    <div class="cart-summary-body">
                    <div class="summary-row">
                        <span>Productos (<span id="sumCant"><?php echo $cant_total; ?></span>)</span>
                        <span>S/ <span id="sumSub"><?php echo number_format($subtotal, 2); ?></span></span>
                    </div>
                    <div class="summary-row">
                        <span>Envío</span>
                        <span>A coordinar</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span class="summary-total-price">
                            S/ <span id="sumTotal"><?php echo number_format($subtotal, 2); ?></span>
                        </span>
                    </div>

                    <div class="mt-4">
                        <!-- WhatsApp checkout -->
                        <a id="btnWhatsapp" href="#" target="_blank" class="btn-checkout disabled" aria-disabled="true" tabindex="-1">
                            <i class="bi bi-whatsapp"></i> Pedir por WhatsApp
                        </a>
                        <button class="btn-clear" onclick="vaciarCarrito()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#000000" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-trash preview-icon icon-svg"><path d="M10 11v6"/><path d="M14 11v6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/><path d="M3 6h18"/><path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg> Vaciar carrito
                        </button>
                    </div>

                    <p style="font-size:.75rem; color:var(--muted); margin-top:1rem; line-height:1.5; display:flex; align-items:center; gap:.4rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#55ff00" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shield-check preview-icon safe-shield-svg"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg>
                        Compra segura. Te contactaremos para coordinar el pago y envío.
                    </p>
                    </div>
                </div>
            </div>

        </div>
        <?php endif; ?>

    </div>
</section>

<?php include '../../include/footer.php'; ?>

<!-- Confirm Toast -->
<div class="confirm-backdrop" id="confirmBackdrop" onclick="cerrarConfirmToast()"></div>
<div class="confirm-toast" id="confirmToast">
    <div class="confirm-msg">¿Quieres vaciar todo el carrito?</div>
    <div class="confirm-btns">
        <button class="confirm-yes" onclick="confirmVaciar()">Sí</button>
        <button class="confirm-no" onclick="cerrarConfirmToast()">No</button>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>