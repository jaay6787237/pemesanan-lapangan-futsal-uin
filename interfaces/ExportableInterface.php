<?php

declare(strict_types=1);

namespace App\Interfaces;

interface ExportableInterface
{
    public function exportToCSV(): string;

    public function exportToPDF(): string;
}
