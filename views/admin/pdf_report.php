<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Reservasi — FUTSAL UIN RADEN INTAN</title>
    <style>
        body { font-family: sans-serif; color: #0B0F0D; padding: 32px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 12px; }
        th, td { border: 1px solid #CBD5E1; padding: 8px 10px; text-align: left; }
        th { background: #146B3A; color: #FFFFFF; }
        .right { text-align: right; }
    </style>
</head>
<body onload="window.print()">
    <h1>FUTSAL UIN RADEN INTAN LAMPUNG</h1>
    <p>Laporan Rekapitulasi Penyewaan Lapangan &amp; Perlengkapan</p>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Penyewa</th>
                <th>Lapangan</th>
                <th>Jadwal</th>
                <th>Status</th>
                <th class="right">Total Biaya</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td>#<?= htmlspecialchars((string) $r['kode_booking'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $r['nama_penyewa'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $r['nama_lapangan'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $r['tanggal_main'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars((string) $r['slot_jam'], ENT_QUOTES, 'UTF-8') ?>)</td>
                    <td><?= strtoupper(htmlspecialchars((string) $r['status_pembayaran'], ENT_QUOTES, 'UTF-8')) ?></td>
                    <td class="right">Rp <?= number_format((float) $r['total_biaya'], 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="right">Total Pendapatan Lunas</th>
                <th class="right">Rp <?= number_format($totalOmzet, 0, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
