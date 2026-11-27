<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Exceptions\JadwalBentrokException;
use App\Exceptions\StokHabisException;
use App\Exceptions\ValidasiInputException;
use App\Models\Jadwal;
use App\Models\Lapangan;
use App\Models\LapanganSintetis;
use App\Models\LapanganVinyl;
use App\Models\Penyewa;
use App\Models\Perlengkapan;
use App\Models\Reservasi;

final class BookingController
{
    public function index(): void
    {
        $courts = Lapangan::getAllEntities();
        $equipment = (new Perlengkapan())->findAll('id_perlengkapan ASC');
        $jadwalModel = new Jadwal();
        $activeUser = (new Penyewa())->getActivePenyewa();
        $reservations = (new Reservasi())->getAllDetailed();
        $activeCount = count(array_filter($reservations, fn (array $r): bool => $r['status_reservasi'] === 'aktif'));

        $selectedCourtId = (int) ($_GET['lapangan'] ?? 1);
        $selectedDate = (string) ($_GET['tanggal'] ?? '2026-11-27');
        $bookedSlots = $jadwalModel->getBookedSlots($selectedCourtId, $selectedDate);

        $courtsPayload = array_map(static function (Lapangan $c): array {
            $base = [
                'id' => $c->getIdLapangan(),
                'nama' => $c->getNamaLapangan(),
                'lokasi' => $c->getLokasi(),
                'jenis' => $c->getJenisLapangan(),
                'hargaPerJam' => $c->getHargaPerJam(),
            ];
            if ($c instanceof LapanganVinyl) {
                $base['diskonPersen'] = $c->getDiskon();
                $base['ketebalanLantai'] = $c->getKetebalanLantai();
            } elseif ($c instanceof LapanganSintetis) {
                $base['biayaPerawatan'] = $c->getBiayaPerawatan();
                $base['jenisRumput'] = $c->getJenisRumput();
            }
            return $base;
        }, $courts);

        $pageTitle = 'Cek Jadwal & Booking — FUTSAL UIN RADEN INTAN';
        $activeView = 'booking';

        require dirname(__DIR__) . '/views/layouts/header.php';
        require dirname(__DIR__) . '/views/booking/index.php';
        require dirname(__DIR__) . '/views/layouts/footer.php';
    }

    public function slots(): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        $courtId = (int) ($_GET['lapangan'] ?? 1);
        $date = (string) ($_GET['tanggal'] ?? '2026-11-27');
        $jadwalModel = new Jadwal();

        echo json_encode([
            'ok' => true,
            'bookedSlots' => $jadwalModel->getBookedSlots($courtId, $date),
        ]);
    }

    public function submit(): void
    {
        header('Content-Type: application/json; charset=UTF-8');

        try {
            $raw = file_get_contents('php://input');
            $payload = is_string($raw) && $raw !== '' ? json_decode($raw, true) : $_POST;
            if (!is_array($payload)) {
                throw new ValidasiInputException('Data permintaan booking tidak valid.');
            }

            $penyewaModel = new Penyewa();
            $activeUser = $penyewaModel->getActivePenyewa();
            $penyewaModel->setIdAkun((int) ($activeUser['id_akun'] ?? 101));

            $idLapangan = (int) ($payload['id_lapangan'] ?? 1);
            $tanggalMain = (string) ($payload['tanggal_main'] ?? '');
            $slots = is_array($payload['slots'] ?? null) ? $payload['slots'] : [];
            $gearQty = is_array($payload['perlengkapan'] ?? null) ? $payload['perlengkapan'] : [];
            $metode = (string) ($payload['metode_bayar'] ?? 'QRIS Instan');

            $reservation = $penyewaModel->buatReservasi(
                $idLapangan,
                $tanggalMain,
                $slots,
                $gearQty,
                $metode
            );

            echo json_encode([
                'ok' => true,
                'message' => 'Reservasi berhasil dibuat!',
                'reservation' => $reservation,
            ]);
        } catch (JadwalBentrokException $e) {
            http_response_code(409);
            echo json_encode(['ok' => false, 'exception' => 'JadwalBentrokException', 'message' => $e->getMessage()]);
        } catch (StokHabisException $e) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'exception' => 'StokHabisException', 'message' => $e->getMessage()]);
        } catch (ValidasiInputException $e) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'exception' => 'ValidasiInputException', 'message' => $e->getMessage()]);
        }
    }
}
