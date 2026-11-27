<?php

declare(strict_types=1);

namespace App\Interfaces;

interface HitungBiayaInterface
{
    public function hitungBiaya(int $durasi): float;
}
