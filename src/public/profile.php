<?php

require_once __DIR__ . '/../bootstrap.php';

require_once __DIR__ . '/../Middleware/AuthMiddleware.php';

AuthMiddleware::handle();

$userModel = new User();
$user = $userModel->findById($_SESSION['user_id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $userModel->update($_SESSION['user_id'], [
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? ''
    ]);

    if (!empty($_POST['password'])) {
        $userModel->updatePassword($_SESSION['user_id'], $_POST['password']);
    }

    header("Location: /profile.php");
    exit;
}

?>

<!doctype html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Главная</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<header class="d-flex justify-content-center py-3">
    <ul class="nav nav-pills">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a href="/login.php" class="nav-link active">Вход</a></li>
            <li class="nav-item"><a href="/register.php" class="nav-link">Регистрация</a></li>
        <?php else: ?>
            <li class="nav-item"><a href="/profile.php" class="nav-link">Профиль</a></li>
            <li class="nav-item"><a href="/logout.php" class="nav-link">Выход</a></li>
        <?php endif; ?>
    </ul>
</header>

<div class="container col-md-4 mt-5">

<h2>Профиль</h2>
    <form method="POST">
        <div class="form-group m-1">
            <label>Имя</label>
            <input name="name" class="form-control" placeholder="Введите имя" value="<?= $user['name'] ?>">
        </div>

        <div class="form-group m-1">
            <label>Пароль</label>
            <input name="password" class="form-control" placeholder="Введите пароль">
        </div>

        <div class="form-group m-1">
            <label>Почта</label>
            <input name="email" class="form-control" placeholder="Введите email" value="<?= $user['email'] ?>">
        </div>

        <div class="form-group m-1">
            <label>Телефон</label>
            <input name="phone" class="form-control" placeholder="Введите телефон" value="<?= $user['phone'] ?>">
        </div>
        <button type="submit" class="btn btn-primary m-1">Обновить</button>
    </form>
</div>
</body>
</html>