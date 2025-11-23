<?php
require_once __DIR__ . '/connect.php';

class TAIKHOAN {

    public function checkLogin($username, $password) {
        global $pdo;

        $stmt = $pdo->prepare("SELECT * FROM taikhoan WHERE user = ? AND pass = ?");
        $stmt->execute([$username, $password]);
        return $stmt->fetch();
    }

    public function register($username, $password, $email) {
        global $pdo;

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO taikhoan (user, pass, email) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $hash, $email]);
    }
}
?>
