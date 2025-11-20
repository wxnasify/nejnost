<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_login();
include __DIR__ . '/includes/header.php';

$user = $_SESSION['user'];
?>
<h1>Профиль</h1>
<p>Имя: <?php echo htmlspecialchars($user['name']); ?></p>
<p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
<?php include __DIR__ . '/includes/footer.php'; ?>