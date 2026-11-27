<?php

declare(strict_types=1);

use App\Models\Jadwal;

$timeSlots = Jadwal::TIME_SLOTS;
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12"
    id="php-booking-root"
    data-courts='<?= htmlspecialchars(json_encode($courtsPayload, JSON_THROW_ON_ERROR), ENT_QUOTES, 'UTF-8') ?>'
    data-equipment='<?= htmlspecialchars(json_encode($equipment, JSON_THROW_ON_ERROR), ENT_QUOTES, 'UTF-8') ?>'
    data-booked='<?= htmlspecialchars(json_encode($bookedSlots, JSON_THROW_ON_ERROR), ENT_QUOTES, 'UTF-8') ?>'
    data-selected-court="<?= (int) $selectedCourtId ?>"
    data-selected-date="<?= htmlspecialchars($selectedDate, ENT_QUOTES, 'UTF-8') ?>">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <a href="/" class="text-xs font-semibold text-uin-green hover:underline inline-flex items-center gap-1 mb-2">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Beranda
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-uin-black tracking-tight">Cek Jadwal &amp; Reservasi Lapangan</h1>
            <p class="text-sm text-slate-600 mt-1">Pilih lapangan, tanggal main, slot jam, serta perlengkapan tambahan.</p>
        </div>
        <div class="bg-white px-4 py-2.5 rounded-2xl border border-slate-200 shadow-sm text-xs font-semibold text-slate-700">
            Penyewa Aktif: <strong class="text-uin-black"><?= htmlspecialchars((string) $activeUser['nama'], ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 xl:col-span-8 space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-uin-black mb-4">1. Pilih Lapangan &amp; Tanggal Main</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5" id="booking-court-tabs"></div>
                <input type="date" id="booking-date-input" value="<?= htmlspecialchars($selectedDate, ENT_QUOTES, 'UTF-8') ?>" min="2026-11-27" class="px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-sm font-bold">
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-uin-black mb-4">2. Pilih Slot Waktu (08:00 - 22:00 WIB)</h2>
                <div id="booking-slots-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                    <?php foreach ($timeSlots as $slot): ?>
                        <?php $isBooked = in_array($slot, $bookedSlots, true); ?>
                        <button type="button" data-slot="<?= htmlspecialchars($slot, ENT_QUOTES, 'UTF-8') ?>" class="slot-btn p-3 rounded-xl border text-left transition-all <?= $isBooked ? 'bg-slate-100 border-slate-200 text-slate-400' : 'bg-white border-uin-green/40 hover:border-uin-green text-uin-black' ?>">
                            <span class="block text-xs font-bold"><?= htmlspecialchars($slot, ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="block text-[10px] font-bold uppercase mt-1"><?= $isBooked ? 'Dipesan' : 'Tersedia' ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/90 p-6 shadow-sm">
                <h2 class="text-lg font-bold text-uin-black mb-4">3. Tambah Sewa Perlengkapan (Opsional)</h2>
                <div id="booking-equipment-list" class="space-y-3"></div>
            </div>
        </div>

        <div class="lg:col-span-5 xl:col-span-4 lg:sticky lg:top-24">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="bg-uin-green px-6 py-4 text-white flex items-center justify-between">
                    <h3 class="font-bold text-base">Ringkasan Reservasi</h3>
                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-white/15 text-uin-gold">Otomatis</span>
                </div>
                <div class="p-6 space-y-5">
                    <div id="summary-cost-breakdown" class="space-y-2.5 text-sm"></div>
                    <div class="border-t-2 border-dashed border-slate-200 pt-4 flex items-center justify-between">
                        <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Biaya</span>
                        <span id="summary-grand-total" class="text-2xl font-extrabold text-uin-green tabular-nums">Rp 0</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <label class="cursor-pointer"><input type="radio" name="payment-method" value="QRIS Instan" checked class="mr-1"><span class="text-xs font-bold">QRIS</span></label>
                        <label class="cursor-pointer"><input type="radio" name="payment-method" value="Transfer Bank" class="mr-1"><span class="text-xs font-bold">Transfer</span></label>
                        <label class="cursor-pointer"><input type="radio" name="payment-method" value="Tunai di Lokasi" class="mr-1"><span class="text-xs font-bold">Tunai</span></label>
                    </div>
                    <button type="button" onclick="submitPhpBooking()" class="w-full py-4 px-6 rounded-xl bg-uin-gold hover:bg-uin-goldHover text-uin-black font-extrabold text-sm transition-all">
                        Konfirmasi &amp; Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
