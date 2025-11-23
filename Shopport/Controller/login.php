<?php
include_once "./Model/taikhoan.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $tk = new TAIKHOAN();
    $result = $tk->checkLogin($username, $password);

    if ($result) {
        $_SESSION['user'] = $result['username'];
        header("Location: index.php?action=home");
    } else {
        $error = "Sai tài khoản hoặc mật khẩu!";
    }
}

include_once "./View/login.php";
?>
