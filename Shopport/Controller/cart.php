<?php
session_start();
require_once __DIR__ . '/../Model/sanpham.php';

$action = $_GET['action'] ?? '';
if ($action === 'add') {
    $id = (int)$_GET['id'];
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (isset($_SESSION['cart'][$id])) $_SESSION['cart'][$id] += $qty;
    else $_SESSION['cart'][$id] = $qty;
    header('Location: ../View/cart.php');
    exit;
} elseif ($action === 'remove') {
    $id = (int)$_GET['id'];
    if (isset($_SESSION['cart'][$id])) unset($_SESSION['cart'][$id]);
    header('Location: ../View/cart.php');
    exit;
} elseif ($action === 'clear') {
    unset($_SESSION['cart']);
    header('Location: ../View/cart.php');
    exit;
} else {
    include __DIR__ . '/../View/cart.php';
}
?>