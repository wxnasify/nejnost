<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
include __DIR__ . '/includes/header.php';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $pid = intval($_POST['product_id'] ?? 0);
    if ($action === 'add' && $pid) {
        $qty = max(1, intval($_POST['qty'] ?? 1));
        $stmt = $pdo->prepare("SELECT id, title, price, image FROM products WHERE id = ?");
        $stmt->execute([$pid]);
        $p = $stmt->fetch();
        if ($p) {
            if (isset($_SESSION['cart'][$pid])) {
                $_SESSION['cart'][$pid]['qty'] += $qty;
            } else {
                $_SESSION['cart'][$pid] = [
                    'id' => $p['id'],
                    'title' => $p['title'],
                    'price' => $p['price'],
                    'image' => $p['image'],
                    'qty' => $qty
                ];
            }
        }
    } elseif ($action === 'update') {
        foreach ($_POST['qty'] as $pid => $q) {
            $pid = intval($pid);
            $q = max(0, intval($q));
            if ($q === 0) {
                unset($_SESSION['cart'][$pid]);
            } else {
                if (isset($_SESSION['cart'][$pid])) $_SESSION['cart'][$pid]['qty'] = $q;
            }
        }
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
    }
    header('Location: /cart.php');
    exit;
}

$cart = $_SESSION['cart'];
$total = 0;
foreach ($cart as $item) $total += $item['price'] * $item['qty'];
?>
<h1>Корзина</h1>
<?php if (!$cart): ?>
  <p>Корзина пуста.</p>
<?php else: ?>
  <form method="post">
    <input type="hidden" name="action" value="update">
    <table class="cart-table">
      <thead><tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th></tr></thead>
      <tbody>
      <?php foreach ($cart as $id => $it): ?>
        <tr>
          <td class="td-product">
    <img src="/assets/img/products/<?php echo htmlspecialchars($it['image']); ?>" 
         alt="" 
         width="80"
         onerror="this.src='/assets/img/products/placeholder.jpg'">
    <?php echo htmlspecialchars($it['title']); ?>
</td>
          <td><?php echo number_format($it['price'],2,',',' '); ?> ₽</td>
          <td><input type="number" name="qty[<?php echo $id; ?>]" value="<?php echo $it['qty']; ?>" min="0"></td>
          <td><?php echo number_format($it['price'] * $it['qty'],2,',',' '); ?> ₽</td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <p class="total">Итого: <?php echo number_format($total,2,',',' '); ?> ₽</p>
    <div class="cart-actions">
      <button type="submit">Обновить</button>
    </div>
  </form>
  <form method="post" action="/checkout.php">
    <button type="submit">Оформить заказ</button>
  </form>
  <form method="post" style="margin-top:10px;">
    <input type="hidden" name="action" value="clear">
    <button type="submit">Очистить корзину</button>
  </form>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>