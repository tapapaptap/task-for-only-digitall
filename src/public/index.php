<?php
require_once __DIR__ . '/../bootstrap.php';
?>

<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow-sm p-4">

        <h1 class="mb-4">Главная</h1>

        <?php if (!isset($_SESSION['user_id'])): ?>

            <a class="btn btn-primary me-2" href="/login.php">Вход</a>
            <a class="btn btn-outline-primary" href="/register.php">Регистрация</a>

        <?php else: ?>

            <a class="btn btn-success me-2" href="/profile.php">Профиль</a>
            <a class="btn btn-danger" href="/logout.php">Выход</a>

        <?php endif; ?>

    </div>

</div>

</body>
</html>