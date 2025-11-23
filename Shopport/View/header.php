<?php
session_start();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Pro Sports Gear</title>
  <link rel="stylesheet" href="Content/CSS/style.css">
  <!-- Google Material Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
</head>
<body>
<header class="header">
  <div class="header-container">
    <!-- Logo -->
    <div class="logo">
      <h2>Pro Sports Gear</h2>
    </div>

    <!-- Menu chính -->
    <nav class="nav-menu">
      <ul>
        <li><a href="#">Trang chủ</a></li>
        <li><a href="#">Sản phẩm</a></li>
        <li><a href="#">Liên hệ</a></li>
      </ul>
    </nav>

    <!-- Nhóm icon bên phải -->
    <div class="header-actions">
      <span class="material-symbols-outlined icon" title="Tìm kiếm">search</span>
      <a href="index.php?page=cart" title="Giỏ hàng">
        <span class="material-symbols-outlined icon">shopping_cart</span>
      </a>
      <?php if(isset($_SESSION['user_id'])): ?>
        <a href="index.php?page=login&act=logout" title="Đăng xuất">
          <span class="material-symbols-outlined icon">logout</span>
        </a>
      <?php else: ?>
        <a href="index.php?page=login" title="Đăng nhập">
          <span class="material-symbols-outlined icon">person</span>
        </a>
      <?php endif; ?>
    </div>

    <!-- Hamburger menu cho mobile -->
    <div class="hamburger" id="hamburger">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
</header>

<script>
  // Toggle menu cho mobile
  const hamburger = document.getElementById('hamburger');
  const navMenu = document.querySelector('.nav-menu ul');
  hamburger.addEventListener('click', () => {
    navMenu.classList.toggle('show');
  });
</script>
