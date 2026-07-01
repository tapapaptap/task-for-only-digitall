<?php
require_once __DIR__ . '/../bootstrap.php';

$result = null;

$service = new LoginService(new User());

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('CSRF error');
    }

    $result = $service->login(
        $_POST['login'],
        $_POST['password'],
        $_POST['smart-token'] ?? null
    );

    if ($result['success']) {
        header("Location: /profile.php");
        exit;
    }
}
?>

<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<header class="d-flex justify-content-center py-3">
    <ul class="nav nav-pills">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <li class="nav-item">
                <a href="/login.php" class="nav-link active">Вход</a>
            </li>
            <li class="nav-item">
                <a href="/register.php" class="nav-link">Регистрация</a>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a href="/profile.php" class="nav-link">Профиль</a>
            </li>
            <li class="nav-item">
                <a href="/logout.php" class="nav-link">Выход</a>
            </li>
        <?php endif; ?>
    </ul>
</header>
<div class="container col-md-4 mt-5">

    <form method="POST">
            <h2>Вход</h2>
        <input name="login" class="form-control mb-2" placeholder="Email / login">
        <input name="password" type="password" class="form-control mb-2" placeholder="Password">

        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <input type="hidden" name="smart-token" id="smart-token">

        <div id="captcha-container"></div>

        <button type="submit" class="btn btn-primary mt-3">Войти</button>
    </form>

    <?php if ($result): ?>
        <pre><?= print_r($result, true) ?></pre>
    <?php endif; ?>

</div>

<script src="https://smartcaptcha.yandexcloud.net/captcha.js" defer></script>

<script>
window.onload = function () {
    window.smartCaptcha.render("captcha-container", {
        sitekey: "input_your_sitekey",
        callback: function(token) {
            document.getElementById("smart-token").value = token;
        }
    });
};
</script>

</body>
</html>