<?php include __DIR__ . '/header.php'; ?>
<section class="product-section">
  <h2 class="section-title">Tất cả sản phẩm</h2>
  <div class="product-grid">
    <?php foreach($products as $p): ?>
      <div class="product-card">
        <a href="/project_final_complete/Controller/sanphamct.php?id=<?php echo $p['id']; ?>">
          <img src="<?php echo htmlspecialchars($p['hinh']); ?>" class="product-img" alt="<?php echo htmlspecialchars($p['tensp']); ?>">
        </a>
        <h3 class="product-name"><?php echo htmlspecialchars($p['tensp']); ?></h3>
        <p class="product-price"><?php echo number_format($p['giasp']); ?>₫</p>
        <form method="post" action="/project_final_complete/Controller/cart.php?action=add&id=<?php echo $p['id']; ?>">
          <input type="hidden" name="qty" value="1">
          <button class="product-btn" type="submit">Thêm vào giỏ</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>