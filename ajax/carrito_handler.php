<?php
// ============================================================
//  ajax/carrito_handler.php  —  Gestión del carrito (AJAX)
// ============================================================
session_start();
header('Content-Type: application/json');

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

switch ($accion) {

    // ── AGREGAR ──────────────────────────────────────────────
    case 'agregar':
        $id     = (int)($_POST['id']     ?? 0);
        $nombre = trim($_POST['nombre']  ?? '');
        $precio = (float)($_POST['precio'] ?? 0);
        $imagen = trim($_POST['imagen']  ?? '');
        $cant   = (int)($_POST['cantidad'] ?? 1);

        if ($id <= 0 || $precio <= 0) {
            echo json_encode(['ok' => false, 'msg' => 'Datos inválidos']);
            exit;
        }

        if (isset($_SESSION['carrito'][$id])) {
            $_SESSION['carrito'][$id]['cantidad'] += $cant;
        } else {
            $_SESSION['carrito'][$id] = [
                'id'       => $id,
                'nombre'   => $nombre,
                'precio'   => $precio,
                'imagen'   => $imagen,
                'cantidad' => $cant,
            ];
        }

        echo json_encode([
            'ok'       => true,
            'msg'      => '¡Agregado al carrito!',
            'items'    => array_values($_SESSION['carrito']),
            'cantidad' => array_sum(array_column($_SESSION['carrito'], 'cantidad')),
        ]);
        break;

    // ── ACTUALIZAR CANTIDAD ──────────────────────────────────
    case 'actualizar':
        $id   = (int)($_POST['id']       ?? 0);
        $cant = (int)($_POST['cantidad'] ?? 1);

        if (isset($_SESSION['carrito'][$id])) {
            if ($cant <= 0) {
                unset($_SESSION['carrito'][$id]);
            } else {
                $_SESSION['carrito'][$id]['cantidad'] = $cant;
            }
        }
        
        $items = array_values($_SESSION['carrito']);
        echo json_encode([
            'ok' => true,
            'carrito' => $items,
            'cantidad' => array_sum(array_column($items, 'cantidad'))
        ]);
        break;

    // ── ELIMINAR ─────────────────────────────────────────────
    case 'eliminar':
        $id = (int)($_POST['id'] ?? 0);
        unset($_SESSION['carrito'][$id]);
        $items = array_values($_SESSION['carrito']);
        echo json_encode([
            'ok' => true,
            'carrito' => $items,
            'cantidad' => array_sum(array_column($items, 'cantidad'))
        ]);
        break;

    // ── VACIAR ───────────────────────────────────────────────
    case 'vaciar':
        $_SESSION['carrito'] = [];
        echo json_encode(['ok' => true]);
        break;

    // ── OBTENER RESUMEN ──────────────────────────────────────
    case 'obtener':
        $items    = array_values($_SESSION['carrito']);
        $subtotal = array_reduce($items, fn($c, $i) => $c + ($i['precio'] * $i['cantidad']), 0);
        echo json_encode([
            'ok'       => true,
            'items'    => $items,
            'cantidad' => array_sum(array_column($items, 'cantidad')),
            'subtotal' => $subtotal,
        ]);
        break;

    default:
        echo json_encode(['ok' => false, 'msg' => 'Acción no reconocida']);
}