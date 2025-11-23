<?php
require_once __DIR__ . '/../Model/sanpham.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = loadone_sanpham($id);
include __DIR__ . '/../View/product_detail.php';
?>