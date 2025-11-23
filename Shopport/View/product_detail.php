<?php include __DIR__ . '/header.php'; ?>
<?php if(!$product): ?>
  <p>Sản phẩm không tìm thấy.</p>
<?php else: ?>
<section class="product-detail">
  <div class="product-detail-inner">
    <div class="product-detail-img">
      <img src="<?php echo htmlspecialchars($product['hinh']); ?>" alt="<?php echo htmlspecialchars($product['tensp']); ?>">
    </div>
    <div class="product-detail-info">
      <h1><?php echo htmlspecialchars($product['tensp']); ?></h1>
      <p class="price"><?php echo number_format($product['giasp']); ?>₫</p>
      <p class="desc"><?php echo nl2br(htmlspecialchars($product['mota'])); ?></p>
      <form method="post" action="/project_final_complete/Controller/cart.php?action=add&id=<?php echo $product['id']; ?>">
        <label>Số lượng</label><input type="number" name="qty" value="1" min="1">
        <button class="product-btn" type="submit">Thêm vào giỏ</button>
      </form>
    </div>
  </div>
</section>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>