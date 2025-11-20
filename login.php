<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
include __DIR__ . '/includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($pass, $user['password'])) {
        $errors[] = "Неверный email или пароль";
    } else {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'is_admin' => $user['is_admin']
        ];
        header('Location: /index.php');
        exit;
    }
}
?>
<h1>Вход</h1>
<?php if ($errors): ?>
  <div class="errors"><?php foreach ($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>"; ?></div>
<?php endif; ?>
<form method="post" class="form">
  <label>Email <input name="email" type="email" required></label>
  <label>Пароль <input name="password" type="password" required></label>
  <button type="submit">Войти</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>