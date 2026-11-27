<?php

declare(strict_types=1);

namespace App\Models;

/**
 * LapanganSintetis extends Lapangan
 * Polymorphism: adds fixed synthetic turf maintenance fee per booking session.
 */
final class LapanganSintetis extends Lapangan
{
    private float $biayaPerawatan = 15000.0;
    private string $jenisRumput = 'Sintetis Monofilament';

    public function __construct()
    {
        parent::__construct();
        $this->jenisLapangan = 'sintetis';
    }

    public function getBiayaPerawatan(): float
    {
        return $this->biayaPerawatan;
    }

    public function setBiayaPerawatan(float $biayaPerawatan): void
    {
        $this->biayaPerawatan = max(0.0, $biayaPerawatan);
    }

    public function getJenisRumput(): string
    {
        return $this->jenisRumput;
    }

    public function setJenisRumput(string $jenisRumput): void
    {
        $this->jenisRumput = trim($jenisRumput);
    }

    public function hitungBiaya(int $durasi): float
    {
        if ($durasi <= 0) {
            return 0.0;
        }
        return ($this->getHargaPerJam() * $durasi) + $this->biayaPerawatan;
    }
}
