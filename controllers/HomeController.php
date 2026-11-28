<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\SessionManager;
use App\Models\Jadwal;
use App\Models\Lapangan;
use App\Models\Perlengkapan;
use App\Models\Penyewa;
use App\Models\Reservasi;

final class HomeController
{
    public function index(): void
    {
        $courts = Lapangan::getAllEntities();
        $equipment = (new Perlengkapan())->findAll('id_perlengkapan ASC');
        $jadwalModel = new Jadwal();
        $today = date('Y-m-d');
        if ($today < '2026-11-27') {
            $today = '2026-11-27';
        }

        $bookedVinyl = count($jadwalModel->getBookedSlots(1, '2026-11-27'));
        $bookedSintetis = count($jadwalModel->getBookedSlots(2, '2026-11-27'));
        $totalSlots = count(Jadwal::TIME_SLOTS);

        $activeUser = (new Penyewa())->getActivePenyewa();
        $authUser = SessionManager::getAuthUser();
        $reservations = (new Reservasi())->getAllDetailed();
        $activeCount = ($authUser !== null && ($authUser['role'] ?? '') === 'penyewa')
            ? count(array_filter(
                $reservations,
                static fn (array $r): bool => $r['status_reservasi'] === 'aktif'
                    && ((int) ($r['id_penyewa'] ?? 0) === (int) $authUser['id_akun']
                        || strcasecmp((string) ($r['nama_penyewa'] ?? ''), (string) $authUser['nama']) === 0)
            ))
            : 0;

        $pageTitle = 'FUTSAL UIN RADEN INTAN — Sistem Penyewaan Lapangan Futsal';
        $activeView = 'beranda';

        require dirname(__DIR__) . '/views/layouts/header.php';
        require dirname(__DIR__) . '/views/home/index.php';
        require dirname(__DIR__) . '/views/layouts/footer.php';
    }
}
