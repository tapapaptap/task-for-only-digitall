<?php

require_once __DIR__ . '/../bootstrap.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$user = new User();
$service = new RegistrationService($user);

$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (
        !isset($_POST['csrf_token']) ||
        !isset($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        die('CSRF error');
    }

    if (empty($_POST['smart-token'])) {
        die('Captcha not filled');
    }

    $captchaToken = $_POST['smart-token'];

    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => "https://smartcaptcha.yandexcloud.net/validate",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            'secret' => 'input_readme',
            'token'  => $captchaToken
        ]),
        CURLOPT_TIMEOUT => 5,
        CURLOPT_CONNECTTIMEOUT => 5,
    ]);

    $response = curl_exec($ch);
    curl_close($ch);

    $captchaResult = json_decode($response, true);

    if (!isset($captchaResult['status']) || $captchaResult['status'] !== 'ok') {
        die('Captcha error');
    }

    $result = $service->register([
        'name' => $_POST['name'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'login' => $_POST['login'] ?? '',
        'password' => $_POST['password'] ?? '',
        'password_confirmation' => $_POST['password_confirmation'] ?? '',
    ]);

    if (!empty($result['success'])) {
        header("Location: /login.php");
        exit;
    }
}
?>

<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<header class="d-flex justify-content-center py-3">
    <ul class="nav nav-pills">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a href="/login.php" class="nav-link">Вход</a></li>
            <li class="nav-item"><a href="/register.php" class="nav-link active">Регистрация</a></li>
        <?php else: ?>
            <li class="nav-item"><a href="/profile.php" class="nav-link">Профиль</a></li>
            <li class="nav-item"><a href="/logout.php" class="nav-link">Выход</a></li>
        <?php endif; ?>
    </ul>
</header>

<div class="container col-md-4 mt-5">

    <h2>Регистрация</h2>

    <form method="POST">

        <input name="name" class="form-control mb-2" placeholder="Имя" required>
        <input name="email" class="form-control mb-2" placeholder="Email" required>
        <input name="phone" class="form-control mb-2" placeholder="Телефон" required>
        <input name="login" class="form-control mb-2" placeholder="Логин" required>

        <input name="password" type="password" class="form-control mb-2" placeholder="Пароль" required>
        <input name="password_confirmation" type="password" class="form-control mb-2" placeholder="Повтор пароля" required>

        <!-- CSRF -->
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

        <!-- CAPTCHA TOKEN -->
        <input type="hidden" name="smart-token" id="smart-token">

        <!-- CAPTCHA -->
        <div id="captcha-container" class="mb-3"></div>

        <button type="submit" class="btn btn-success w-100">
            Зарегистрироваться
        </button>

    </form>

    <?php if ($result): ?>
        <pre class="mt-3"><?= print_r($result, true) ?></pre>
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