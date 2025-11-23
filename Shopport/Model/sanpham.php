<?php
require_once __DIR__ . '/connect.php';

function loadall_sanpham() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM sanpham ORDER BY id DESC");
    return $stmt->fetchAll();
}

function loadone_sanpham($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM sanpham WHERE id = ?");
    $stmt->execute([(int)$id]);
    return $stmt->fetch();
}

function load_sanpham_by_danhmuc($iddm) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM sanpham WHERE iddm = ? ORDER BY id DESC");
    $stmt->execute([(int)$iddm]);
    return $stmt->fetchAll();
}

function search_sanpham($keyword) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM sanpham WHERE tensp LIKE ? OR mota LIKE ? ORDER BY id DESC");
    $like = '%' . $keyword . '%';
    $stmt->execute([$like, $like]);
    return $stmt->fetchAll();
}
?>