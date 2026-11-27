<?php

declare(strict_types=1);

namespace App\Interfaces;

interface PembayaranInterface
{
    public function prosesBayar(): bool;

    public function getStatus(): string;
}
