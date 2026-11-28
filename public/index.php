<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/core/Autoloader.php';

use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;
use App\Controllers\RiwayatController;
use App\Core\Autoloader;
use App\Core\Router;
use App\Core\SessionManager;

Autoloader::register();
SessionManager::start();

$router = new Router();

// Web views
$router->get('/', [HomeController::class, 'index']);
$router->get('/booking', [BookingController::class, 'index']);
$router->get('/riwayat', [RiwayatController::class, 'index']);
$router->get('/admin', [AdminController::class, 'index']);

// Auth views & POST handlers
$router->get('/login', [AuthController::class, 'showLoginPelanggan']);
$router->post('/login', [AuthController::class, 'loginPelanggan']);
$router->get('/register', [AuthController::class, 'showRegisterPelanggan']);
$router->post('/register', [AuthController::class, 'registerPelanggan']);
$router->get('/admin/login', [AuthController::class, 'showLoginAdmin']);
$router->post('/admin/login', [AuthController::class, 'loginAdmin']);
$router->get('/logout', [AuthController::class, 'logout']);
$router->post('/logout', [AuthController::class, 'logout']);

// Protected role-based dashboards
$router->get('/pelanggan/dashboard', [DashboardController::class, 'pelangganDashboard']);
$router->get('/admin/dashboard', [DashboardController::class, 'adminDashboard']);

// Auth & DB Status API endpoints
$router->get('/api/db-status', [AuthController::class, 'dbStatus']);
$router->post('/api/auth/login-pelanggan', [AuthController::class, 'loginPelanggan']);
$router->post('/api/auth/register', [AuthController::class, 'registerPelanggan']);
$router->post('/api/auth/login-admin', [AuthController::class, 'loginAdmin']);
$router->post('/api/auth/logout', [AuthController::class, 'logout']);

// Booking API endpoints
$router->get('/api/booking/slots', [BookingController::class, 'slots']);
$router->post('/api/booking/submit', [BookingController::class, 'submit']);

// Tenant endpoints
$router->post('/api/riwayat/cancel', [RiwayatController::class, 'cancel']);
$router->post('/api/profile/update', [RiwayatController::class, 'updateProfile']);

// Admin endpoints
$router->post('/api/admin/confirm-payment', [AdminController::class, 'confirmPayment']);
$router->post('/api/admin/update-court', [AdminController::class, 'updateCourt']);
$router->post('/api/admin/adjust-stock', [AdminController::class, 'adjustStock']);
$router->get('/admin/export-csv', [AdminController::class, 'exportCsvAction']);
$router->get('/admin/export-pdf', [AdminController::class, 'exportPdfAction']);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$router->dispatch($method, $uri);
