<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when requested equipment quantity exceeds available stock.
 */
final class StokHabisException extends RuntimeException
{
    public function __construct(string $message = 'Stok perlengkapan tidak mencukupi.')
    {
        parent::__construct($message, 422);
    }
}
