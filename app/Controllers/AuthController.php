<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\AuthService;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService();
    }

    public function showAuthPage(string $activeTab = 'login'): void
    {
        if (isset($_SESSION['user'])) {
            $this->redirectByRole($_SESSION['user']['role']);
        }

        require __DIR__ . '/../../views/auth/index.php';
    }

    public function processLogin(): void
    {
        $email    = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => 'Kolom Wajib Diisi',
                'message' => 'Email dan password tidak boleh kosong.',
            ];
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }

        $result = $this->authService->attemptLogin($email, $password);

        if (!$result['success']) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => $result['title'],
                'message' => $result['message'],
            ];
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }

        $this->redirectByRole($result['role']);
    }

    public function processRegister(): void
    {
        $data = [
            'nama'     => trim($_POST['nama'] ?? ''),
            'no_hp'    => trim($_POST['no_hp'] ?? ''),
            'alamat'   => trim($_POST['alamat'] ?? ''),
            'email'    => trim($_POST['email'] ?? ''),
            'password' => trim($_POST['password'] ?? ''),
        ];

        $result = $this->authService->registerWarga($data);

        if (!$result['success']) {
            $_SESSION['flash'] = [
                'type'    => 'danger',
                'title'   => $result['title'],
                'message' => $result['message'],
            ];
            header('Location: ' . BASE_URL . '/index.php?page=register');
            exit;
        }

        $_SESSION['flash'] = [
            'type'    => 'success',
            'title'   => $result['title'],
            'message' => $result['message'],
        ];
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }

    private function redirectByRole(string $role): void
    {
        $routes = [
            'warga'     => '/index.php?page=warga-dashboard',
            'pengelola' => '/index.php?page=pengelola-dashboard',
            'kurir'     => '/index.php?page=kurir-dashboard',
            'admin'     => '/index.php?page=admin-dashboard',
        ];

        $target = $routes[$role] ?? '/index.php?page=login';
        header('Location: ' . BASE_URL . $target);
        exit;
    }
}