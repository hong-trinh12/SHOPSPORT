<?php include __DIR__ . '/header.php'; ?>
<?php session_start(); ?>
<section class="product-section">
  <h2 class="section-title">Giỏ hàng</h2>
  <div class="product-grid">
    <?php
    $cart = $_SESSION['cart'] ?? [];
    if (empty($cart)) {
        echo '<p>Giỏ hàng trống.</p>';
    } else {
        foreach($cart as $id => $qty) {
            $p = loadone_sanpham($id);
            echo '<div class="product-card">';
            echo '<img src="'.htmlspecialchars($p['hinh']).'" class="product-img">';
            echo '<h3 class="product-name">'.htmlspecialchars($p['tensp']).'</h3>';
            echo '<p class="product-price">'.number_format($p['giasp']).'₫</p>';
            echo '<p>Số lượng: '.$qty.'</p>';
            echo '<a href="/project_final_complete/Controller/cart.php?action=remove&id='.$id.'">Xóa</a>';
            echo '</div>';
        }
        echo '<div style="width:100%"><a href="/project_final_complete/Controller/donhang.php">Tiến hành đặt hàng</a></div>';
    }
    ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>