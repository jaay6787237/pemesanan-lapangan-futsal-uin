<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Exceptions\StokHabisException;
use App\Exceptions\ValidasiInputException;

/**
 * Perlengkapan extends BaseModel
 * Manages futsal equipment inventory and atomic stock adjustments.
 */
final class Perlengkapan extends BaseModel
{
    protected string $table = 'perlengkapan';
    protected string $primaryKey = 'id_perlengkapan';

    private int $idPerlengkapan = 0;
    private string $nama = '';
    private string $satuan = '';
    private float $hargaSewa = 0.0;
    private int $stok = 0;
    private string $deskripsi = '';

    public function getIdPerlengkapan(): int
    {
        return $this->idPerlengkapan;
    }

    public function setIdPerlengkapan(int $idPerlengkapan): void
    {
        $this->idPerlengkapan = $idPerlengkapan;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $this->nama = trim($nama);
    }

    public function getSatuan(): string
    {
        return $this->satuan;
    }

    public function setSatuan(string $satuan): void
    {
        $this->satuan = trim($satuan);
    }

    public function getHargaSewa(): float
    {
        return $this->hargaSewa;
    }

    public function setHargaSewa(float $hargaSewa): void
    {
        $this->hargaSewa = max(0.0, $hargaSewa);
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function setStok(int $stok): void
    {
        $this->stok = max(0, $stok);
    }

    public function getDeskripsi(): string
    {
        return $this->deskripsi;
    }

    public function setDeskripsi(string $deskripsi): void
    {
        $this->deskripsi = trim($deskripsi);
    }

    /**
     * @throws StokHabisException
     */
    public function decrementStock(int $idPerlengkapan, int $qty): array
    {
        if ($qty <= 0) {
            throw new ValidasiInputException('Jumlah sewa perlengkapan harus lebih dari 0.');
        }

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['perlengkapan'] as &$row) {
                if ((int) $row['id_perlengkapan'] === $idPerlengkapan) {
                    if ((int) $row['stok'] < $qty) {
                        throw new StokHabisException(
                            "Stok {$row['nama']} hanya tersisa {$row['stok']} {$row['satuan']}."
                        );
                    }
                    $row['stok'] = (int) $row['stok'] - $qty;
                    return $row;
                }
            }
            throw new ValidasiInputException('Perlengkapan tidak ditemukan.');
        }

        $row = $this->findById($idPerlengkapan);
        if ($row === null) {
            throw new ValidasiInputException('Perlengkapan tidak ditemukan.');
        }
        if ((int) $row['stok'] < $qty) {
            throw new StokHabisException(
                "Stok {$row['nama']} hanya tersisa {$row['stok']} {$row['satuan']}."
            );
        }

        $stmt = $this->db->prepare(
            'UPDATE perlengkapan SET stok = stok - :qty WHERE id_perlengkapan = :id AND stok >= :qty_check'
        );
        $stmt->execute([
            ':qty' => $qty,
            ':id' => $idPerlengkapan,
            ':qty_check' => $qty,
        ]);

        if ($stmt->rowCount() === 0) {
            throw new StokHabisException("Stok {$row['nama']} tidak mencukupi.");
        }

        return $this->findById($idPerlengkapan) ?? $row;
    }

    public function restoreStock(int $idPerlengkapan, int $qty): void
    {
        if ($qty <= 0) {
            return;
        }

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['perlengkapan'] as &$row) {
                if ((int) $row['id_perlengkapan'] === $idPerlengkapan) {
                    $row['stok'] = (int) $row['stok'] + $qty;
                    return;
                }
            }
            return;
        }

        $stmt = $this->db->prepare('UPDATE perlengkapan SET stok = stok + :qty WHERE id_perlengkapan = :id');
        $stmt->execute([
            ':qty' => $qty,
            ':id' => $idPerlengkapan,
        ]);
    }

    public function adjustStock(int $idPerlengkapan, int $delta): int
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['perlengkapan'] as &$row) {
                if ((int) $row['id_perlengkapan'] === $idPerlengkapan) {
                    $row['stok'] = max(0, (int) $row['stok'] + $delta);
                    return (int) $row['stok'];
                }
            }
            return 0;
        }

        $row = $this->findById($idPerlengkapan);
        if ($row === null) {
            return 0;
        }
        $nextStock = max(0, (int) $row['stok'] + $delta);
        $stmt = $this->db->prepare(
            'UPDATE perlengkapan SET stok = :stok WHERE id_perlengkapan = :id'
        );
        $stmt->execute([
            ':stok' => $nextStock,
            ':id' => $idPerlengkapan,
        ]);
        return $nextStock;
    }
}
