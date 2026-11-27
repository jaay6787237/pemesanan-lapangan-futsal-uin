<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;

/**
 * <<abstract>> Akun
 * User base class extending BaseModel.
 */
abstract class Akun extends BaseModel
{
    protected string $table = 'akun';
    protected string $primaryKey = 'id_akun';

    private int $idAkun = 0;
    private string $nama = '';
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

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = trim($email);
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

    /**
     * @return array<string, mixed>|null
     */
    public function findByEmail(string $email): ?array
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['akun'] as $row) {
                if (strcasecmp((string) $row['email'], trim($email)) === 0) {
                    return $row;
                }
            }
            return null;
        }

        $stmt = $this->db->prepare('SELECT * FROM akun WHERE LOWER(email) = LOWER(:email) LIMIT 1');
        $stmt->execute([':email' => trim($email)]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }
}
