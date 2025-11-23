<?php
require_once __DIR__ . '/connect.php';

function create_order($iduser, $tongtien) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO donhang (iduser, tongtien, ngaydat) VALUES (?, ?, NOW())");
    $stmt->execute([$iduser, $tongtien]);
    return $pdo->lastInsertId();
}

function add_order_item($iddonhang, $idsp, $soluong, $thanhtien) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO ctdonhang (iddonhang, idsp, soluong, thanhtien) VALUES (?, ?, ?, ?)");
    return $stmt->execute([$iddonhang, $idsp, $soluong, $thanhtien]);
}
?>