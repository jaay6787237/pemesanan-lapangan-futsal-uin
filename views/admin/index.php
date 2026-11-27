<?php

declare(strict_types=1);

use App\Models\LapanganSintetis;
use App\Models\LapanganVinyl;
?>
<section>
    <div class="bg-uin-black text-white border-b border-neutral-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Dashboard Admin &amp; Manajemen Arena</h1>
                <p class="text-xs text-slate-400 mt-1">Kelola reservasi, tarif lapangan, stok perlengkapan, dan ekspor laporan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="/admin/export-csv" class="px-4 py-2.5 rounded-xl bg-white text-uin-black font-bold text-xs sm:text-sm">Export CSV</a>
                <a href="/admin/export-pdf" target="_blank" class="px-4 py-2.5 rounded-xl bg-uin-green text-white font-bold text-xs sm:text-sm">Export PDF</a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-bold uppercase text-slate-400">Pendapatan Lunas</p>
                <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums">Rp <?= number_format($paidRevenue, 0, ',', '.') ?></p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-bold uppercase text-slate-400">Reservasi Aktif</p>
                <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums"><?= (int) $activeCount ?> Booking</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-bold uppercase text-slate-400">Jumlah Lapangan</p>
                <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums"><?= count($courts) ?> Arena</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 p-5">
                <p class="text-xs font-bold uppercase text-slate-400">Stok Perlengkapan</p>
                <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums"><?= (int) $totalStock ?> Unit Ready</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-lg font-extrabold mb-4">Data Reservasi &amp; Pembayaran</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                            <th class="py-3 px-4">Kode</th>
                            <th class="py-3 px-4">Penyewa</th>
                            <th class="py-3 px-4">Lapangan</th>
                            <th class="py-3 px-4">Jadwal</th>
                            <th class="py-3 px-4">Total</th>
                            <th class="py-3 px-4">Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($reservations as $r): ?>
                            <tr>
                                <td class="py-3 px-4 font-mono text-xs font-bold">#<?= htmlspecialchars((string) $r['kode_booking'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="py-3 px-4 font-semibold"><?= htmlspecialchars((string) $r['nama_penyewa'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars((string) $r['nama_lapangan'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="py-3 px-4 text-xs"><?= htmlspecialchars((string) $r['tanggal_main'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars((string) $r['slot_jam'], ENT_QUOTES, 'UTF-8') ?>)</td>
                                <td class="py-3 px-4 font-bold text-uin-green tabular-nums">Rp <?= number_format((float) $r['total_biaya'], 0, ',', '.') ?></td>
                                <td class="py-3 px-4 text-xs font-bold uppercase"><?= htmlspecialchars((string) $r['status_pembayaran'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <?php foreach ($courts as $court): ?>
                <div class="bg-white rounded-2xl border border-slate-200 p-6">
                    <h3 class="font-bold text-base text-uin-black"><?= htmlspecialchars($court->getNamaLapangan(), ENT_QUOTES, 'UTF-8') ?></h3>
                    <p class="text-sm text-uin-green font-extrabold mt-1 tabular-nums">Tarif: Rp <?= number_format($court->getHargaPerJam(), 0, ',', '.') ?> / jam</p>
                    <?php if ($court instanceof LapanganVinyl): ?>
                        <p class="text-xs text-slate-500 mt-1">Diskon Member: <?= number_format($court->getDiskon(), 0) ?>%</p>
                    <?php elseif ($court instanceof LapanganSintetis): ?>
                        <p class="text-xs text-slate-500 mt-1">Biaya Perawatan: Rp <?= number_format($court->getBiayaPerawatan(), 0, ',', '.') ?></p>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
