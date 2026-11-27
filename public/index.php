<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/core/Autoloader.php';

use App\Controllers\AdminController;
use App\Controllers\BookingController;
use App\Controllers\HomeController;
use App\Controllers\RiwayatController;
use App\Core\Autoloader;
use App\Core\Router;

Autoloader::register();

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    session_start();
}

$router = new Router();

// Web views
$router->get('/', [HomeController::class, 'index']);
$router->get('/booking', [BookingController::class, 'index']);
$router->get('/riwayat', [RiwayatController::class, 'index']);
$router->get('/admin', [AdminController::class, 'index']);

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
