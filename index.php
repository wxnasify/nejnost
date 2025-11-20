<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
if (empty($_SESSION['user']['is_admin'])) {
    header('HTTP/1.1 403 Forbidden');
    echo "Доступ запрещён";
    exit;
}
include __DIR__ . '/../includes/header.php';

$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll();
?>
<h1>Админ — Заказы</h1>
<table class="admin-orders">
  <thead><tr><th>id</th><th>Покупатель</th><th>Сумма</th><th>Статус</th><th>Дата</th><th>Действие</th></tr></thead>
  <tbody>
  <?php foreach ($orders as $o): ?>
    <tr>
      <td><?php echo $o['id']; ?></td>
      <td><?php echo htmlspecialchars($o['customer_name']); ?></td>
      <td><?php echo number_format($o['total'],2,',',' '); ?> ₽</td>
      <td><?php echo htmlspecialchars($o['status']); ?></td>
      <td><?php echo $o['created_at']; ?></td>
      <td><a href="/admin/edit_order.php?id=<?php echo $o['id']; ?>">Редактировать</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php include __DIR__ . '/../includes/footer.php'; ?>