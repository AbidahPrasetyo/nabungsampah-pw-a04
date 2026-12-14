<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\WargaController;
use App\Controllers\AdminController;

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
    case 'kurir-dashboard':
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }
        $roleName = htmlspecialchars(ucfirst($_SESSION['user']['role']));
        echo "<div style='font-family:Segoe UI,sans-serif;padding:40px;'>
                <h2>Dashboard {$roleName} - NabungSampah</h2>
                <p>Halo <b>" . htmlspecialchars($_SESSION['user']['nama']) . "</b>, modul {$roleName} dikembangkan pada branch Baarigh.</p>
                <a href='" . BASE_URL . "/index.php?page=logout'>Keluar</a>
              </div>";
        break;

    case 'admin-dashboard':
        (new AdminController())->usersDashboard();
        break;

    case 'admin-user-store':
        if ($method === 'POST') {
            (new AdminController())->storeUser();
        } else {
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }
        break;

    case 'admin-user-update':
        if ($method === 'POST') {
            (new AdminController())->updateUser();
        } else {
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }
        break;

    case 'admin-user-unblock':
        if ($method === 'POST') {
            (new AdminController())->unblockUser();
        } else {
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }
        break;

    case 'admin-user-delete':
        if ($method === 'POST') {
            (new AdminController())->deleteUser();
        } else {
            header('Location: ' . BASE_URL . '/index.php?page=admin-dashboard');
            exit;
        }
        break;

    case 'admin-tarif-monitoring':
        (new AdminController())->tarifMonitoring();
        break;

    case 'admin-tarif-store':
        if ($method === 'POST') {
            (new AdminController())->storeTariff();
        } else {
            header('Location: ' . BASE_URL . '/index.php?page=admin-tarif-monitoring');
            exit;
        }
        break;

    case 'admin-tarif-update':
        if ($method === 'POST') {
            (new AdminController())->updateTariff();
        } else {
            header('Location: ' . BASE_URL . '/index.php?page=admin-tarif-monitoring');
            exit;
        }
        break;

    case 'admin-tarif-delete':
        if ($method === 'POST') {
            (new AdminController())->deleteTariff();
        } else {
            header('Location: ' . BASE_URL . '/index.php?page=admin-tarif-monitoring');
            exit;
        }
        break;

    default:
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
}