<?php
// ============================================================
//  ajax/filtro_categorias.php — Filtro AJAX de catálogo y ofertas
//  Parámetros: modo=catalogo|promo, cat=<id>, q=<texto>
// ============================================================
session_start();
require_once '../include/helpers.php';

header('Content-Type: application/json');

$modo = $_GET['modo'] ?? 'catalogo';
$cat  = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

if ($modo === 'promo') {
    $promociones = obtenerPromociones($cat);
    $total       = count($promociones);
} else {
    $modo      = 'catalogo';
    $q         = trim($_GET['q'] ?? '');
    $productos = obtenerProductos($cat, $q);
    $total     = count($productos);
}

ob_start();
include '../pages/productos/card-producto.php';
$html = ob_get_clean();

echo json_encode([
    'ok'    => true,
    'total' => $total,
    'html'  => $html,
], JSON_UNESCAPED_UNICODE);
