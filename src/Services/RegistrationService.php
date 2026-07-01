<?php

require_once __DIR__ . '/../Models/User.php';

class RegistrationService
{
    private User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function register(array $data): array
    {
        $error = $this->validateRequired($data);
        if ($error) return $error;

        $error = $this->validatePassword($data);
        if ($error) return $error;

        $error = $this->validateUnique($data);
        if ($error) return $error;

        $this->user->create($data);

        return [
            'success' => true,
            'message' => 'Регистрация успешна'
        ];
    }

    private function validateRequired(array $data): ?array
    {
        $fields = ['name','login','phone','email','password','password_confirmation'];

        foreach ($fields as $field) {
            if (empty($data[$field])) {
                return [
                    'success' => false,
                    'message' => 'Заполните все поля'
                ];
            }
        }

        return null;
    }

    private function validatePassword(array $data): ?array
    {
        if ($data['password'] !== $data['password_confirmation']) {
            return [
                'success' => false,
                'message' => 'Пароли не совпадают'
            ];
        }

        return null;
    }

    private function validateUnique(array $data): ?array
    {
        if ($this->user->findByEmail($data['email'])) {
            return ['success'=>false,'message'=>'Email занят'];
        }

        if ($this->user->findByPhone($data['phone'])) {
            return ['success'=>false,'message'=>'Телефон занят'];
        }

        if ($this->user->findByLogin($data['login'])) {
            return ['success'=>false,'message'=>'Логин занят'];
        }

        return null;
    }
}