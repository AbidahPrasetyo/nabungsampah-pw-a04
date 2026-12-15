<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\WargaController;
use App\Controllers\PengelolaController;

$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl   = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
define('BASE_URL', $baseUrl);

$page   = $_GET['page'] ?? 'login';
$method = $_SERVER['REQUEST_METHOD'];

switch ($page) {
    case 'login':
        $authController = new AuthController();
        if ($method === 'POST') {
            $authController->processLogin();
        } else {
            $authController->showAuthPage('login');
        }
        break;

    case 'register':
        $authController = new AuthController();
        if ($method === 'POST') {
            $authController->processRegister();
        } else {
            $authController->showAuthPage('register');
        }
        break;

    case 'logout':
        (new AuthController())->logout();
        break;

    case 'warga-dashboard':
        (new WargaController())->dashboard();
        break;

    case 'warga-request':
        $wargaController = new WargaController();
        if ($method === 'POST') {
            $wargaController->submitPickupRequest();
        } else {
            $wargaController->requestForm();
        }
        break;

    case 'warga-riwayat':
        (new WargaController())->riwayat();
        break;

    case 'warga-cetak-pdf':
        (new WargaController())->cetakPdf();
        break;

    case 'pengelola-dashboard':
        (new PengelolaController())->dashboard();
        break;

    case 'pengelola-store':
        if ($method === 'POST') {
            (new PengelolaController())->storeDirectDeposit();
        } else {
            header('Location: ' . BASE_URL . '/index.php?page=pengelola-dashboard');
            exit;
        }
        break;

    case 'pengelola-riwayat':
        (new PengelolaController())->riwayat();
        break;

    case 'kurir-dashboard':
    case 'admin-dashboard':
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }
        $roleName = htmlspecialchars(ucfirst($_SESSION['user']['role']));
        echo "<div style='font-family:Segoe UI,sans-serif;padding:40px;'>
                <h2>Dashboard {$roleName} - NabungSampah</h2>
                <p>Halo <b>" . htmlspecialchars($_SESSION['user']['nama']) . "</b>, halaman modul {$roleName} sedang disiapkan.</p>
                <a href='" . BASE_URL . "/index.php?page=logout'>Keluar</a>
              </div>";
        break;

    default:
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
}