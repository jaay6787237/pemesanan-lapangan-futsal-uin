<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Interfaces\HitungBiayaInterface;

/**
 * <<abstract>> Lapangan
 * Implements HitungBiayaInterface and extends BaseModel.
 */
abstract class Lapangan extends BaseModel implements HitungBiayaInterface
{
    protected string $table = 'lapangan';
    protected string $primaryKey = 'id_lapangan';

    private int $idLapangan = 0;
    private string $namaLapangan = '';
    private string $lokasi = '';
    private float $hargaPerJam = 0.0;
    protected string $jenisLapangan = '';

    public function getIdLapangan(): int
    {
        return $this->idLapangan;
    }

    public function setIdLapangan(int $idLapangan): void
    {
        $this->idLapangan = $idLapangan;
    }

    public function getNamaLapangan(): string
    {
        return $this->namaLapangan;
    }

    public function setNamaLapangan(string $namaLapangan): void
    {
        $this->namaLapangan = trim($namaLapangan);
    }

    public function getLokasi(): string
    {
        return $this->lokasi;
    }

    public function setLokasi(string $lokasi): void
    {
        $this->lokasi = trim($lokasi);
    }

    public function getHargaPerJam(): float
    {
        return $this->hargaPerJam;
    }

    public function setHargaPerJam(float $hargaPerJam): void
    {
        $this->hargaPerJam = max(0.0, $hargaPerJam);
    }

    public function getJenisLapangan(): string
    {
        return $this->jenisLapangan;
    }

    abstract public function hitungBiaya(int $durasi): float;

    /**
     * Factory hydrator returning concrete polymorphic subclass (LapanganVinyl or LapanganSintetis)
     *
     * @param array<string, mixed> $row
     */
    public static function fromRow(array $row): self
    {
        if (($row['jenis_lapangan'] ?? '') === 'vinyl') {
            $court = new LapanganVinyl();
            $court->setIdLapangan((int) $row['id_lapangan']);
            $court->setNamaLapangan((string) $row['nama_lapangan']);
            $court->setLokasi((string) $row['lokasi']);
            $court->setHargaPerJam((float) $row['harga_per_jam']);
            $court->setDiskon((float) ($row['diskon'] ?? 10.0));
            $court->setKetebalanLantai((float) ($row['ketebalan_lantai'] ?? 8.0));
            return $court;
        }

        $court = new LapanganSintetis();
        $court->setIdLapangan((int) $row['id_lapangan']);
        $court->setNamaLapangan((string) $row['nama_lapangan']);
        $court->setLokasi((string) $row['lokasi']);
        $court->setHargaPerJam((float) $row['harga_per_jam']);
        $court->setBiayaPerawatan((float) ($row['biaya_perawatan'] ?? 15000.0));
        $court->setJenisRumput((string) ($row['jenis_rumput'] ?? 'Sintetis Monofilament'));
        return $court;
    }

    /**
     * @return array<int, Lapangan>
     */
    public static function getAllEntities(): array
    {
        $loader = new LapanganVinyl();
        $rows = $loader->findAll('id_lapangan ASC');
        return array_map(static fn (array $row): self => self::fromRow($row), $rows);
    }

    public static function findEntityById(int $id): ?self
    {
        $loader = new LapanganVinyl();
        $row = $loader->findById($id);
        return $row === null ? null : self::fromRow($row);
    }
}
