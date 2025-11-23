<?php include __DIR__ . '/header.php'; ?>
<section class="product-section">
  <h2 class="section-title">Đăng ký</h2>
  <?php if(!empty($errors)) foreach($errors as $e) echo '<p class="error">'.htmlspecialchars($e).'</p>'; ?>
  <form method="post" action="">
    <label>Name</label><input type="text" name="name">
    <label>Email</label><input type="email" name="email" required>
    <label>Password</label><input type="password" name="password" required>
    <button type="submit">Đăng ký</button>
  </form>
</section>
<?php include __DIR__ . '/footer.php'; ?>