<?php

declare(strict_types=1);

namespace App\Models;

use App\Exceptions\AutentikasiException;
use App\Exceptions\ValidasiInputException;

/**
 * Admin extends Akun
 * Mengelola autentikasi khusus administrator dan manajemen operasional arena.
 */
final class Admin extends Akun
{
    private string $hakAkses = 'Super Admin Arena';

    public function __construct()
    {
        parent::__construct();
        $this->role = 'admin';
    }

    public function getHakAkses(): string
    {
        return $this->hakAkses;
    }

    public function setHakAkses(string $hakAkses): void
    {
        $this->hakAkses = trim($hakAkses);
    }

    public function getRedirectPath(): string
    {
        return '/admin/dashboard';
    }

    public function validateRole(): bool
    {
        return $this->role === 'admin';
    }

    public function verifikasiAksesAdmin(): bool
    {
        if (!$this->validateRole()) {
            throw new AutentikasiException('Akses ditolak: Akun Anda tidak memiliki hak akses Administrator.');
        }
        return true;
    }

    /**
     * @param array<string, mixed> $row
     */
    protected function hydrateFromRow(array $row): void
    {
        parent::hydrateFromRow($row);
        $this->setHakAkses((string) ($row['hak_akses'] ?? 'Super Admin Arena'));
    }

    /**
     * @return array<string, mixed>
     */
    public function toSessionArray(): array
    {
        return array_merge(parent::toSessionArray(), [
            'hak_akses' => $this->getHakAkses(),
        ]);
    }

    public function kelolaLapangan(int $idLapangan, float $hargaPerJam, float $nilaiTambahan): bool
    {
        if ($hargaPerJam < 0 || $nilaiTambahan < 0) {
            throw new ValidasiInputException('Tarif atau parameter lapangan tidak boleh bernilai negatif.');
        }

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['lapangan'] as &$row) {
                if ((int) $row['id_lapangan'] === $idLapangan) {
                    $row['harga_per_jam'] = $hargaPerJam;
                    if ($row['jenis_lapangan'] === 'vinyl') {
                        $row['diskon'] = min(50.0, $nilaiTambahan);
                    } else {
                        $row['biaya_perawatan'] = $nilaiTambahan;
                    }
                    return true;
                }
            }
            return false;
        }

        $existing = (new LapanganVinyl())->findById($idLapangan);
        if ($existing === null) {
            return false;
        }

        if ($existing['jenis_lapangan'] === 'vinyl') {
            $stmt = $this->db->prepare(
                'UPDATE lapangan SET harga_per_jam = :harga, diskon = :diskon WHERE id_lapangan = :id'
            );
            return $stmt->execute([
                ':harga' => $hargaPerJam,
                ':diskon' => min(50.0, $nilaiTambahan),
                ':id' => $idLapangan,
            ]);
        }

        $stmt = $this->db->prepare(
            'UPDATE lapangan SET harga_per_jam = :harga, biaya_perawatan = :perawatan WHERE id_lapangan = :id'
        );
        return $stmt->execute([
            ':harga' => $hargaPerJam,
            ':perawatan' => $nilaiTambahan,
            ':id' => $idLapangan,
        ]);
    }

    public function kelolaJadwal(int $idLapangan, string $tanggal, string $jamMulai, string $status): bool
    {
        if (!in_array($status, ['tersedia', 'dipesan'], true)) {
            throw new ValidasiInputException('Status jadwal tidak valid.');
        }

        $jadwalModel = new Jadwal();
        return $jadwalModel->updateStatusSlot($idLapangan, $tanggal, $jamMulai, $status);
    }
}
