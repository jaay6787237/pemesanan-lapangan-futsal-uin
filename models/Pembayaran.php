<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Interfaces\PembayaranInterface;

/**
 * Pembayaran extends BaseModel and implements PembayaranInterface
 */
final class Pembayaran extends BaseModel implements PembayaranInterface
{
    protected string $table = 'pembayaran';
    protected string $primaryKey = 'id_pembayaran';

    private int $idPembayaran = 0;
    private int $idReservasi = 0;
    private string $metode = 'QRIS Instan';
    private float $jumlah = 0.0;
    private string $status = 'pending';
    private ?string $tanggalBayar = null;

    public function getIdPembayaran(): int
    {
        return $this->idPembayaran;
    }

    public function getIdReservasi(): int
    {
        return $this->idReservasi;
    }

    public function setIdReservasi(int $idReservasi): void
    {
        $this->idReservasi = $idReservasi;
    }

    public function getMetode(): string
    {
        return $this->metode;
    }

    public function setMetode(string $metode): void
    {
        $this->metode = trim($metode);
    }

    public function getJumlah(): float
    {
        return $this->jumlah;
    }

    public function setJumlah(float $jumlah): void
    {
        $this->jumlah = max(0.0, $jumlah);
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getTanggalBayar(): ?string
    {
        return $this->tanggalBayar;
    }

    public function prosesBayar(): bool
    {
        $this->status = $this->metode === 'Tunai di Lokasi' ? 'pending' : 'lunas';
        $this->tanggalBayar = $this->status === 'lunas' ? date('Y-m-d H:i:s') : null;

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            $nextId = count($store['pembayaran']) + 1;
            $this->idPembayaran = $nextId;
            $store['pembayaran'][] = [
                'id_pembayaran' => $nextId,
                'id_reservasi' => $this->idReservasi,
                'metode' => $this->metode,
                'jumlah' => $this->jumlah,
                'status' => $this->status,
                'tanggal_bayar' => $this->tanggalBayar,
            ];
            return true;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO pembayaran (id_reservasi, metode, jumlah, status, tanggal_bayar)
             VALUES (:id_reservasi, :metode, :jumlah, :status, :tanggal_bayar)'
        );
        $stmt->execute([
            ':id_reservasi' => $this->idReservasi,
            ':metode' => $this->metode,
            ':jumlah' => $this->jumlah,
            ':status' => $this->status,
            ':tanggal_bayar' => $this->tanggalBayar,
        ]);
        $this->idPembayaran = $this->database->lastInsertId($this->table, $this->primaryKey);
        return $this->idPembayaran > 0;
    }

    public function markPaidByReservasi(int $idReservasi): bool
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['pembayaran'] as &$row) {
                if ((int) $row['id_reservasi'] === $idReservasi) {
                    $row['status'] = 'lunas';
                    $row['tanggal_bayar'] = date('Y-m-d H:i:s');
                    return true;
                }
            }
            return false;
        }

        $stmt = $this->db->prepare(
            "UPDATE pembayaran SET status = 'lunas', tanggal_bayar = CURRENT_TIMESTAMP WHERE id_reservasi = :id_reservasi"
        );
        return $stmt->execute([':id_reservasi' => $idReservasi]);
    }

    public function markCancelledByReservasi(int $idReservasi): void
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['pembayaran'] as &$row) {
                if ((int) $row['id_reservasi'] === $idReservasi) {
                    $row['status'] = 'gagal';
                    return;
                }
            }
            return;
        }

        $stmt = $this->db->prepare("UPDATE pembayaran SET status = 'gagal' WHERE id_reservasi = :id_reservasi");
        $stmt->execute([':id_reservasi' => $idReservasi]);
    }
}
