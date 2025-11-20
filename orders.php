<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();
include __DIR__ . '/includes/header.php';

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([current_user_id()]);
$orders = $stmt->fetchAll();
?>
<h1>История заказов</h1>
<?php if (!$orders) echo "<p>Заказов нет.</p>"; ?>
  <ul class="orders-list">
  <?php foreach ($orders as $o): ?>
    <li>
      <strong>Заказ #<?php echo $o['id']; ?></strong> — <?php echo htmlspecialchars($o['status']); ?> — <?php echo $o['created_at']; ?>
    </li>
  <?php endforeach; ?>
  </ul>
  <?php include __DIR__ . '/includes/footer.php'; ?>