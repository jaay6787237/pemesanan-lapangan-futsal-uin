<?php

declare(strict_types=1);

namespace App\Exceptions;

use InvalidArgumentException;

/**
 * Thrown when booking or form input fails validation.
 */
final class ValidasiInputException extends InvalidArgumentException
{
    public function __construct(string $message = 'Input reservasi tidak valid.')
    {
        parent::__construct($message, 400);
    }
}
