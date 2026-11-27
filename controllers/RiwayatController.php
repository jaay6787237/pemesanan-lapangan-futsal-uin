<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Exceptions\ValidasiInputException;
use App\Models\Penyewa;
use App\Models\Reservasi;

final class RiwayatController
{
    public function index(): void
    {
        $penyewaModel = new Penyewa();
        $activeUser = $penyewaModel->getActivePenyewa();
        $reservations = (new Reservasi())->getAllDetailed();
        $activeCount = count(array_filter($reservations, fn (array $r): bool => $r['status_reservasi'] === 'aktif'));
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

        $raw = file_get_contents('php://input');
        $payload = is_string($raw) && $raw !== '' ? json_decode($raw, true) : $_POST;
        $kode = trim((string) ($payload['kode_booking'] ?? ''));

        if ($kode === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => 'Kode booking wajib disertakan.']);
            return;
        }

        $ok = (new Reservasi())->cancelByCode($kode);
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

        try {
            $raw = file_get_contents('php://input');
            $payload = is_string($raw) && $raw !== '' ? json_decode($raw, true) : $_POST;

            $penyewa = new Penyewa();
            $active = $penyewa->getActivePenyewa();
            $updated = $penyewa->updateProfile(
                (int) ($active['id_akun'] ?? 101),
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
