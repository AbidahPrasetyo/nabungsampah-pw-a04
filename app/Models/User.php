<?php
declare(strict_types=1);

namespace App\Models;

use App\Config\Database;
use PDO;

class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = (new Database())->getConnection();
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function createWarga(array $data): bool
    {
        $sql = 'INSERT INTO users (nama, email, password, no_hp, alamat, role, status, failed_attempts)
                VALUES (:nama, :email, :password, :no_hp, :alamat, :role, :status, 0)';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'no_hp'    => $data['no_hp'],
            'alamat'   => $data['alamat'],
            'role'     => 'warga',
            'status'   => 'aktif',
        ]);
    }

    public function recordFailedLogin(int $userId, int $newAttempts): bool
    {
        $status = ($newAttempts >= 5) ? 'diblokir' : 'aktif';
        $sql = 'UPDATE users SET failed_attempts = :attempts, status = :status WHERE id_users = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'attempts' => $newAttempts,
            'status'   => $status,
            'id'       => $userId,
        ]);
    }

    public function recordSuccessfulLogin(int $userId): bool
    {
        $sql = 'UPDATE users SET failed_attempts = 0, last_login = NOW() WHERE id_users = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $userId]);
    }
}