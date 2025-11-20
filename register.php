<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
include __DIR__ . '/includes/header.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';

    if (!$name) $errors[] = "Укажите имя";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Неверный email";
    if (strlen($pass) < 6) $errors[] = "Пароль минимум 6 символов";
    if ($pass !== $pass2) $errors[] = "Пароли не совпадают";

    if (!$errors) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = "Такой email уже зарегистрирован";
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hash]);
            header('Location: /login.php?registered=1');
            exit;
        }
    }
}
?>

<h1>Регистрация</h1>
<?php if ($errors): ?>
  <div class="errors">
    <?php foreach ($errors as $e) echo "<p>" . htmlspecialchars($e) . "</p>"; ?>
  </div>
<?php endif; ?>
<form method="post" class="form">
  <label>Имя <input name="name" required></label>
  <label>Email <input name="email" type="email" required></label>
  <label>Пароль <input name="password" type="password" required></label>
  <label>Повторите пароль <input name="password2" type="password" required></label>
  <button type="submit">Зарегистрироваться</button>
</form>

<?php include __DIR__ . '/includes/footer.php'; ?>