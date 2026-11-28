<?php

declare(strict_types=1);

$activeView = 'admin_dashboard';
$activeUser = $authUser;
require dirname(__DIR__) . '/layouts/header.php';
?>
<section class="bg-uin-black text-white border-b border-neutral-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-1.5">
                <p class="text-xs font-extrabold uppercase tracking-wider text-uin-gold">
                    Administrator · <?= htmlspecialchars((string) ($authUser['hak_akses'] ?? 'Super Admin Arena'), ENT_QUOTES, 'UTF-8') ?>
                </p>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Dashboard Administrator &amp; Manajemen Akun
                </h1>
                <p class="text-xs sm:text-sm text-slate-300">
                    Masuk sebagai <strong class="text-white"><?= htmlspecialchars((string) ($authUser['nama'] ?? 'Admin'), ENT_QUOTES, 'UTF-8') ?></strong>
                    (<span class="font-mono text-uin-gold">@<?= htmlspecialchars((string) ($authUser['username'] ?? 'admin_uin'), ENT_QUOTES, 'UTF-8') ?></span>)
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="/admin" class="px-5 py-3 rounded-xl bg-uin-gold hover:bg-uin-goldHover text-uin-black font-bold text-sm transition-all inline-flex items-center gap-2 whitespace-nowrap">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                    <span>Panel Operasional &amp; Export</span>
                </a>
                <form method="POST" action="/logout" class="inline">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="px-4 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-sm transition-all inline-flex items-center gap-2 whitespace-nowrap">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                        <span>Keluar / Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">
    <!-- 4 KPI Ringkasan Arena -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pendapatan Lunas</p>
            <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums">Rp <?= number_format((float) $paidRevenue, 0, ',', '.') ?></p>
            <p class="text-xs text-uin-green font-semibold mt-1">Akumulasi pembayaran lunas</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Reservasi Aktif</p>
            <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums"><?= (int) $activeCount ?> Booking</p>
            <p class="text-xs text-slate-500 mt-1 tabular-nums">Dari <?= count($reservations) ?> total transaksi</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Pengguna Terdaftar</p>
            <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums"><?= count($registeredUsers) ?> Akun</p>
            <p class="text-xs text-slate-500 mt-1">Tabel akun Neon PostgreSQL</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Stok Perlengkapan</p>
            <p class="text-2xl font-extrabold text-uin-black mt-2 tabular-nums"><?= (int) $totalStock ?> Unit</p>
            <p class="text-xs text-slate-500 mt-1">Bola, Rompi Tim, Sepatu Futsal</p>
        </div>
    </div>

    <!-- Tabel Pengguna Terdaftar (Tabel akun) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-extrabold text-uin-black">Daftar Pengguna Terdaftar</h2>
                <p class="text-xs text-slate-500">Data seluruh akun pelanggan dan administrator dari database.</p>
            </div>
            <span class="text-xs font-bold <?= $isNeonLive ? 'text-uin-green' : 'text-amber-700' ?>">
                <?= htmlspecialchars((string) ($dbStatusLabel ?? ''), ENT_QUOTES, 'UTF-8') ?>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3.5 px-5">ID</th>
                        <th class="py-3.5 px-5">Nama Lengkap</th>
                        <th class="py-3.5 px-5">Username</th>
                        <th class="py-3.5 px-5">Email</th>
                        <th class="py-3.5 px-5">No. WhatsApp</th>
                        <th class="py-3.5 px-5">Peran</th>
                        <th class="py-3.5 px-5">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    <?php foreach ($registeredUsers as $u): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="py-3.5 px-5 font-mono text-xs font-bold text-slate-500 tabular-nums">#<?= (int) ($u['id_akun'] ?? 0) ?></td>
                            <td class="py-3.5 px-5 font-bold text-uin-black"><?= htmlspecialchars((string) ($u['nama'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="py-3.5 px-5 font-mono text-xs font-semibold text-uin-green">@<?= htmlspecialchars((string) ($u['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="py-3.5 px-5 text-xs text-slate-600"><?= htmlspecialchars((string) ($u['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="py-3.5 px-5 text-xs font-mono text-slate-600"><?= htmlspecialchars((string) ($u['no_hp'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td class="py-3.5 px-5">
                                <?php $role = (string) ($u['role'] ?? 'penyewa'); ?>
                                <span class="px-2.5 py-1 rounded-full text-xs font-bold <?= $role === 'admin' ? 'bg-uin-black text-uin-gold' : 'bg-emerald-100 text-emerald-800' ?>">
                                    <?= $role === 'admin' ? 'Administrator' : 'Pelanggan' ?>
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-xs text-slate-500 tabular-nums"><?= htmlspecialchars((string) ($u['created_at'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php
require dirname(__DIR__) . '/layouts/footer.php';
