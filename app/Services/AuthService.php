<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\User;

class AuthService
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function attemptLogin(string $email, string $password): array
    {
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return [
                'success' => false,
                'title'   => 'Login Gagal',
                'message' => 'Email atau password tidak sesuai.',
            ];
        }

        // Cek apakah status akun sudah diblokir
        if ($user['status'] === 'diblokir') {
            return [
                'success' => false,
                'title'   => 'Akun Diblokir',
                'message' => 'Akun Anda telah diblokir karena 5 kali gagal login berturut-turut. Silakan hubungi Admin.',
            ];
        }

        // Verifikasi kecocokan password hash
        if (!password_verify($password, $user['password'])) {
            $attempts = (int)$user['failed_attempts'] + 1;
            $this->userModel->recordFailedLogin((int)$user['id_users'], $attempts);

            if ($attempts >= 5) {
                return [
                    'success' => false,
                    'title'   => 'Akun Diblokir Otomatis',
                    'message' => 'Anda telah gagal login 5 kali berturut-turut. Akun resmi diblokir demi keamanan.',
                ];
            }

            $sisa = 5 - $attempts;
            return [
                'success' => false,
                'title'   => 'Login Gagal',
                'message' => "Password salah. Sisa percobaan sebelum akun diblokir: {$sisa} kali.",
            ];
        }

        // Login berhasil: reset failed_attempts dan simpan session
        $this->userModel->recordSuccessfulLogin((int)$user['id_users']);

        $_SESSION['user'] = [
            'id_users' => (int)$user['id_users'],
            'nama'     => $user['nama'],
            'email'    => $user['email'],
            'no_hp'    => $user['no_hp'],
            'alamat'   => $user['alamat'],
            'role'     => $user['role'],
        ];

        return [
            'success' => true,
            'role'    => $user['role'],
        ];
    }

    public function registerWarga(array $input): array
    {
        if (
            empty($input['nama']) ||
            empty($input['no_hp']) ||
            empty($input['alamat']) ||
            empty($input['email']) ||
            empty($input['password'])
        ) {
            return [
                'success' => false,
                'title'   => 'Kolom Wajib Diisi',
                'message' => 'Harap lengkapi seluruh formulir pendaftaran akun warga.',
            ];
        }

        if (strpos($input['email'], '@') === false) {
            return [
                'success' => false,
                'title'   => 'Format Email Salah',
                'message' => "Alamat email harus mengandung simbol '@'.",
            ];
        }

        if ($this->userModel->findByEmail($input['email']) !== null) {
            return [
                'success' => false,
                'title'   => 'Email Terdaftar',
                'message' => 'Email tersebut sudah digunakan oleh akun lain.',
            ];
        }

        $created = $this->userModel->createWarga($input);

        if (!$created) {
            return [
                'success' => false,
                'title'   => 'Registrasi Gagal',
                'message' => 'Terjadi kesalahan saat menyimpan data ke database.',
            ];
        }

        return [
            'success' => true,
            'title'   => 'Pendaftaran Berhasil',
            'message' => 'Akun warga berhasil dibuat! Silakan masuk menggunakan email dan password Anda.',
        ];
    }

    public static function requireRole(string $requiredRole): array
    {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }

        if ($_SESSION['user']['role'] !== $requiredRole) {
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }

        return $_SESSION['user'];
    }
}