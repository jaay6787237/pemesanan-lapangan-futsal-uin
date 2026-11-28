<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\SessionManager;
use App\Exceptions\ValidasiInputException;
use App\Models\Penyewa;
use App\Models\Reservasi;

final class RiwayatController
{
    public function index(): void
    {
        $authUser = SessionManager::requireRole('penyewa', '/login');
        $penyewaModel = new Penyewa();
        $activeUser = $penyewaModel->getActivePenyewa();
        $allReservations = (new Reservasi())->getAllDetailed();
        $reservations = array_values(array_filter(
            $allReservations,
            static fn (array $r): bool => (int) ($r['id_penyewa'] ?? 0) === (int) $authUser['id_akun']
                || strcasecmp((string) ($r['nama_penyewa'] ?? ''), (string) $authUser['nama']) === 0
        ));
        $activeCount = count(array_filter($reservations, static fn (array $r): bool => $r['status_reservasi'] === 'aktif'));
        $featuredActive = null;
        foreach ($reservations as $res) {
            if ($res['status_reservasi'] === 'aktif') {
                $featuredActive = $res;
                break;
            }
        }

        $pageTitle = 'Riwayat & E-Ticket — FUTSAL UIN RADEN INTAN';
        $activeView = 'riwayat';

        require dirname(__DIR__) . '/views/layouts/header.php';
        require dirname(__DIR__) . '/views/riwayat/index.php';
        require dirname(__DIR__) . '/views/layouts/footer.php';
    }

    public function cancel(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        $authUser = SessionManager::getAuthUser();
        if ($authUser === null || ($authUser['role'] ?? '') !== 'penyewa') {
            http_response_code(401);
            echo json_encode(['ok' => false, 'message' => 'Silakan masuk sebagai pelanggan terlebih dahulu.']);
            return;
        }

        $raw = file_get_contents('php://input');
        $payload = is_string($raw) && $raw !== '' ? json_decode($raw, true) : $_POST;
        $kode = trim((string) ($payload['kode_booking'] ?? ''));

        if ($kode === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'Kode booking wajib disertakan.']);
            return;
        }

        $reservasiModel = new Reservasi();
        $owned = false;
        foreach ($reservasiModel->getAllDetailed() as $r) {
            if (
                strcasecmp((string) ($r['kode_booking'] ?? ''), $kode) === 0
                && (
                    (int) ($r['id_penyewa'] ?? 0) === (int) $authUser['id_akun']
                    || strcasecmp((string) ($r['nama_penyewa'] ?? ''), (string) $authUser['nama']) === 0
                )
            ) {
                $owned = true;
                break;
            }
        }

        if (!$owned) {
            http_response_code(403);
            echo json_encode(['ok' => false, 'message' => 'Anda tidak memiliki akses untuk membatalkan reservasi ini.']);
            return;
        }

        $ok = $reservasiModel->cancelByCode($kode);
        echo json_encode([
            'ok' => $ok,
            'message' => $ok
                ? "Reservasi #{$kode} dibatalkan dan slot jadwal kembali tersedia."
                : 'Reservasi tidak ditemukan atau sudah dibatalkan.',
        ]);
    }

    public function updateProfile(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        $authUser = SessionManager::getAuthUser();
        if ($authUser === null || ($authUser['role'] ?? '') !== 'penyewa') {
            http_response_code(401);
            echo json_encode(['ok' => false, 'message' => 'Silakan masuk sebagai pelanggan terlebih dahulu.']);
            return;
        }

        try {
            $raw = file_get_contents('php://input');
            $payload = is_string($raw) && $raw !== '' ? json_decode($raw, true) : $_POST;

            $penyewa = new Penyewa();
            $updated = $penyewa->updateProfile(
                (int) $authUser['id_akun'],
                (string) ($payload['nama'] ?? ''),
                (string) ($payload['email'] ?? ''),
                (string) ($payload['no_hp'] ?? '')
            );

            echo json_encode(['ok' => true, 'user' => $updated]);
        } catch (ValidasiInputException $e) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
        }
    }
}
