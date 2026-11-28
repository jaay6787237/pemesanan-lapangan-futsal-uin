<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Exceptions\ValidasiInputException;
use Throwable;

/**
 * Reservasi extends BaseModel
 * Orchestrates full transactional booking creation, cost calculation, and cancellation.
 */
final class Reservasi extends BaseModel
{
    protected string $table = 'reservasi';
    protected string $primaryKey = 'id_reservasi';

    private int $idReservasi = 0;
    private string $kodeBooking = '';
    private int $idPenyewa = 0;
    private int $idLapangan = 0;
    private string $tanggalMain = '';
    private string $slotJam = '';
    private int $durasi = 0;
    private float $totalBiaya = 0.0;
    private string $statusReservasi = 'aktif';

    public function getIdReservasi(): int
    {
        return $this->idReservasi;
    }

    public function getKodeBooking(): string
    {
        return $this->kodeBooking;
    }

    public function getTotalBiaya(): float
    {
        return $this->totalBiaya;
    }

    public function getStatusReservasi(): string
    {
        return $this->statusReservasi;
    }

    /**
     * @param array<int, string> $slots
     * @param array<int, int> $perlengkapanQty Map of [id_perlengkapan => qty]
     * @return array<string, mixed>
     */
    public function createTransaction(
        int $idPenyewa,
        int $idLapangan,
        string $tanggalMain,
        array $slots,
        array $perlengkapanQty,
        string $metodeBayar
    ): array {
        $slots = array_values(array_unique(array_filter(array_map('trim', $slots))));
        sort($slots);

        if (count($slots) === 0) {
            throw new ValidasiInputException('Silakan pilih minimal 1 slot jam bermain sebelum melakukan pembayaran.');
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalMain)) {
            throw new ValidasiInputException('Format tanggal pertandingan tidak valid.');
        }

        $allowedMethods = ['QRIS Instan', 'Transfer Bank', 'Tunai di Lokasi'];
        if (!in_array($metodeBayar, $allowedMethods, true)) {
            $metodeBayar = 'QRIS Instan';
        }

        $lapangan = Lapangan::findEntityById($idLapangan);
        if ($lapangan === null) {
            throw new ValidasiInputException('Lapangan yang dipilih tidak ditemukan.');
        }

        $jadwalModel = new Jadwal();
        $perlengkapanModel = new Perlengkapan();
        $detailModel = new DetailSewa();
        $pembayaranModel = new Pembayaran();

        $useTransaction = !$this->isFallback() && $this->db !== null;
        if ($useTransaction) {
            $this->db->beginTransaction();
        }

