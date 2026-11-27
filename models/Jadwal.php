<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\BaseModel;
use App\Exceptions\JadwalBentrokException;

/**
 * Jadwal extends BaseModel
 * Handles slot availability checks and time slot locking/releasing.
 */
final class Jadwal extends BaseModel
{
    protected string $table = 'jadwal';
    protected string $primaryKey = 'id_jadwal';

    private int $idJadwal = 0;
    private int $idLapangan = 0;
    private string $tanggal = '';
    private string $jamMulai = '';
    private string $jamSelesai = '';
    private string $status = 'tersedia';

    /** @var array<int, string> */
    public const TIME_SLOTS = [
        '08:00 - 09:00',
        '09:00 - 10:00',
        '10:00 - 11:00',
        '11:00 - 12:00',
        '12:00 - 13:00',
        '13:00 - 14:00',
        '14:00 - 15:00',
        '15:00 - 16:00',
        '16:00 - 17:00',
        '17:00 - 18:00',
        '18:00 - 19:00',
        '19:00 - 20:00',
        '20:00 - 21:00',
        '21:00 - 22:00',
    ];

    public function getIdJadwal(): int
    {
        return $this->idJadwal;
    }

    public function setIdJadwal(int $idJadwal): void
    {
        $this->idJadwal = $idJadwal;
    }

    public function getIdLapangan(): int
    {
        return $this->idLapangan;
    }

    public function setIdLapangan(int $idLapangan): void
    {
        $this->idLapangan = $idLapangan;
    }

    public function getTanggal(): string
    {
        return $this->tanggal;
    }

    public function setTanggal(string $tanggal): void
    {
        $this->tanggal = $tanggal;
    }

    public function getJamMulai(): string
    {
        return $this->jamMulai;
    }

    public function setJamMulai(string $jamMulai): void
    {
        $this->jamMulai = $jamMulai;
    }

    public function getJamSelesai(): string
    {
        return $this->jamSelesai;
    }

    public function setJamSelesai(string $jamSelesai): void
    {
        $this->jamSelesai = $jamSelesai;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    /**
     * @return array<int, string> List of booked slot labels (e.g., "16:00 - 17:00")
     */
    public function getBookedSlots(int $idLapangan, string $tanggal): array
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            $booked = [];
            foreach ($store['jadwal'] as $row) {
                if (
                    (int) $row['id_lapangan'] === $idLapangan
                    && $row['tanggal'] === $tanggal
                    && $row['status'] === 'dipesan'
                ) {
                    $start = substr((string) $row['jam_mulai'], 0, 5);
                    $end = substr((string) $row['jam_selesai'], 0, 5);
                    $booked[] = "{$start} - {$end}";
                }
            }
            return array_values(array_unique($booked));
        }

        $stmt = $this->db->prepare(
            "SELECT jam_mulai, jam_selesai FROM jadwal
             WHERE id_lapangan = :id_lapangan AND tanggal = :tanggal AND status = 'dipesan'
             ORDER BY jam_mulai ASC"
        );
        $stmt->execute([
            ':id_lapangan' => $idLapangan,
            ':tanggal' => $tanggal,
        ]);

        $booked = [];
        foreach ($stmt->fetchAll() as $row) {
            $start = substr((string) $row['jam_mulai'], 0, 5);
            $end = substr((string) $row['jam_selesai'], 0, 5);
            $booked[] = "{$start} - {$end}";
        }
        return array_values(array_unique($booked));
    }

    /**
     * @param array<int, string> $slots
     * @throws JadwalBentrokException
     */
    public function assertSlotsAvailable(int $idLapangan, string $tanggal, array $slots): void
    {
        $booked = $this->getBookedSlots($idLapangan, $tanggal);
        foreach ($slots as $slot) {
            if (in_array($slot, $booked, true)) {
                throw new JadwalBentrokException("Slot {$slot} pada tanggal {$tanggal} sudah dipesan! Silakan pilih jam lain.");
            }
        }
    }

    /**
     * @param array<int, string> $slots
     */
    public function lockSlots(int $idLapangan, string $tanggal, array $slots): void
    {
        foreach ($slots as $slot) {
            [$start, $end] = array_map('trim', explode('-', $slot));
            $this->updateStatusSlot($idLapangan, $tanggal, "{$start}:00", 'dipesan', "{$end}:00");
        }
    }

    /**
     * @param array<int, string> $slots
     */
    public function releaseSlots(int $idLapangan, string $tanggal, array $slots): void
    {
        foreach ($slots as $slot) {
            [$start, $end] = array_map('trim', explode('-', $slot));
            $this->updateStatusSlot($idLapangan, $tanggal, "{$start}:00", 'tersedia', "{$end}:00");
        }
    }

    public function updateStatusSlot(
        int $idLapangan,
        string $tanggal,
        string $jamMulai,
        string $status,
        ?string $jamSelesai = null
    ): bool {
        if ($jamSelesai === null) {
            $hour = (int) substr($jamMulai, 0, 2);
            $jamSelesai = sprintf('%02d:00:00', $hour + 1);
        }

        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store['jadwal'] as &$row) {
                if (
                    (int) $row['id_lapangan'] === $idLapangan
                    && $row['tanggal'] === $tanggal
                    && $row['jam_mulai'] === $jamMulai
                ) {
                    $row['status'] = $status;
                    return true;
                }
            }
            $nextId = count($store['jadwal']) + 1;
            $store['jadwal'][] = [
                'id_jadwal' => $nextId,
                'id_lapangan' => $idLapangan,
                'tanggal' => $tanggal,
                'jam_mulai' => $jamMulai,
                'jam_selesai' => $jamSelesai,
                'status' => $status,
            ];
            return true;
        }

        $checkStmt = $this->db->prepare(
            'SELECT id_jadwal FROM jadwal
             WHERE id_lapangan = :id_lapangan AND tanggal = :tanggal AND jam_mulai = :jam_mulai
             LIMIT 1'
        );
        $checkStmt->execute([
            ':id_lapangan' => $idLapangan,
            ':tanggal' => $tanggal,
            ':jam_mulai' => $jamMulai,
        ]);
        $existingId = $checkStmt->fetchColumn();

        if ($existingId !== false) {
            $updateStmt = $this->db->prepare(
                'UPDATE jadwal SET status = :status, jam_selesai = :jam_selesai WHERE id_jadwal = :id'
            );
            return $updateStmt->execute([
                ':status' => $status,
                ':jam_selesai' => $jamSelesai,
                ':id' => (int) $existingId,
            ]);
        }

        $insertStmt = $this->db->prepare(
            'INSERT INTO jadwal (id_lapangan, tanggal, jam_mulai, jam_selesai, status)
             VALUES (:id_lapangan, :tanggal, :jam_mulai, :jam_selesai, :status)'
        );
        return $insertStmt->execute([
            ':id_lapangan' => $idLapangan,
            ':tanggal' => $tanggal,
            ':jam_mulai' => $jamMulai,
            ':jam_selesai' => $jamSelesai,
            ':status' => $status,
        ]);
    }
}
