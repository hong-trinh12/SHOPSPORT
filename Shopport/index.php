<?php
session_start(); // Bắt đầu session

// Mảng ánh xạ page => file controller
$pages = [
    'home'     => 'home.php',
    'products' => 'sanpham.php',
    'detail'   => 'sanphamct.php',
    'cart'     => 'cart.php',
    'login'    => 'login.php',
    'register' => 'dangky.php',
    'checkout' => 'donhang.php'
];

// Lấy page từ query string, mặc định 'home'
$page = $_GET['page'] ?? 'home';

// Chọn file controller tương ứng, nếu không có mặc định về home
$file = $pages[$page] ?? 'home.php';

// Include file controller
include __DIR__ . '/Controller/' . $file;
?>
