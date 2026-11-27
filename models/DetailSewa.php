<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;

/**
 * DetailSewa extends BaseModel
 * Association class linking Reservasi & Perlengkapan.
 */
final class DetailSewa extends BaseModel
{
    protected string $table = 'detail_sewa';
    protected string $primaryKey = 'id_detail';

    private int $idDetail = 0;
    private int $idReservasi = 0;
    private int $idPerlengkapan = 0;
    private int $jumlah = 0;
    private float $subtotal = 0.0;

    public function getIdDetail(): int
    {
        return $this->idDetail;
    }

    public function getIdReservasi(): int
    {
        return $this->idReservasi;
    }

    public function setIdReservasi(int $idReservasi): void
    {
        $this->idReservasi = $idReservasi;
    }

    public function getIdPerlengkapan(): int
    {
        return $this->idPerlengkapan;
    }

    public function setIdPerlengkapan(int $idPerlengkapan): void
    {
        $this->idPerlengkapan = $idPerlengkapan;
    }

    public function getJumlah(): int
    {
        return $this->jumlah;
    }

    public function setJumlah(int $jumlah): void
    {
        $this->jumlah = max(0, $jumlah);
    }

    public function getSubtotal(): float
    {
        return $this->subtotal;
    }

    public function setSubtotal(float $subtotal): void
    {
        $this->subtotal = max(0.0, $subtotal);
    }

    public function createRecord(int $idReservasi, int $idPerlengkapan, int $jumlah, float $subtotal): int
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            $nextId = count($store['detail_sewa']) + 1;
            $store['detail_sewa'][] = [
                'id_detail' => $nextId,
                'id_reservasi' => $idReservasi,
                'id_perlengkapan' => $idPerlengkapan,
                'jumlah' => $jumlah,
                'subtotal' => $subtotal,
            ];
            return $nextId;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO detail_sewa (id_reservasi, id_perlengkapan, jumlah, subtotal)
             VALUES (:id_reservasi, :id_perlengkapan, :jumlah, :subtotal)'
        );
        $stmt->execute([
            ':id_reservasi' => $idReservasi,
            ':id_perlengkapan' => $idPerlengkapan,
            ':jumlah' => $jumlah,
            ':subtotal' => $subtotal,
        ]);
        return $this->database->lastInsertId($this->table, $this->primaryKey);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findByReservasi(int $idReservasi): array
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            $eqMap = [];
            foreach ($store['perlengkapan'] as $eq) {
                $eqMap[(int) $eq['id_perlengkapan']] = $eq['nama'];
            }
            $items = [];
            foreach ($store['detail_sewa'] as $row) {
                if ((int) $row['id_reservasi'] === $idReservasi) {
                    $row['nama'] = $eqMap[(int) $row['id_perlengkapan']] ?? 'Perlengkapan';
                    $items[] = $row;
                }
            }
            return $items;
        }

        $stmt = $this->db->prepare(
            'SELECT ds.*, p.nama
             FROM detail_sewa ds
             JOIN perlengkapan p ON p.id_perlengkapan = ds.id_perlengkapan
             WHERE ds.id_reservasi = :id_reservasi'
        );
        $stmt->execute([':id_reservasi' => $idReservasi]);
        return $stmt->fetchAll();
    }
}
