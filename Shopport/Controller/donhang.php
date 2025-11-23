<?php
session_start();
require_once __DIR__ . '/../Model/donhang.php';
require_once __DIR__ . '/../Model/sanpham.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../Controller/login.php');
        exit;
    }
    $cart = $_SESSION['cart'] ?? [];
    if (!$cart) {
        header('Location: ../View/cart.php');
        exit;
    }
    $total = 0;
    foreach ($cart as $id => $qty) {
        $p = loadone_sanpham($id);
        $total += $p['giasp'] * $qty;
    }
    $orderId = create_order($_SESSION['user_id'], $total);
    foreach ($cart as $id => $qty) {
        $p = loadone_sanpham($id);
        add_order_item($orderId, $id, $qty, $p['giasp'] * $qty);
    }
    unset($_SESSION['cart']);
    include __DIR__ . '/../View/order_success.php';
} else {
    include __DIR__ . '/../View/checkout.php';
}
?>