<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\SessionManager;
use App\Exceptions\ValidasiInputException;
use App\Interfaces\ExportableInterface;
use App\Models\Admin;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use App\Models\Perlengkapan;
use App\Models\Reservasi;

final class AdminController implements ExportableInterface
{
    public function index(): void
    {
        $activeUser = SessionManager::requireRole('admin', '/admin/login');
        $reservations = (new Reservasi())->getAllDetailed();
        $courts = Lapangan::getAllEntities();
        $equipment = (new Perlengkapan())->findAll('id_perlengkapan ASC');

        $activeCount = count(array_filter($reservations, fn (array $r): bool => $r['status_reservasi'] === 'aktif'));
        $paidRevenue = array_reduce($reservations, static function (float $carry, array $item): float {
            if ($item['status_pembayaran'] === 'lunas' && $item['status_reservasi'] !== 'batal') {
                return $carry + (float) $item['total_biaya'];
            }
            return $carry;
        }, 0.0);
        $totalStock = array_reduce($equipment, static fn (int $carry, array $eq): int => $carry + (int) $eq['stok'], 0);

        $pageTitle = 'Panel Admin — FUTSAL UIN RADEN INTAN';
        $activeView = 'admin';

        require dirname(__DIR__) . '/views/layouts/header.php';
        require dirname(__DIR__) . '/views/admin/index.php';
        require dirname(__DIR__) . '/views/layouts/footer.php';
    }

    private function guardAdminApi(): bool
    {
        if (!SessionManager::hasRole('admin')) {
            http_response_code(403);
            header('Content-Type: application/json; charset=UTF-8');
            echo json_encode(['ok' => false, 'message' => 'Akses ditolak: Silakan masuk sebagai Administrator.']);
            return false;
        }
        return true;
    }

    public function confirmPayment(): void
    {
        if (!$this->guardAdminApi()) {
            return;
        }
        header('Content-Type: application/json; charset=UTF-8');
        $raw = file_get_contents('php://input');
        $payload = is_string($raw) && $raw !== '' ? json_decode($raw, true) : $_POST;
        $kode = trim((string) ($payload['kode_booking'] ?? ''));

        $res = (new Reservasi())->findDetailedByCode($kode);
        if ($res === null) {
            http_response_code(404);
            echo json_encode(['ok' => false, 'message' => 'Reservasi tidak ditemukan.']);
            return;
        }

        $ok = (new Pembayaran())->markPaidByReservasi((int) $res['id_reservasi']);
        echo json_encode([
            'ok' => $ok,
            'message' => $ok ? "Reservasi #{$kode} telah ditandai Lunas." : 'Gagal mengonfirmasi pembayaran.',
        ]);
    }

    public function updateCourt(): void
    {
        if (!$this->guardAdminApi()) {
            return;
        }
        header('Content-Type: application/json; charset=UTF-8');
        try {
            $raw = file_get_contents('php://input');
            $payload = is_string($raw) && $raw !== '' ? json_decode($raw, true) : $_POST;

            $idLapangan = (int) ($payload['id_lapangan'] ?? 0);
            $harga = (float) ($payload['harga_per_jam'] ?? 0);
            $extra = (float) ($payload['nilai_tambahan'] ?? 0);

            $ok = (new Admin())->kelolaLapangan($idLapangan, $harga, $extra);
            echo json_encode(['ok' => $ok, 'message' => 'Pengaturan lapangan berhasil diperbarui.']);
        } catch (ValidasiInputException $e) {
            http_response_code(400);
            echo json_encode(['ok' => false, 'message' => $e->getMessage()]);
        }
    }

    public function adjustStock(): void
    {
        if (!$this->guardAdminApi()) {
            return;
        }
        header('Content-Type: application/json; charset=UTF-8');
        $raw = file_get_contents('php://input');
        $payload = is_string($raw) && $raw !== '' ? json_decode($raw, true) : $_POST;

        $idPerlengkapan = (int) ($payload['id_perlengkapan'] ?? 0);
        $delta = (int) ($payload['delta'] ?? 0);
        $newStock = (new Perlengkapan())->adjustStock($idPerlengkapan, $delta);

        echo json_encode(['ok' => true, 'stok' => $newStock]);
    }

    public function exportCsvAction(): void
    {
        SessionManager::requireRole('admin', '/admin/login');
        $csv = $this->exportToCSV();
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="laporan-reservasi-futsal-uin-raden-intan.csv"');
        echo $csv;
    }

    public function exportPdfAction(): void
    {
        SessionManager::requireRole('admin', '/admin/login');
        header('Content-Type: text/html; charset=UTF-8');
        echo $this->exportToPDF();
    }

    public function exportToCSV(): string
    {
        $rows = (new Reservasi())->getAllDetailed();
        $out = fopen('php://temp', 'r+');
        if ($out === false) {
            return '';
        }

        fputcsv($out, [
            'Kode Booking',
            'Penyewa',
            'Lapangan',
            'Jenis',
            'Tanggal Main',
            'Slot Jam',
            'Durasi (Jam)',
            'Total Biaya',
            'Metode Bayar',
            'Status Bayar',
            'Status Reservasi',
        ]);

        foreach ($rows as $r) {
            fputcsv($out, [
                $r['kode_booking'],
                $r['nama_penyewa'],
                $r['nama_lapangan'],
                $r['jenis_lapangan'],
                $r['tanggal_main'],
                $r['slot_jam'],
                $r['durasi'],
                $r['total_biaya'],
                $r['metode_bayar'],
                $r['status_pembayaran'],
                $r['status_reservasi'],
            ]);
        }

        rewind($out);
        $csv = stream_get_contents($out) ?: '';
        fclose($out);
        return $csv;
    }

    public function exportToPDF(): string
    {
        $rows = (new Reservasi())->getAllDetailed();
        $totalOmzet = 0.0;
        foreach ($rows as $r) {
            if ($r['status_pembayaran'] === 'lunas' && $r['status_reservasi'] !== 'batal') {
                $totalOmzet += (float) $r['total_biaya'];
            }
        }

        ob_start();
        require dirname(__DIR__) . '/views/admin/pdf_report.php';
        return (string) ob_get_clean();
    }
}
