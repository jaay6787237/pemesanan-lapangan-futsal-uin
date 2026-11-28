<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

/**
 * Dilempar saat username/password salah atau role akun tidak sesuai portal.
 */
final class AutentikasiException extends RuntimeException
{
}
