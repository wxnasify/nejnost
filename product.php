<?php
// product.php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
include __DIR__ . '/includes/header.php';

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) {
    echo "<p>Товар не найден.</p>";
    include __DIR__ . '/includes/footer.php';
    exit;
}
?>
<div class="product-single">
  <div class="left">
    <img src="/assets/img/products/<?php echo htmlspecialchars($p['image']); ?>" 
         alt="<?php echo htmlspecialchars($p['title']); ?>"
         onerror="this.src='/assets/img/products/placeholder.jpg'">
  </div>
  <div class="right">
    <h1><?php echo htmlspecialchars($p['title']); ?></h1>
    <p class="price"><?php echo number_format($p['price'], 2, ',', ' '); ?> ₽</p>
    <p><?php echo nl2br(htmlspecialchars($p['description'])); ?></p>
    <form method="post" action="/cart.php" class="add-to-cart">
      <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
      <input type="hidden" name="action" value="add">
      <label>Количество: <input type="number" name="qty" value="1" min="1"></label>
      <button type="submit" class="btn">Добавить в корзину</button>
    </form>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>