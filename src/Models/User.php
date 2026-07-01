<?php

require_once __DIR__ . '/../config/database.php';

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO users
            (name, login, phone, email, password)
            VALUES
            (:name, :login, :phone, :email, :password)
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':name' => $data['name'],
            ':login' => $data['login'],
            ':phone' => $data['phone'],
            ':email' => $data['email'],
            ':password' => password_hash($data['password'], PASSWORD_DEFAULT)
        ]);
    }

    public function findByEmail(string $email): array|false
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch();
    }

    public function findByPhone(string $phone): array|false
    {
        $sql = "SELECT * FROM users WHERE phone = :phone LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':phone' => $phone
        ]);

        return $stmt->fetch();
    }

    public function findByLogin(string $login): array|false
    {
        $sql = "SELECT * FROM users WHERE login = :login LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':login' => $login
        ]);

        return $stmt->fetch();
    }

    public function findByEmailOrPhone(string $value): array|false
    {
        $sql = "
            SELECT *
            FROM users
            WHERE email = :value
            OR phone = :value
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':value' => $value
        ]);

        return $stmt->fetch();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $params = [':id' => $id];

        foreach (['name','email','phone'] as $field) {
            if (isset($data[$field]) && $data[$field] !== '') {
                $fields[] = "$field = :$field";
                $params[":$field"] = $data[$field];
            }
        }

        if (empty($fields)) {
            return false; // нечего обновлять
        }

        $sql = "UPDATE users SET " . implode(',', $fields) . " WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    public function updatePassword(int $id, string $password): bool
    {
        $sql = "UPDATE users SET password = :password WHERE id = :id";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':id' => $id,
            ':password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    }

    public function findByLoginValue(string $value)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM users
            WHERE email = :v
            OR login = :v
            OR phone = :v
            LIMIT 1
        ");

        $stmt->execute(['v' => $value]);

        return $stmt->fetch();
    }
}