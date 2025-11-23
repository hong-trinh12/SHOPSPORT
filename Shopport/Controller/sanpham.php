<?php
require_once __DIR__ . '/../Model/sanpham.php';
require_once __DIR__ . '/../Model/danhmuc.php';

$iddm = isset($_GET['iddm']) ? (int)$_GET['iddm'] : 0;
if ($iddm) {
    $products = load_sanpham_by_danhmuc($iddm);
} else {
    $products = loadall_sanpham();
}
$dms = loadall_danhmuc();
include __DIR__ . '/../View/products.php';
?>