<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Core\SessionManager;
use App\Exceptions\AutentikasiException;
use App\Interfaces\AutentikasiInterface;

/**
 * <<abstract>> Akun
 * Kelas induk untuk entitas Admin dan Penyewa dengan kontrak AutentikasiInterface.
 */
abstract class Akun extends BaseModel implements AutentikasiInterface
{
    protected string $table = 'akun';
    protected string $primaryKey = 'id_akun';

    private int $idAkun = 0;
    private string $nama = '';
    private string $username = '';
    private string $email = '';
    private string $password = '';
    protected string $role = 'penyewa';

    public function getIdAkun(): int
    {
        return $this->idAkun;
    }

    public function setIdAkun(int $idAkun): void
    {
        $this->idAkun = $idAkun;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $this->nama = trim($nama);
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = strtolower(trim($username));
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = strtolower(trim($email));
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    abstract public function getRedirectPath(): string;

    abstract public function validateRole(): bool;

    /**
     * @return array<string, mixed>|null
     */
    public function findByUsername(string $username): ?array
    {
        $normalized = strtolower(trim($username));
        if ($normalized === '') {
            return null;
        }

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['akun'] as $row) {
                if (strtolower((string) ($row['username'] ?? '')) === $normalized) {
                    return $row;
                }
            }
            return null;
        }

        $stmt = $this->db->prepare('SELECT * FROM akun WHERE LOWER(username) = LOWER(:username) LIMIT 1');
        $stmt->execute([':username' => $normalized]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByEmail(string $email): ?array
    {
        $normalized = strtolower(trim($email));
        if ($normalized === '') {
            return null;
        }

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['akun'] as $row) {
                if (strcasecmp((string) ($row['email'] ?? ''), $normalized) === 0) {
                    return $row;
                }
            }
            return null;
        }

        $stmt = $this->db->prepare('SELECT * FROM akun WHERE LOWER(email) = LOWER(:email) LIMIT 1');
        $stmt->execute([':email' => $normalized]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAllUsers(): array
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            return array_map(static function (array $row): array {
                unset($row['password']);
                return $row;
            }, $store['akun'] ?? []);
        }

        $stmt = $this->db->prepare(
            'SELECT id_akun, nama, username, email, role, hak_akses, no_hp, created_at
             FROM akun
             ORDER BY id_akun ASC'
        );
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function login(string $username, string $password): bool
    {
        $username = trim($username);
        if ($username === '' || $password === '') {
            throw new AutentikasiException('Username dan kata sandi wajib diisi.');
        }

        $row = $this->findByUsername($username);
        if ($row === null || !password_verify($password, (string) ($row['password'] ?? ''))) {
            throw new AutentikasiException('Username atau kata sandi tidak sesuai.');
        }

        $this->hydrateFromRow($row);

        if (!$this->validateRole()) {
            throw new AutentikasiException(
                $this->role === 'admin'
                    ? 'Akses ditolak: Akun Anda tidak memiliki hak akses Administrator.'
                    : 'Akun Administrator tidak dapat masuk melalui portal pelanggan. Silakan gunakan Portal Login Admin.'
            );
        }

        return true;
    }

    public function logout(): void
    {
        SessionManager::logout();
    }

    /**
     * @param array<string, mixed> $row
     */
    protected function hydrateFromRow(array $row): void
    {
        $this->setIdAkun((int) ($row['id_akun'] ?? 0));
        $this->setNama((string) ($row['nama'] ?? ''));
        $this->setUsername((string) ($row['username'] ?? ''));
        $this->setEmail((string) ($row['email'] ?? ''));
        $this->setPassword((string) ($row['password'] ?? ''));
        $this->role = (string) ($row['role'] ?? 'penyewa');
    }

    /**
     * @return array<string, mixed>
     */
    public function toSessionArray(): array
    {
        return [
            'id_akun' => $this->getIdAkun(),
            'nama' => $this->getNama(),
            'username' => $this->getUsername(),
            'email' => $this->getEmail(),
            'role' => $this->getRole(),
        ];
    }
}
