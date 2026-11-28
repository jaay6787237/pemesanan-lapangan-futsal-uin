<?php

declare(strict_types=1);

$activeView = 'pelanggan_dashboard';
$activeUser = $authUser;
$activeCount = count($activeTickets);
require dirname(__DIR__) . '/layouts/header.php';
?>
<section class="bg-gradient-to-r from-uin-green to-uin-greenDark text-white border-b border-emerald-900/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-uin-gold text-uin-black font-extrabold text-2xl flex items-center justify-center shrink-0 shadow-lg">
                    <?= htmlspecialchars(strtoupper(substr((string) ($authUser['nama'] ?? 'P'), 0, 2)), ENT_QUOTES, 'UTF-8') ?>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-uin-gold">Dashboard Pelanggan Terverifikasi</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight mt-0.5">
                        <?= htmlspecialchars((string) ($authUser['nama'] ?? 'Pelanggan'), ENT_QUOTES, 'UTF-8') ?>
                    </h1>
                    <p class="text-xs sm:text-sm text-emerald-100 mt-1">
                        <span class="font-mono font-bold text-white">@<?= htmlspecialchars((string) ($authUser['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                        &middot; <?= htmlspecialchars((string) ($authUser['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        <?php if (!empty($authUser['no_hp'])): ?>
                            &middot; <?= htmlspecialchars((string) $authUser['no_hp'], ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="/booking" class="px-5 py-3 rounded-xl bg-uin-gold hover:bg-uin-goldHover text-uin-black font-bold text-sm transition-all inline-flex items-center gap-2 shadow-sm whitespace-nowrap">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    <span>Booking Lapangan Baru</span>
                </a>
                <form method="POST" action="/logout" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="px-4 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-bold text-sm transition-all inline-flex items-center gap-2 whitespace-nowrap">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Keluar / Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">
    <!-- Ringkasan Cepat Pelanggan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Tiket Aktif Anda</p>
            <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums"><?= count($activeTickets) ?> Jadwal</p>
            <p class="text-xs text-uin-green font-semibold mt-1">Siap scan E-Ticket QR di arena</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Riwayat Sewa</p>
            <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums"><?= count($userReservations) ?> Transaksi</p>
            <p class="text-xs text-slate-500 mt-1">Tercatat pada akun @<?= htmlspecialchars((string) ($authUser['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Lapangan Tersedia</p>
            <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums"><?= count($courts) ?> Arena</p>
            <p class="text-xs text-slate-500 mt-1">Vinyl Pro &amp; Sintetis Arena</p>
        </div>
    </div>

    <!-- Pratinjau E-Ticket QR Aktif -->
    <?php if (is_array($featuredTicket)): ?>
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="bg-uin-black text-white px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <i data-lucide="qr-code" class="w-5 h-5 text-uin-gold"></i>
                    <h2 class="font-bold text-sm sm:text-base">E-Ticket QR Pertandingan Aktif</h2>
                </div>
                <span class="font-mono text-xs font-extrabold text-uin-gold">#<?= htmlspecialchars((string) $featuredTicket['kode_booking'], ENT_QUOTES, 'UTF-8') ?></span>
            </div>
            <div class="p-6 grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
                <div class="md:col-span-8 space-y-3">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-uin-green">Lapangan Terpilih</p>
                        <h3 class="text-xl font-extrabold text-uin-black"><?= htmlspecialchars((string) $featuredTicket['nama_lapangan'], ENT_QUOTES, 'UTF-8') ?></h3>
                    </div>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 pt-2 border-t border-slate-100 text-xs sm:text-sm">
                        <div>
                            <p class="text-slate-400 font-semibold">Tanggal Main</p>
                            <p class="font-bold text-uin-black mt-0.5"><?= htmlspecialchars((string) $featuredTicket['tanggal_main'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-semibold">Slot Waktu</p>
                            <p class="font-bold text-uin-black mt-0.5 tabular-nums"><?= htmlspecialchars((string) $featuredTicket['slot_jam'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <div>
                            <p class="text-slate-400 font-semibold">Total Biaya</p>
                            <p class="font-extrabold text-uin-green mt-0.5 tabular-nums">Rp <?= number_format((float) $featuredTicket['total_biaya'], 0, ',', '.') ?></p>
                        </div>
                    </div>
                    <div class="pt-2 flex flex-wrap gap-3">
                        <a href="/riwayat" class="px-4 py-2 rounded-xl bg-uin-green text-white text-xs font-bold hover:bg-uin-greenDark transition-colors inline-flex items-center gap-1.5">
                            <i data-lucide="ticket" class="w-3.5 h-3.5"></i>
                            <span>Kelola Semua E-Ticket</span>
                        </a>
                        <a href="/booking" class="px-4 py-2 rounded-xl border border-slate-200 text-uin-black text-xs font-bold hover:bg-slate-50 transition-colors">
                            Pesan Jadwal Lain
                        </a>
                    </div>
                </div>
                <div class="md:col-span-4 flex flex-col items-center justify-center p-5 rounded-2xl bg-slate-50 border border-dashed border-slate-300">
                    <!-- Deterministic QR Code SVG Preview -->
                    <svg class="w-28 h-28 text-uin-black" viewBox="0 0 100 100" fill="currentColor" aria-label="QR Code E-Ticket">
                        <rect x="6" y="6" width="26" height="26" rx="3" fill="none" stroke="currentColor" stroke-width="6"/>
                        <rect x="14" y="14" width="10" height="10" rx="1"/>
                        <rect x="68" y="6" width="26" height="26" rx="3" fill="none" stroke="currentColor" stroke-width="6"/>
                        <rect x="76" y="14" width="10" height="10" rx="1"/>
                        <rect x="6" y="68" width="26" height="26" rx="3" fill="none" stroke="currentColor" stroke-width="6"/>
                        <rect x="14" y="76" width="10" height="10" rx="1"/>
                        <rect x="42" y="10" width="8" height="8"/><rect x="54" y="18" width="8" height="8"/>
                        <rect x="40" y="38" width="10" height="10"/><rect x="54" y="40" width="10" height="10"/>
                        <rect x="10" y="42" width="10" height="10"/><rect x="24" y="48" width="8" height="8"/>
                        <rect x="72" y="44" width="10" height="10"/><rect x="84" y="56" width="8" height="8"/>
                        <rect x="44" y="60" width="8" height="8"/><rect x="56" y="70" width="10" height="10"/>
                        <rect x="72" y="74" width="10" height="10"/><rect x="86" y="84" width="8" height="8"/>
                    </svg>
                    <p class="font-mono text-[11px] font-bold text-slate-500 mt-2">
                        CHECK-IN · #<?= htmlspecialchars((string) $featuredTicket['kode_booking'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-uin-greenLight text-uin-green flex items-center justify-center mx-auto">
                <i data-lucide="calendar" class="w-6 h-6"></i>
            </div>
            <h2 class="text-lg font-extrabold text-uin-black">Belum Ada Reservasi Aktif</h2>
            <p class="text-sm text-slate-600 max-w-md mx-auto">Pilih jadwal bermain di Lapangan Vinyl Pro atau Sintetis Arena untuk mendapatkan E-Ticket QR instan.</p>
            <div class="pt-2">
                <a href="/booking" class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-uin-green text-white font-bold text-sm hover:bg-uin-greenDark transition-colors">
                    <i data-lucide="calendar-check" class="w-4 h-4"></i>
                    <span>Cek Jadwal &amp; Booking Sekarang</span>
                </a>
            </div>
        </div>
    <?php endif; ?>

    <!-- Riwayat Transaksi Pelanggan -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-extrabold text-uin-black">Riwayat Pemesanan Terakhir</h2>
                <p class="text-xs text-slate-500">Daftar transaksi reservasi terkait akun Anda.</p>
            </div>
            <a href="/riwayat" class="text-xs font-bold text-uin-green hover:underline">Lihat Selengkapnya</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-5">Kode</th>
                        <th class="py-3 px-5">Lapangan</th>
                        <th class="py-3 px-5">Jadwal</th>
                        <th class="py-3 px-5">Total</th>
                        <th class="py-3 px-5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php if (empty($userReservations)): ?>
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400 text-xs">Belum ada riwayat pemesanan pada akun ini.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($userReservations as $r): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="py-3.5 px-5 font-mono text-xs font-extrabold text-uin-black">#<?= htmlspecialchars((string) $r['kode_booking'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="py-3.5 px-5 font-semibold text-uin-black"><?= htmlspecialchars((string) $r['nama_lapangan'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="py-3.5 px-5 text-xs text-slate-600 tabular-nums"><?= htmlspecialchars((string) $r['tanggal_main'], ENT_QUOTES, 'UTF-8') ?> &middot; <?= htmlspecialchars((string) $r['slot_jam'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="py-3.5 px-5 font-extrabold text-uin-green tabular-nums">Rp <?= number_format((float) $r['total_biaya'], 0, ',', '.') ?></td>
                                <td class="py-3.5 px-5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold <?= $r['status_reservasi'] === 'aktif' ? 'bg-emerald-100 text-emerald-800' : ($r['status_reservasi'] === 'selesai' ? 'bg-slate-100 text-slate-700' : 'bg-red-100 text-red-700') ?>">
                                        <?= htmlspecialchars(ucfirst((string) $r['status_reservasi']), ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php
require dirname(__DIR__) . '/layouts/footer.php';
