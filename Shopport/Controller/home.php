<?php
require_once __DIR__ . '/../Model/sanpham.php';
require_once __DIR__ . '/../Model/danhmuc.php';
$products = loadall_sanpham();
$dms = loadall_danhmuc();
include __DIR__ . '/../View/home.php';
?>