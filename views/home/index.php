<?php

declare(strict_types=1);

use App\Models\LapanganSintetis;
use App\Models\LapanganVinyl;

$availVinyl = $totalSlots - $bookedVinyl;
$availSintetis = $totalSlots - $bookedSintetis;
$pctVinyl = (int) round(($availVinyl / max(1, $totalSlots)) * 100);
$pctSintetis = (int) round(($availSintetis / max(1, $totalSlots)) * 100);
?>
<section>
    <!-- Hero -->
    <div class="relative bg-uin-black overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-32 -left-24 w-[540px] h-[540px] rounded-full bg-uin-green/35 blur-[120px]"></div>
            <div class="absolute top-10 right-0 w-[440px] h-[440px] rounded-full bg-emerald-500/15 blur-[110px]"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-uin-greenDeep/75 via-uin-black/90 to-uin-black"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-24 sm:pt-16 sm:pb-28">
            <div class="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/[0.08] border border-white/15 text-slate-200 text-xs font-semibold">
                        <span>Sistem Reservasi Resmi Kampus • UIN Raden Intan Lampung</span>
                    </div>

                    <h1 class="font-display text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-white leading-[1.15] tracking-tight">
                        Booking Lapangan Futsal
                        <span class="block text-uin-gold mt-1">UIN Raden Intan</span>
                        <span class="block text-white/95 font-bold text-2xl sm:text-3xl lg:text-[34px] mt-1.5">Lebih Cepat, Praktis &amp; Terjadwal</span>
                    </h1>

                    <p class="text-slate-300/90 text-sm sm:text-base max-w-xl leading-relaxed">
                        Cek ketersediaan jadwal lapangan Vinyl Pro &amp; Sintetis Arena secara akurat, tambahkan sewa perlengkapan pertandingan dalam satu transaksi, dan dapatkan E-Ticket QR resmi tanpa antre.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-1">
                        <a href="/booking" class="px-6 py-3.5 rounded-xl bg-uin-gold hover:bg-uin-goldHover text-uin-black font-extrabold text-sm transition-all inline-flex items-center gap-2">
                            <span>Booking Lapangan Sekarang</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a href="#katalog-lapangan" class="px-5 py-3.5 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] border border-white/15 text-white font-semibold text-sm transition-all inline-flex items-center gap-2">
                            <i data-lucide="layers" class="w-4 h-4 text-uin-gold"></i>
                            <span>Lihat Spesifikasi Lapangan</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center lg:justify-end">
                    <div class="w-full max-w-md bg-white/[0.08] backdrop-blur-xl border border-white/15 rounded-3xl p-6 sm:p-7 text-white shadow-2xl">
                        <div class="flex items-center justify-between gap-2 mb-5">
                            <span class="text-[11px] font-extrabold uppercase tracking-widest text-uin-gold">Status Arena Hari Ini</span>
                            <span class="px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                Buka • 08:00 - 23:00
                            </span>
                        </div>

                        <div class="flex items-center gap-4 pb-5 border-b border-white/10">
                            <div class="w-16 h-16 shrink-0"><?= renderCrestLogoSvg() ?></div>
                            <div>
                                <h3 class="font-extrabold text-lg text-white">Sport Center Futsal</h3>
                                <p class="text-xs text-slate-300 mt-1">Kampus UIN Raden Intan, Sukarame, Bandar Lampung</p>
                            </div>
                        </div>

                        <div class="space-y-4 pt-5 text-xs">
                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="font-semibold text-slate-200">Lapangan A (Vinyl Pro)</span>
                                    <span class="font-bold text-uin-gold tabular-nums"><?= $availVinyl ?> Slot Tersedia</span>
                                </div>
                                <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                                    <div class="h-full bg-uin-gold rounded-full" style="width: <?= $pctVinyl ?>%"></div>
                                </div>
                            </div>

                            <div>
                                <div class="flex justify-between items-center mb-1.5">
                                    <span class="font-semibold text-slate-200">Lapangan B (Sintetis Arena)</span>
                                    <span class="font-bold text-uin-gold tabular-nums"><?= $availSintetis ?> Slot Tersedia</span>
                                </div>
                                <div class="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                                    <div class="h-full bg-emerald-400 rounded-full" style="width: <?= $pctSintetis ?>%"></div>
                                </div>
                            </div>
                        </div>

                        <a href="/booking" class="mt-6 w-full py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-bold text-white flex items-center justify-center gap-1.5">
                            <span>Lihat Matriks Jadwal Lengkap</span>
                            <i data-lucide="chevron-right" class="w-4 h-4 text-uin-gold"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Quick Availability Bar -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20">
        <form action="/booking" method="GET" class="bg-white rounded-3xl shadow-xl border border-slate-200/90 p-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-4">
                    <label for="quick-date" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">Tanggal Main</label>
                    <input type="date" id="quick-date" name="tanggal" value="2026-11-27" min="2026-11-27" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-uin-black">
                </div>
                <div class="md:col-span-5">
                    <label for="quick-court" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2">Jenis Lapangan</label>
                    <select id="quick-court" name="lapangan" class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-uin-black">
                        <option value="1">Lapangan A - Vinyl Pro (Diskon 10%)</option>
                        <option value="2">Lapangan B - Sintetis Arena (Monofilament)</option>
                    </select>
                </div>
                <div class="md:col-span-3">
                    <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-uin-gold hover:bg-uin-goldHover text-uin-black font-extrabold text-sm transition-all flex items-center justify-center gap-2">
                        <i data-lucide="search" class="w-4 h-4"></i>
                        <span>Cek Ketersediaan</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Court Catalog -->
    <div id="katalog-lapangan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div class="mb-10">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-uin-black tracking-tight">Pilihan Lapangan Futsal</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-1">Dua tipe lapangan berstandar nasional dengan perhitungan tarif otomatis sesuai spesifikasi lantai.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <?php foreach ($courts as $court): ?>
                <?php $isVinyl = $court instanceof LapanganVinyl; ?>
                <div class="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex flex-col">
                    <div class="relative h-56 <?= $isVinyl ? 'bg-[#0C4425]' : 'bg-[#0C2618]' ?> overflow-hidden text-white">
                        <?php if ($isVinyl): ?>
                            <svg viewBox="0 0 600 260" class="absolute inset-0 w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi 2D Lapangan A Vinyl Pro">
                                <defs>
                                    <linearGradient id="vinylGradPhp<?= $court->getIdLapangan() ?>" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#0E4F2B"/>
                                        <stop offset="50%" stop-color="#146B3A"/>
                                        <stop offset="100%" stop-color="#0A361D"/>
                                    </linearGradient>
                                    <pattern id="vinylGridPhp<?= $court->getIdLapangan() ?>" width="24" height="24" patternUnits="userSpaceOnUse">
                                        <path d="M 24 0 L 0 0 0 24" fill="none" stroke="#FFFFFF" stroke-width="0.6" stroke-opacity="0.06"/>
                                    </pattern>
                                </defs>
                                <rect width="600" height="260" fill="url(#vinylGradPhp<?= $court->getIdLapangan() ?>)"/>
                                <rect width="600" height="260" fill="url(#vinylGridPhp<?= $court->getIdLapangan() ?>)"/>
                                <!-- 2D Top-Down Futsal Court Markings -->
                                <rect x="44" y="24" width="512" height="212" rx="4" fill="none" stroke="#F2D624" stroke-width="2.8" stroke-opacity="0.9"/>
                                <line x1="300" y1="24" x2="300" y2="236" stroke="#FFFFFF" stroke-width="2.2" stroke-opacity="0.85"/>
                                <circle cx="300" cy="130" r="40" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-opacity="0.85"/>
                                <circle cx="300" cy="130" r="4" fill="#F2D624"/>
                                <!-- Left & Right Futsal 6m Penalty D-Arcs & Goals -->
                                <path d="M 44 74 A 56 56 0 0 1 44 186" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-opacity="0.85"/>
                                <path d="M 556 74 A 56 56 0 0 0 556 186" fill="none" stroke="#FFFFFF" stroke-width="2.2" stroke-opacity="0.85"/>
                                <rect x="34" y="106" width="10" height="48" fill="none" stroke="#F2D624" stroke-width="2"/>
                                <rect x="556" y="106" width="10" height="48" fill="none" stroke="#F2D624" stroke-width="2"/>
                                <circle cx="112" cy="130" r="3" fill="#FFFFFF" fill-opacity="0.85"/>
                                <circle cx="488" cy="130" r="3" fill="#FFFFFF" fill-opacity="0.85"/>
                                <!-- Corner Arcs -->
                                <path d="M 44 36 A 12 12 0 0 0 56 24" fill="none" stroke="#F2D624" stroke-width="2"/>
                                <path d="M 544 24 A 12 12 0 0 0 556 36" fill="none" stroke="#F2D624" stroke-width="2"/>
                                <path d="M 44 224 A 12 12 0 0 1 56 236" fill="none" stroke="#F2D624" stroke-width="2"/>
                                <path d="M 544 236 A 12 12 0 0 1 556 224" fill="none" stroke="#F2D624" stroke-width="2"/>
                            </svg>
                        <?php else: ?>
                            <svg viewBox="0 0 600 260" class="absolute inset-0 w-full h-full object-cover" xmlns="http://www.w3.org/2000/svg" aria-label="Ilustrasi 2D Lapangan B Sintetis Arena">
                                <defs>
                                    <linearGradient id="turfGradPhp<?= $court->getIdLapangan() ?>" x1="0%" y1="0%" x2="100%" y2="100%">
                                        <stop offset="0%" stop-color="#0B0F0D"/>
                                        <stop offset="55%" stop-color="#14532D"/>
                                        <stop offset="100%" stop-color="#146B3A"/>
                                    </linearGradient>
                                    <pattern id="turfStripesPhp<?= $court->getIdLapangan() ?>" width="48" height="260" patternUnits="userSpaceOnUse">
                                        <rect width="24" height="260" fill="#FFFFFF" fill-opacity="0.04"/>
                                    </pattern>
                                </defs>
                                <rect width="600" height="260" fill="url(#turfGradPhp<?= $court->getIdLapangan() ?>)"/>
                                <rect width="600" height="260" fill="url(#turfStripesPhp<?= $court->getIdLapangan() ?>)"/>
                                <!-- 2D Top-Down Futsal Court Markings -->
                                <rect x="44" y="24" width="512" height="212" rx="4" fill="none" stroke="#FFFFFF" stroke-width="2.8" stroke-opacity="0.9"/>
                                <line x1="300" y1="24" x2="300" y2="236" stroke="#F2D624" stroke-width="2.2" stroke-opacity="0.85"/>
                                <circle cx="300" cy="130" r="40" fill="none" stroke="#F2D624" stroke-width="2.2" stroke-opacity="0.85"/>
                                <circle cx="300" cy="130" r="4" fill="#FFFFFF"/>
                                <!-- Left & Right Futsal 6m Penalty D-Arcs & Goals -->
                                <path d="M 44 74 A 56 56 0 0 1 44 186" fill="none" stroke="#F2D624" stroke-width="2.2" stroke-opacity="0.85"/>
                                <path d="M 556 74 A 56 56 0 0 0 556 186" fill="none" stroke="#F2D624" stroke-width="2.2" stroke-opacity="0.85"/>
                                <rect x="34" y="106" width="10" height="48" fill="none" stroke="#FFFFFF" stroke-width="2"/>
                                <rect x="556" y="106" width="10" height="48" fill="none" stroke="#FFFFFF" stroke-width="2"/>
                                <circle cx="112" cy="130" r="3" fill="#F2D624"/>
                                <circle cx="488" cy="130" r="3" fill="#F2D624"/>
                                <!-- Corner Arcs -->
                                <path d="M 44 36 A 12 12 0 0 0 56 24" fill="none" stroke="#FFFFFF" stroke-width="2"/>
                                <path d="M 544 24 A 12 12 0 0 0 556 36" fill="none" stroke="#FFFFFF" stroke-width="2"/>
                                <path d="M 44 224 A 12 12 0 0 1 56 236" fill="none" stroke="#FFFFFF" stroke-width="2"/>
                                <path d="M 544 236 A 12 12 0 0 1 556 224" fill="none" stroke="#FFFFFF" stroke-width="2"/>
                            </svg>
                        <?php endif; ?>
                        <div class="absolute inset-0 bg-gradient-to-t from-uin-black/85 via-uin-black/15 to-uin-black/45"></div>
                        <div class="relative z-10 h-full p-6 flex flex-col justify-between">
                            <div class="flex items-center justify-between">
                                <span class="px-3 py-1 rounded-full bg-emerald-500 text-white text-xs font-bold shadow-sm">Tersedia</span>
                                <?php if ($isVinyl): ?>
                                    <span class="px-3 py-1 rounded-full bg-uin-gold text-uin-black text-xs font-extrabold shadow-sm">Diskon <?= number_format($court->getDiskon(), 0) ?>%</span>
                                <?php else: ?>
                                    <span class="px-3 py-1 rounded-full bg-uin-black/90 text-uin-gold text-xs font-bold border border-uin-gold/30 shadow-sm">Rumput Monofilament</span>
                                <?php endif; ?>
                            </div>
                            <div>
                                <p class="text-xs text-uin-gold font-semibold uppercase tracking-wider"><?= htmlspecialchars($court->getLokasi(), ENT_QUOTES, 'UTF-8') ?></p>
                                <h3 class="text-xl sm:text-2xl font-extrabold"><?= htmlspecialchars($court->getNamaLapangan(), ENT_QUOTES, 'UTF-8') ?></h3>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between space-y-6">
                        <div class="grid grid-cols-2 gap-3">
                            <?php if ($isVinyl): ?>
                                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                                    <p class="text-[11px] text-slate-500">Ketebalan Lantai</p>
                                    <p class="text-sm font-bold text-uin-black"><?= number_format($court->getKetebalanLantai(), 0) ?>mm</p>
                                </div>
                                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                                    <p class="text-[11px] text-slate-500">Sertifikasi Arena</p>
                                    <p class="text-sm font-bold text-uin-green">Standar Nasional</p>
                                </div>
                            <?php elseif ($court instanceof LapanganSintetis): ?>
                                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                                    <p class="text-[11px] text-slate-500">Jenis Rumput</p>
                                    <p class="text-sm font-bold text-uin-black"><?= htmlspecialchars($court->getJenisRumput(), ENT_QUOTES, 'UTF-8') ?></p>
                                </div>
                                <div class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                                    <p class="text-[11px] text-slate-500">Biaya Perawatan</p>
                                    <p class="text-sm font-bold text-uin-green tabular-nums">Rp <?= number_format($court->getBiayaPerawatan(), 0, ',', '.') ?> / sesi</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold text-slate-500">Tarif Sewa Lapangan</p>
                                <p class="text-2xl font-extrabold text-uin-green tabular-nums">Rp <?= number_format($court->getHargaPerJam(), 0, ',', '.') ?> <span class="text-xs font-medium text-slate-500">/ jam</span></p>
                            </div>
                            <a href="/booking?lapangan=<?= $court->getIdLapangan() ?>" class="px-5 py-3 rounded-xl bg-uin-green hover:bg-uin-greenDark text-white font-bold text-sm transition-all">
                                Pilih Jadwal
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Equipment Showcase -->
    <div class="bg-white border-y border-slate-200/80 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-uin-black tracking-tight">Sewa Perlengkapan Tambahan</h2>
                <p class="text-slate-600 text-sm sm:text-base mt-2">Lengkapi kebutuhan tanding tim Anda langsung saat melakukan reservasi jadwal.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <?php foreach ($equipment as $item): ?>
                    <div class="bg-slate-50 rounded-2xl border border-slate-200/80 p-6 flex flex-col justify-between hover:-translate-y-1 hover:border-uin-green/50 hover:bg-white transition-all">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-xs font-bold text-uin-green">Stok: <?= (int) $item['stok'] ?> <?= htmlspecialchars((string) $item['satuan'], ENT_QUOTES, 'UTF-8') ?></span>
                            </div>
                            <h3 class="font-bold text-lg text-uin-black"><?= htmlspecialchars((string) $item['nama'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="text-xs text-slate-500 mt-1 leading-relaxed"><?= htmlspecialchars((string) $item['deskripsi'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <div class="pt-5 mt-5 border-t border-slate-200/70 flex items-center justify-between">
                            <p class="text-base font-extrabold text-uin-green tabular-nums">Rp <?= number_format((float) $item['harga_sewa'], 0, ',', '.') ?> <span class="text-xs font-normal text-slate-500">/ <?= htmlspecialchars((string) $item['satuan'], ENT_QUOTES, 'UTF-8') ?></span></p>
                            <a href="/booking" class="px-4 py-2 rounded-xl bg-uin-black hover:bg-uin-green text-white text-xs font-bold transition-colors">+ Sewa</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
