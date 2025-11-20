<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
include __DIR__ . '/includes/header.php';

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<p>Корзина пуста.</p>";
    include __DIR__ . '/includes/footer.php';
    exit;
}
$cart = $_SESSION['cart'];
$total = 0; foreach ($cart as $it) $total += $it['price'] * $it['qty'];

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (!$name) $errors[] = "Укажите имя";
    if (!$phone) $errors[] = "Укажите телефон";
    if (!$address) $errors[] = "Укажите адрес";

    if (!$errors) {
        $pdo->beginTransaction();
        try {
            $user_id = current_user_id() ?: null;
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, phone, address, total, status, created_at) VALUES (?, ?, ?, ?, ?, 'new', NOW())");
            $stmt->execute([$user_id, $name, $phone, $address, $total]);
            $order_id = $pdo->lastInsertId();
            $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, title, price, qty) VALUES (?, ?, ?, ?, ?)");
            foreach ($cart as $it) {
                $stmtItem->execute([$order_id, $it['id'], $it['title'], $it['price'], $it['qty']]);
            }
            $pdo->commit();
            $_SESSION['cart'] = [];
            echo "<div class='notice'>Заказ оформлен. Номер заказа: #{$order_id}</div>";
            include __DIR__ . '/includes/footer.php';
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Ошибка оформления: " . $e->getMessage();
        }
    }
}

?>

<html>
<h1>Оформление заказа</h1>
</html>

<?php if ($errors): ?>
    <?php foreach ($errors as $e): ?>
        <p class='errors'><?php echo htmlspecialchars($e); ?></p>
    <?php endforeach; ?>
<?php endif; ?>

<html>
<form method="post" class="form">
  <label>Имя <input name="name" value="<?php echo htmlspecialchars($_SESSION['user']['name'] ?? ''); ?>" required></label>
  <label>Телефон <input name="phone" required></label>
  <label>Адрес <textarea name="address" required></textarea></label>
  <p>Итого: <?php echo number_format($total,2,',',' '); ?> ₽</p>
  <button type="submit">Подтвердить заказ</button>
</form>
</html>
<?php include __DIR__ . '/includes/footer.php'; ?> 