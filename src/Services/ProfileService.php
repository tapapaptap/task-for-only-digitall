<?php

require_once __DIR__ . '/../Models/User.php';

class ProfileService
{
    private User $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function getProfile(int $id): array|false
    {
        return $this->user->findById($id);
    }

    public function updateProfile(int $id, array $data): array
    {
        if (empty($data['name']) ||
            empty($data['email']) ||
            empty($data['phone'])) {

            return [
                'success' => false,
                'message' => 'Заполните обязательные поля'
            ];
        }

        $this->user->update($id, $data);

        return [
            'success' => true,
            'message' => 'Профиль обновлён'
        ];
    }

    public function changePassword(int $id, string $oldPassword, string $newPassword): array
    {
        $user = $this->user->findById($id);

        if (!password_verify($oldPassword, $user['password'])) {
            return [
                'success' => false,
                'message' => 'Старый пароль неверный'
            ];
        }

        $this->user->updatePassword($id, $newPassword);

        return [
            'success' => true,
            'message' => 'Пароль изменён'
        ];
    }
}