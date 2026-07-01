<?php

require_once __DIR__ . '/../Models/User.php';

class LoginService
{
    private User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function login(string $login, string $password, ?string $captchaToken): array
    {
        if (!$captchaToken) {
            return [
                'success' => false,
                'message' => 'Капча не пройдена'
            ];
        }

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://smartcaptcha.yandexcloud.net/validate");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'secret' => 'input_your_secretkey',
            'token' => $captchaToken
        ]));

        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($response === false) {
            curl_close($ch);
            return [
                'success' => false,
                'message' => 'Captcha timeout'
            ];
        }

        curl_close($ch);

        $result = json_decode($response, true);

        $result = json_decode($response, true);

        if (!isset($result['status']) || $result['status'] !== 'ok') {
            return [
                'success' => false,
                'message' => 'Капча не пройдена'
            ];
        }

        $user = $this->user->findByEmailOrPhone($login);

        if (!$user) {
            return [
                'success' => false,
                'message' => 'Пользователь не найден'
            ];
        }

        if (!password_verify($password, $user['password'])) {
            return [
                'success' => false,
                'message' => 'Неверный пароль'
            ];
        }

        $_SESSION['user_id'] = $user['id'];

        return [
            'success' => true,
            'message' => 'Успешный вход'
        ];

        if (!$captchaToken) {
            return [
                'success' => false,
                'message' => 'Капча не пройдена'
            ];
        }
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }
}