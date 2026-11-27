<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Thrown when a requested time slot is already booked.
 */
final class JadwalBentrokException extends RuntimeException
{
    public function __construct(string $message = 'Slot waktu yang dipilih sudah dipesan.')
    {
        parent::__construct($message, 409);
    }
}
