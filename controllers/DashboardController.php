<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Config\Database;
use App\Core\SessionManager;
use App\Models\Admin;
use App\Models\Lapangan;
use App\Models\Perlengkapan;
use App\Models\Reservasi;

final class DashboardController
{
    public function pelangganDashboard(): void
    {
        $authUser = SessionManager::requireRole('penyewa', '/login');
        $reservations = (new Reservasi())->getAllDetailed();
        $userReservations = array_values(array_filter(
            $reservations,
            static fn (array $r): bool => (int) ($r['id_penyewa'] ?? 0) === (int) $authUser['id_akun']
                || strcasecmp((string) ($r['nama_penyewa'] ?? ''), (string) $authUser['nama']) === 0
        ));

        $activeTickets = array_values(array_filter(
            $userReservations,
            static fn (array $r): bool => ($r['status_reservasi'] ?? '') === 'aktif'
        ));
        $featuredTicket = $activeTickets[0] ?? ($userReservations[0] ?? null);
        $activeCount = count($activeTickets);

        $courts = Lapangan::getAllEntities();
        $flash = SessionManager::consumeFlash();
        $csrfToken = SessionManager::getCsrfToken();
        $dbStatusLabel = Database::getInstance()->getConnectionStatusLabel();
        $isNeonLive = Database::getInstance()->isNeonConnected();

        $pageTitle = 'Dashboard Pelanggan — FUTSAL UIN RADEN INTAN';
        require dirname(__DIR__) . '/views/pelanggan/dashboard.php';
    }

    public function adminDashboard(): void
    {
        $authUser = SessionManager::requireRole('admin', '/admin/login');
        $adminModel = new Admin();
        $registeredUsers = $adminModel->findAllUsers();
        $reservations = (new Reservasi())->getAllDetailed();
        $courts = Lapangan::getAllEntities();
        $equipment = (new Perlengkapan())->findAll('id_perlengkapan ASC');

        $activeCount = count(array_filter($reservations, static fn (array $r): bool => $r['status_reservasi'] === 'aktif'));
        $paidRevenue = array_reduce($reservations, static function (float $carry, array $item): float {
            if ($item['status_pembayaran'] === 'lunas' && $item['status_reservasi'] !== 'batal') {
                return $carry + (float) $item['total_biaya'];
            }
            return $carry;
        }, 0.0);
        $totalStock = array_reduce($equipment, static fn (int $carry, array $eq): int => $carry + (int) $eq['stok'], 0);

        $flash = SessionManager::consumeFlash();
        $csrfToken = SessionManager::getCsrfToken();
        $dbStatusLabel = Database::getInstance()->getConnectionStatusLabel();
        $isNeonLive = Database::getInstance()->isNeonConnected();

        $pageTitle = 'Dashboard Administrator — FUTSAL UIN RADEN INTAN';
        require dirname(__DIR__) . '/views/admin/dashboard.php';
    }
}
