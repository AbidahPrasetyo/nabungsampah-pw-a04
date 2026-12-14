<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/vendor/autoload.php';

use App\Controllers\AuthController;
use App\Controllers\WargaController;

// Deteksi otomatis Base URL agar berjalan di folder htdocs/laragon mana pun
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$baseUrl   = ($scriptDir === '/' || $scriptDir === '.') ? '' : rtrim($scriptDir, '/');
define('BASE_URL', $baseUrl);

$page   = $_GET['page'] ?? 'login';
$method = $_SERVER['REQUEST_METHOD'];

$authController  = new AuthController();
$wargaController = new WargaController();

switch ($page) {
    // --- RUTE AUTENTIKASI ---
    case 'login':
        if ($method === 'POST') {
            $authController->processLogin();
        } else {
            $authController->showAuthPage('login');
        }
        break;

    case 'register':
        if ($method === 'POST') {
            $authController->processRegister();
        } else {
            $authController->showAuthPage('register');
        }
        break;

    case 'logout':
        $authController->logout();
        break;

    // --- RUTE ROLE WARGA ---
    case 'warga-dashboard':
        $wargaController->dashboard();
        break;

    case 'warga-request':
        if ($method === 'POST') {
            $wargaController->submitPickupRequest();
        } else {
            $wargaController->requestForm();
        }
        break;

    case 'warga-riwayat':
        $wargaController->riwayat();
        break;

    case 'warga-cetak-pdf':
        $wargaController->cetakPdf();
        break;

    // --- PLACEHOLDER RUTE ROLE LAIN (DIKERJAKAN BAARIGH & LUKMAN) ---
    case 'pengelola-dashboard':
    case 'kurir-dashboard':
    case 'admin-dashboard':
        if (!isset($_SESSION['user'])) {
            header('Location: ' . BASE_URL . '/index.php?page=login');
            exit;
        }
        $roleName = htmlspecialchars(ucfirst($_SESSION['user']['role']));
        echo "<div style='font-family:Segoe UI,sans-serif;padding:40px;'>
                <h2>Dashboard {$roleName} - NabungSampah</h2>
                <p>Halo <b>" . htmlspecialchars($_SESSION['user']['nama']) . "</b>, modul tampilan role ini sedang diintegrasikan pada branch anggota tim.</p>
                <a href='" . BASE_URL . "/index.php?page=logout'>Keluar</a>
              </div>";
        break;

    default:
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
}