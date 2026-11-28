<?php

declare(strict_types=1);

use App\Config\Database;

$dbInstance = Database::getInstance();
$dbStatusLabel = $dbInstance->getConnectionStatusLabel();
$isNeonLive = $dbInstance->isNeonConnected();
?>
    </main>

    <footer class="bg-uin-black text-white border-t border-neutral-800 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-neutral-800">
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-14 h-14 shrink-0">
                            <?= renderCrestLogoSvg() ?>
                        </div>
                        <div>
                            <h3 class="font-extrabold text-lg tracking-tight text-white">FUTSAL UIN RADEN INTAN</h3>
                            <p class="text-xs font-semibold text-uin-gold">Unit Kegiatan &amp; Sarana Olahraga Kampus</p>
                        </div>
                    </div>
                </div>
                <div class="md:col-span-4 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-uin-gold">Lokasi &amp; Jam Operasional</h4>
                    <div class="space-y-2.5 text-xs sm:text-sm text-slate-300">
                        <p class="flex items-start gap-2.5">
                            <i data-lucide="map-pin" class="w-4 h-4 text-uin-gold shrink-0 mt-0.5"></i>
                            <span>Jl. Letnan Kolonel H. Endro Suratmin, Sukarame, Bandar Lampung, Lampung 35131</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <i data-lucide="clock" class="w-4 h-4 text-uin-gold shrink-0"></i>
                            <span>Setiap Hari: 08:00 - 23:00 WIB</span>
                        </p>
                        <p class="flex items-center gap-2.5">
                            <i data-lucide="phone" class="w-4 h-4 text-uin-gold shrink-0"></i>
                            <span>+62 812-7200-1968 (Admin Arena)</span>
                        </p>
                    </div>
                </div>
                <div class="md:col-span-3 space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-uin-gold">Menu Cepat &amp; Portal</h4>
                    <ul class="space-y-2 text-xs sm:text-sm text-slate-300">
                        <li><a href="/" class="hover:text-uin-gold transition-colors">Beranda &amp; Katalog Lapangan</a></li>
                        <li><a href="/booking" class="hover:text-uin-gold transition-colors">Cek Jadwal &amp; Booking</a></li>
                        <li><a href="/login" class="hover:text-uin-gold transition-colors">Sign In &amp; Daftar Pelanggan</a></li>
                        <li><a href="/admin/login" class="hover:text-uin-gold transition-colors">Portal Login Administrator</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <p>&copy; 2026 Futsal UIN Raden Intan Lampung. Seluruh hak cipta dilindungi.</p>
                <a href="/api/db-status" class="inline-flex items-center gap-2 font-medium <?= $isNeonLive ? 'text-emerald-400 hover:text-emerald-300' : 'text-amber-300 hover:text-amber-200' ?> transition-colors">
                    <i data-lucide="database" class="w-3.5 h-3.5"></i>
                    <span><?= htmlspecialchars($dbStatusLabel, ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            </div>
        </div>
    </footer>

    <!-- Auth Profile Modal -->
    <div id="auth-modal" class="fixed inset-0 z-50 hidden bg-uin-black/75 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-slate-200">
            <div class="bg-uin-black px-6 py-5 text-white flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-base">Akun Penyewa UIN Raden Intan</h3>
                    <p class="text-[11px] text-uin-gold">Perbarui profil penyewa aktif</p>
                </div>
                <button type="button" onclick="closeModal('auth-modal')" class="p-1.5 rounded-lg hover:bg-white/15 text-slate-300">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            <form onsubmit="submitProfileForm(event)" class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Lengkap</label>
                    <input type="text" id="auth-name-input" required value="<?= htmlspecialchars((string) ($activeUser['nama'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email</label>
                    <input type="email" id="auth-email-input" required value="<?= htmlspecialchars((string) ($activeUser['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nomor WhatsApp</label>
                    <input type="text" id="auth-phone-input" required value="<?= htmlspecialchars((string) ($activeUser['no_hp'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div class="pt-2 flex gap-3">
                    <button type="button" onclick="closeModal('auth-modal')" class="flex-1 py-3 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600">Batal</button>
                    <button type="submit" class="flex-1 py-3 rounded-xl bg-uin-green text-white text-sm font-bold">Simpan Profil</button>
                </div>
            </form>
        </div>
    </div>

    <script src="/assets/js/app.js"></script>
    <script>
        if (window.lucide) {
            window.lucide.createIcons();
        }
    </script>
</body>
</html>
