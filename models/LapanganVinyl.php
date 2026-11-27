<?php

declare(strict_types=1);

namespace App\Models;

/**
 * LapanganVinyl extends Lapangan
 * Polymorphism: applies a percentage discount on hourly court rental.
 */
final class LapanganVinyl extends Lapangan
{
    private float $diskon = 10.0;
    private float $ketebalanLantai = 8.0;

    public function __construct()
    {
        parent::__construct();
        $this->jenisLapangan = 'vinyl';
    }

    public function getDiskon(): float
    {
        return $this->diskon;
    }

    public function setDiskon(float $diskon): void
    {
        $this->diskon = max(0.0, min(50.0, $diskon));
    }

    public function getKetebalanLantai(): float
    {
        return $this->ketebalanLantai;
    }

    public function setKetebalanLantai(float $ketebalanLantai): void
    {
        $this->ketebalanLantai = max(1.0, $ketebalanLantai);
    }

    public function getDiskonNominal(int $durasi): float
    {
        if ($durasi <= 0) {
            return 0.0;
        }
        $subtotal = $this->getHargaPerJam() * $durasi;
        return round($subtotal * ($this->diskon / 100.0));
    }

    public function hitungBiaya(int $durasi): float
    {
        if ($durasi <= 0) {
            return 0.0;
        }
        $subtotal = $this->getHargaPerJam() * $durasi;
        return $subtotal - $this->getDiskonNominal($durasi);
    }
}
