<?php

declare(strict_types=1);

namespace App\Interfaces;

/**
 * Kontrak autentikasi untuk seluruh entitas Akun (Admin & Penyewa).
 */
interface AutentikasiInterface
{
    public function login(string $username, string $password): bool;

    public function logout(): void;
}