        try {
            $jadwalModel->assertSlotsAvailable($idLapangan, $tanggalMain, $slots);

            $durasi = count($slots);
            $biayaLapangan = $lapangan->hitungBiaya($durasi);
            $biayaPerlengkapan = 0.0;
            $rentedItems = [];

            foreach ($perlengkapanQty as $eqIdRaw => $qtyRaw) {
                $eqId = (int) $eqIdRaw;
                $qty = (int) $qtyRaw;
                if ($qty <= 0) {
                    continue;
                }
                $eqRow = $perlengkapanModel->decrementStock($eqId, $qty);
                $subtotal = (float) $eqRow['harga_sewa'] * $qty;
                $biayaPerlengkapan += $subtotal;
                $rentedItems[] = [
                    'id_perlengkapan' => $eqId,
                    'nama' => (string) $eqRow['nama'],
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ];
            }

            $totalBiaya = $biayaLapangan + $biayaPerlengkapan;
            $slotJamText = implode(', ', $slots);
            $kodeBooking = $this->generateKodeBooking();

            if ($this->isFallback()) {
                $store = &$this->database->getFallbackStore();
                $newId = count($store['reservasi']) + 1;
                $store['reservasi'][] = [
                    'id_reservasi' => $newId,
                    'kode_booking' => $kodeBooking,
                    'id_penyewa' => $idPenyewa,
                    'id_lapangan' => $idLapangan,
                    'tanggal_main' => $tanggalMain,
                    'slot_jam' => $slotJamText,
                    'durasi' => $durasi,
                    'total_biaya' => $totalBiaya,
                    'status_reservasi' => 'aktif',
                ];
                $this->idReservasi = $newId;
            } else {
                $stmt = $this->db->prepare(
                    'INSERT INTO reservasi (kode_booking, id_penyewa, id_lapangan, tanggal_main, slot_jam, durasi, total_biaya, status_reservasi)
                     VALUES (:kode, :id_penyewa, :id_lapangan, :tanggal, :slot_jam, :durasi, :total, :status)'
                );
                $stmt->execute([
                    ':kode' => $kodeBooking,
                    ':id_penyewa' => $idPenyewa,
                    ':id_lapangan' => $idLapangan,
                    ':tanggal' => $tanggalMain,
                    ':slot_jam' => $slotJamText,
                    ':durasi' => $durasi,
                    ':total' => $totalBiaya,
                    ':status' => 'aktif',
                ]);
                $this->idReservasi = $this->database->lastInsertId($this->table, $this->primaryKey);
            }

            foreach ($rentedItems as $item) {
                $detailModel->createRecord(
                    $this->idReservasi,
                    (int) $item['id_perlengkapan'],
                    (int) $item['qty'],
                    (float) $item['subtotal']
                );
            }

            $jadwalModel->lockSlots($idLapangan, $tanggalMain, $slots);

            $pembayaranModel->setIdReservasi($this->idReservasi);
            $pembayaranModel->setMetode($metodeBayar);
            $pembayaranModel->setJumlah($totalBiaya);
            $pembayaranModel->prosesBayar();

            if ($useTransaction) {
                $this->db->commit();
            }

            return $this->findDetailedByCode($kodeBooking) ?? [
                'kode_booking' => $kodeBooking,
                'total_biaya' => $totalBiaya,
                'status_reservasi' => 'aktif',
                'status_pembayaran' => $pembayaranModel->getStatus(),
            ];
        } catch (Throwable $e) {
            if ($useTransaction && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    public function cancelByCode(string $kodeBooking): bool
    {
        $record = $this->findDetailedByCode($kodeBooking);
        if ($record === null || $record['status_reservasi'] !== 'aktif') {
            return false;
        }

        $idReservasi = (int) $record['id_reservasi'];
        $idLapangan = (int) $record['id_lapangan'];
        $tanggalMain = (string) $record['tanggal_main'];
        $slots = array_values(array_filter(array_map('trim', explode(',', (string) $record['slot_jam']))));

        $jadwalModel = new Jadwal();
        $perlengkapanModel = new Perlengkapan();
        $detailModel = new DetailSewa();
        $pembayaranModel = new Pembayaran();

        $useTransaction = !$this->isFallback() && $this->db !== null;
        if ($useTransaction) {
            $this->db->beginTransaction();
        }

        try {
            if ($this->isFallback()) {
                $store = &$this->database->getFallbackStore();
                foreach ($store['reservasi'] as &$row) {
                    if ($row['kode_booking'] === $kodeBooking) {
                        $row['status_reservasi'] = 'batal';
                        break;
                    }
                }
            } else {
                $stmt = $this->db->prepare(
                    "UPDATE reservasi SET status_reservasi = 'batal' WHERE id_reservasi = :id"
                );
                $stmt->execute([':id' => $idReservasi]);
            }

            $pembayaranModel->markCancelledByReservasi($idReservasi);
            $jadwalModel->releaseSlots($idLapangan, $tanggalMain, $slots);

            foreach ($detailModel->findByReservasi($idReservasi) as $detail) {
                $perlengkapanModel->restoreStock((int) $detail['id_perlengkapan'], (int) $detail['jumlah']);
            }

            if ($useTransaction) {
                $this->db->commit();
            }
            return true;
        } catch (Throwable $e) {
            if ($useTransaction && $this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getAllDetailed(): array
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            $akunMap = [];
            foreach ($store['akun'] as $a) {
                $akunMap[(int) $a['id_akun']] = $a['nama'];
            }
            $lapanganMap = [];
            foreach ($store['lapangan'] as $l) {
                $lapanganMap[(int) $l['id_lapangan']] = $l;
            }
            $payMap = [];
            foreach ($store['pembayaran'] as $p) {
                $payMap[(int) $p['id_reservasi']] = $p;
            }

            $detailModel = new DetailSewa();
            $rows = [];
            foreach (array_reverse($store['reservasi']) as $r) {
                $idRes = (int) $r['id_reservasi'];
                $lap = $lapanganMap[(int) $r['id_lapangan']] ?? ['nama_lapangan' => 'Lapangan', 'jenis_lapangan' => 'vinyl'];
                $pay = $payMap[$idRes] ?? ['metode' => 'QRIS Instan', 'status' => 'pending'];
                $rows[] = array_merge($r, [
                    'nama_penyewa' => $akunMap[(int) $r['id_penyewa']] ?? 'Penyewa',
                    'nama_lapangan' => $lap['nama_lapangan'],
                    'jenis_lapangan' => $lap['jenis_lapangan'],
                    'metode_bayar' => $pay['metode'],
                    'status_pembayaran' => $pay['status'],
                    'perlengkapan' => $detailModel->findByReservasi($idRes),
                ]);
            }
            return $rows;
        }

        $sql = 'SELECT r.*, a.nama AS nama_penyewa, l.nama_lapangan, l.jenis_lapangan,
                       COALESCE(p.metode, \'QRIS Instan\') AS metode_bayar,
                       COALESCE(p.status, \'pending\') AS status_pembayaran
                FROM reservasi r
                JOIN akun a ON a.id_akun = r.id_penyewa
                JOIN lapangan l ON l.id_lapangan = r.id_lapangan
                LEFT JOIN pembayaran p ON p.id_reservasi = r.id_reservasi
                ORDER BY r.id_reservasi DESC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        $rows = $stmt->fetchAll();

        $detailModel = new DetailSewa();
        foreach ($rows as &$row) {
            $row['perlengkapan'] = $detailModel->findByReservasi((int) $row['id_reservasi']);
        }
        return $rows;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findDetailedByCode(string $kodeBooking): ?array
    {
        foreach ($this->getAllDetailed() as $row) {
            if ($row['kode_booking'] === $kodeBooking) {
                return $row;
            }
        }
        return null;
    }

    private function generateKodeBooking(): string
    {
        $all = $this->findAll();
        $maxSeq = 90;
        foreach ($all as $row) {
            $id = (int) ($row['id_reservasi'] ?? 0);
            if ($id + 90 > $maxSeq) {
                $maxSeq = $id + 90;
            }
        }
        $num = max($maxSeq, 90 + count($all));
        $year = date('Y');
        $candidate = sprintf('RSV-%s-%03d', $year, $num);
        while ($this->findDetailedByCode($candidate) !== null) {
            $num++;
            $candidate = sprintf('RSV-%s-%03d', $year, $num);
        }
        return $candidate;
    }
}
