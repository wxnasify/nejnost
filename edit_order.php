<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
if (empty($_SESSION['user']['is_admin'])) {
    header('HTTP/1.1 403 Forbidden');
    echo "Доступ запрещён";
    exit;
}
include __DIR__ . '/../includes/header.php';

$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$id]);
$order = $stmt->fetch();
if (!$order) {
    echo "<p>Заказ не найден.</p>";
    include __DIR__ . '/../includes/footer.php';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? $order['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    header("Location: /admin/edit_order.php?id={$id}&saved=1");
    exit;
}

$items = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$items->execute([$id]);
$items = $items->fetchAll();
?>
<h1>Редактирование заказа #<?php echo $order['id']; ?></h1>
<p>Покупатель: <?php echo htmlspecialchars($order['customer_name']); ?></p>
<p>Телефон: <?php echo htmlspecialchars($order['phone']); ?></p>
<p>Адрес: <?php echo htmlspecialchars($order['address']); ?></p>
<p>Сумма: <?php echo number_format($order['total'],2,',',' '); ?> ₽</p>

<h3>Позиции</h3>
<ul>
<?php foreach ($items as $it): ?>
  <li><?php echo htmlspecialchars($it['title']); ?> — <?php echo $it['qty']; ?> × <?php echo number_format($it['price'],2,',',' '); ?> ₽</li>
<?php endforeach; ?>
</ul>

<form method="post">
  <label>Статус:
    <select name="status">
      <option<?php if($order['status']=='new') echo ' selected'; ?> value="new">Новый</option>
      <option<?php if($order['status']=='processing') echo ' selected'; ?> value="processing">В обработке</option>
      <option<?php if($order['status']=='shipped') echo ' selected'; ?> value="shipped">Отправлен</option>
      <option<?php if($order['status']=='completed') echo ' selected'; ?> value="completed">Выполнен</option>
      <option<?php if($order['status']=='cancelled') echo ' selected'; ?> value="cancelled">Отменён</option>
    </select>
  </label>
  <button type="submit">Сохранить</button>
</form>

<?php include __DIR__ . '/../includes/footer.php'; ?>