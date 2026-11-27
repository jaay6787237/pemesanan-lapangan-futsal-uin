<?php

declare(strict_types=1);

namespace App\Models;

use App\Exceptions\ValidasiInputException;

/**
 * Penyewa extends Akun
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

    public function getActivePenyewa(): array
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            $currentId = (int) ($store['current_user_id'] ?? 101);
            foreach ($store['akun'] as $row) {
                if ((int) $row['id_akun'] === $currentId) {
                    return $row;
                }
            }
            return $store['akun'][1] ?? $store['akun'][0];
        }

        if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
        $activeId = (int) ($_SESSION['active_penyewa_id'] ?? 101);
        $row = $this->findById($activeId);
        if ($row !== null) {
            return $row;
        }

        $stmt = $this->db->prepare("SELECT * FROM akun WHERE role = 'penyewa' ORDER BY id_akun ASC LIMIT 1");
        $stmt->execute();
        $first = $stmt->fetch();
        return $first !== false ? $first : [
            'id_akun' => 101,
            'nama' => 'Sohib Maulana Jaya',
            'email' => 'sohib.maulana@radenintan.ac.id',
            'no_hp' => '0812-7890-4412',
            'role' => 'penyewa',
        ];
    }

    public function updateProfile(int $idAkun, string $nama, string $email, string $noHp): array
    {
        $nama = trim($nama);
        $email = trim($email);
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
