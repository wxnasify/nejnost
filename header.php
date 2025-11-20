<?php
// includes/header.php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Нежность</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container">
            <div class="header-top">
                <a class="logo" href="/index.php">НЕЖНОСТЬ</a>
                <div class="header-actions">
                    <?php if (!is_logged_in()): ?>
                        <a href="/login.php" class="auth-link">Войти</a>
                        <a href="/register.php" class="auth-link">Регистрация</a>
                    <?php else: ?>
                        <span class="user-greeting">Привет, <?php echo htmlspecialchars($_SESSION['user']['name']); ?>!</span>
                        <a href="/logout.php" class="auth-link">Выйти</a>
                    <?php endif; ?>
                    <a href="/cart.php" class="cart-link">
                        Корзина (<?php echo isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'qty')) : 0; ?>)
                    </a>
                </div>
            </div>
            <nav class="main-nav">
                <a href="/index.php">Главная</a>
                <?php if (is_logged_in()): ?>
                    <a href="/profile.php">Профиль</a>
                    <a href="/orders.php">Заказы</a>
                    <?php if (!empty($_SESSION['user']['is_admin'])): ?>
                        <a href="/admin/index.php">Админка</a>
                    <?php endif; ?>
                <?php endif; ?>
            </nav>
        </div>
    </header>
    <main class="container">