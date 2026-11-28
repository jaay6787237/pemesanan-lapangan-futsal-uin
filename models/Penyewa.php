<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\SessionManager;
use App\Exceptions\ValidasiInputException;

/**
 * Penyewa extends Akun
 * Mengelola registrasi, profil, autentikasi, dan reservasi pelanggan/mahasiswa.
 */
final class Penyewa extends Akun
{
    private string $noHp = '';

    public function __construct()
    {
        parent::__construct();
        $this->role = 'penyewa';
    }

    public function getNoHp(): string
    {
        return $this->noHp;
    }

    public function setNoHp(string $noHp): void
    {
        $this->noHp = trim($noHp);
    }

    public function getRedirectPath(): string
    {
        return '/pelanggan/dashboard';
    }

    public function validateRole(): bool
    {
        return $this->role === 'penyewa';
    }

    /**
     * @param array<string, mixed> $row
     */
    protected function hydrateFromRow(array $row): void
    {
        parent::hydrateFromRow($row);
        $this->setNoHp((string) ($row['no_hp'] ?? ''));
    }

    /**
     * @return array<string, mixed>
     */
    public function toSessionArray(): array
    {
        return array_merge(parent::toSessionArray(), [
            'no_hp' => $this->getNoHp(),
        ]);
    }

    /**
     * Mendaftarkan akun pelanggan baru ke Neon PostgreSQL / storage fallback.
     *
     * @throws ValidasiInputException
     */
    public function register(string $confirmPassword): bool
    {
        $nama = $this->getNama();
        $username = $this->getUsername();
        $email = $this->getEmail();
        $noHp = $this->getNoHp();
        $rawPassword = $this->getPassword();

        if ($nama === '' || mb_strlen($nama) < 3) {
            throw new ValidasiInputException('Nama lengkap minimal terdiri dari 3 karakter.');
        }

        if (!preg_match('/^[a-zA-Z0-9_]{4,30}$/', $username)) {
            throw new ValidasiInputException('Username harus terdiri dari 4-30 karakter huruf, angka, atau garis bawah (_).');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ValidasiInputException('Format alamat email tidak valid.');
        }

        if ($noHp === '' || mb_strlen(preg_replace('/\D+/', '', $noHp) ?: '') < 9) {
            throw new ValidasiInputException('Nomor WhatsApp aktif wajib diisi dengan benar.');
        }

        if (mb_strlen($rawPassword) < 8) {
            throw new ValidasiInputException('Kata sandi minimal harus 8 karakter.');
        }

        if ($rawPassword !== $confirmPassword) {
            throw new ValidasiInputException('Konfirmasi kata sandi tidak cocok.');
        }

        if ($this->findByUsername($username) !== null) {
            throw new ValidasiInputException("Username '{$username}' sudah terdaftar. Silakan pilih username lain.");
        }

        if ($this->findByEmail($email) !== null) {
            throw new ValidasiInputException("Email '{$email}' sudah digunakan oleh akun lain.");
        }

        $hashedPassword = password_hash($rawPassword, PASSWORD_BCRYPT);

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            $maxId = 101;
            foreach ($store['akun'] as $row) {
                $maxId = max($maxId, (int) ($row['id_akun'] ?? 0));
            }
            $newId = $maxId + 1;
            $store['akun'][] = [
                'id_akun' => $newId,
                'nama' => $nama,
                'username' => $username,
                'email' => $email,
                'password' => $hashedPassword,
                'role' => 'penyewa',
                'hak_akses' => null,
                'no_hp' => $noHp,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $this->setIdAkun($newId);
            $this->setPassword($hashedPassword);
            $this->database->saveFallbackStore();
            return true;
        }

        $stmt = $this->db->prepare(
            "INSERT INTO akun (nama, username, email, password, role, hak_akses, no_hp)
             VALUES (:nama, :username, :email, :password, 'penyewa', NULL, :no_hp)"
        );
        $stmt->execute([
            ':nama' => $nama,
            ':username' => $username,
            ':email' => $email,
            ':password' => $hashedPassword,
            ':no_hp' => $noHp,
        ]);

        $this->setIdAkun($this->database->lastInsertId($this->table, $this->primaryKey));
        $this->setPassword($hashedPassword);
        return $this->getIdAkun() > 0;
    }

    public function getActivePenyewa(): array
    {
        $authUser = SessionManager::getAuthUser();
        if ($authUser !== null && ($authUser['role'] ?? '') === 'penyewa') {
            $fresh = $this->findById((int) $authUser['id_akun']);
            if ($fresh !== null) {
                unset($fresh['password']);
                return $fresh;
            }
            return $authUser;
        }

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            $currentId = (int) ($store['current_user_id'] ?? 101);
            foreach ($store['akun'] as $row) {
                if ((int) $row['id_akun'] === $currentId) {
                    unset($row['password']);
                    return $row;
                }
            }
            return $store['akun'][1] ?? $store['akun'][0];
        }

        $activeId = (int) ($_SESSION['active_penyewa_id'] ?? 101);
        $row = $this->findById($activeId);
        if ($row !== null) {
            unset($row['password']);
            return $row;
        }

        $stmt = $this->db->prepare("SELECT * FROM akun WHERE role = 'penyewa' ORDER BY id_akun ASC LIMIT 1");
        $stmt->execute();
        $first = $stmt->fetch();
        if ($first !== false) {
            unset($first['password']);
            return $first;
        }

        return [
            'id_akun' => 101,
            'nama' => 'Sohib Maulana Jaya',
            'username' => 'sohib_futsal',
            'email' => 'sohib.maulana@radenintan.ac.id',
            'no_hp' => '0812-7890-4412',
            'role' => 'penyewa',
        ];
    }

    public function updateProfile(int $idAkun, string $nama, string $email, string $noHp): array
    {
        $nama = trim($nama);
        $email = strtolower(trim($email));
        $noHp = trim($noHp);

        if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $noHp === '') {
            throw new ValidasiInputException('Nama, email valid, dan nomor WhatsApp wajib diisi.');
        }

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['akun'] as &$row) {
                if ((int) $row['id_akun'] === $idAkun) {
                    $row['nama'] = $nama;
                    $row['email'] = $email;
                    $row['no_hp'] = $noHp;
                    return $row;
                }
            }
        } else {
            $stmt = $this->db->prepare(
                'UPDATE akun SET nama = :nama, email = :email, no_hp = :no_hp WHERE id_akun = :id'
            );
            $stmt->execute([
                ':nama' => $nama,
                ':email' => $email,
                ':no_hp' => $noHp,
                ':id' => $idAkun,
            ]);
        }

        return [
            'id_akun' => $idAkun,
            'nama' => $nama,
            'email' => $email,
            'no_hp' => $noHp,
            'role' => 'penyewa',
        ];
    }

    /**
     * @param array<int, string> $slots
     * @param array<int, int> $perlengkapanQty
     * @return array<string, mixed>
     */
    public function buatReservasi(
        int $idLapangan,
        string $tanggalMain,
        array $slots,
        array $perlengkapanQty,
        string $metodeBayar
    ): array {
        $reservasi = new Reservasi();
        return $reservasi->createTransaction(
            $this->getIdAkun() > 0 ? $this->getIdAkun() : 101,
            $idLapangan,
            $tanggalMain,
            $slots,
            $perlengkapanQty,
            $metodeBayar
        );
    }
}
