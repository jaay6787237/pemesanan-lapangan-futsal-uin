<?php

declare(strict_types=1);
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
    <div class="bg-gradient-to-r from-uin-green to-uin-greenDark rounded-3xl p-6 sm:p-8 text-white flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <h1 class="text-xl sm:text-2xl font-extrabold"><?= htmlspecialchars((string) $activeUser['nama'], ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="text-emerald-100 text-xs sm:text-sm mt-1">
                <?= htmlspecialchars((string) $activeUser['email'], ENT_QUOTES, 'UTF-8') ?> • <?= htmlspecialchars((string) ($activeUser['no_hp'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
            </p>
        </div>
        <a href="/booking" class="px-5 py-3 rounded-xl bg-uin-gold text-uin-black font-bold text-sm">+ Booking Baru</a>
    </div>

    <?php if ($featuredActive !== null): ?>
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-8 p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-lg bg-uin-black text-uin-gold font-mono text-xs font-extrabold">#<?= htmlspecialchars((string) $featuredActive['kode_booking'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Pembayaran <?= htmlspecialchars(ucfirst((string) $featuredActive['status_pembayaran']), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <h3 class="text-xl font-extrabold text-uin-black"><?= htmlspecialchars((string) $featuredActive['nama_lapangan'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="text-sm font-semibold text-uin-green"><?= htmlspecialchars((string) $featuredActive['tanggal_main'], ENT_QUOTES, 'UTF-8') ?> • <?= htmlspecialchars((string) $featuredActive['slot_jam'], ENT_QUOTES, 'UTF-8') ?> (<?= (int) $featuredActive['durasi'] ?> Jam)</p>
                <p class="text-lg font-extrabold text-uin-green tabular-nums">Rp <?= number_format((float) $featuredActive['total_biaya'], 0, ',', '.') ?></p>
            </div>
            <div class="lg:col-span-4 bg-slate-50 border-t lg:border-t-0 lg:border-l-2 border-dashed border-slate-200 p-6 flex flex-col items-center justify-center text-center relative">
                <div class="hidden lg:block ticket-cutout-top"></div>
                <div class="hidden lg:block ticket-cutout-bottom"></div>
                <p class="font-mono text-sm font-bold text-uin-black">QR CHECK-IN</p>
                <p class="text-xs text-slate-500 mt-1">Tunjukkan kode #<?= htmlspecialchars((string) $featuredActive['kode_booking'], ENT_QUOTES, 'UTF-8') ?> di pos arena</p>
            </div>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-200">
            <h2 class="text-lg font-extrabold text-uin-black">Riwayat Reservasi Lapangan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500">
                        <th class="py-3.5 px-5">Kode Booking</th>
                        <th class="py-3.5 px-5">Lapangan</th>
                        <th class="py-3.5 px-5">Jadwal Main</th>
                        <th class="py-3.5 px-5">Total Biaya</th>
                        <th class="py-3.5 px-5">Status</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($reservations as $res): ?>
                        <tr>
                            <td class="py-4 px-5 font-mono text-xs font-extrabold">#<?= htmlspecialchars((string) $res['kode_booking'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="py-4 px-5 font-bold"><?= htmlspecialchars((string) $res['nama_lapangan'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="py-4 px-5 text-xs"><?= htmlspecialchars((string) $res['tanggal_main'], ENT_QUOTES, 'UTF-8') ?> • <?= htmlspecialchars((string) $res['slot_jam'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="py-4 px-5 font-extrabold text-uin-green tabular-nums">Rp <?= number_format((float) $res['total_biaya'], 0, ',', '.') ?></td>
                            <td class="py-4 px-5 text-xs font-bold uppercase"><?= htmlspecialchars((string) $res['status_reservasi'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="py-4 px-5 text-right">
                                <?php if ($res['status_reservasi'] === 'aktif'): ?>
                                    <button type="button" onclick="cancelPhpReservation('<?= htmlspecialchars((string) $res['kode_booking'], ENT_QUOTES, 'UTF-8') ?>')" class="px-3 py-1.5 rounded-lg border border-red-200 text-red-600 text-xs font-bold">Batalkan</button>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
