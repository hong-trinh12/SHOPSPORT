<?php
require_once __DIR__ . '/connect.php';

function loadall_danhmuc() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM danhmuc ORDER BY id ASC");
    return $stmt->fetchAll();
}

function loadone_danhmuc($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM danhmuc WHERE id = ?");
    $stmt->execute([(int)$id]);
    return $stmt->fetch();
}
?>