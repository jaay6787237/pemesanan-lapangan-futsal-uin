import { useState } from 'react';
import {
  ArrowLeft,
  Banknote,
  Check,
  CheckCircle2,
  Dribbble,
  Footprints,
  Landmark,
  Lock,
  Minus,
  Plus,
  QrCode,
  Receipt,
  Shirt,
} from 'lucide-react';
import {
  ArenaState,
  JadwalBentrokException,
  PaymentMethod,
  StokHabisException,
  TIME_SLOTS,
  UPCOMING_DATES,
  assertEquipmentStock,
  assertSlotAvailable,
  computeBookingSummary,
  formatDateIndo,
  formatRupiah,
} from '../domain/futsalEngine';

interface BookingViewProps {
  state: ArenaState;
  courtId: number;
  date: string;
  selectedSlots: string[];
  gearQty: Record<number, number>;
  onBackHome: () => void;
  onChangeCourt: (courtId: number) => void;
  onChangeDate: (date: string) => void;
  onToggleSlot: (slot: string) => void;
  onChangeGearQty: (eqId: number, nextQty: number) => void;
  onSubmitBooking: (method: PaymentMethod) => void;
  onNotify: (title: string, message: string, type: 'success' | 'error' | 'warning') => void;
}

function EquipmentThumb({ id }: { id: number }) {
  if (id === 1) {
    return (
      <div className="w-11 h-11 rounded-xl bg-[#146B3A] text-[#F2D624] flex items-center justify-center shrink-0">
        <Dribbble className="w-5 h-5" />
      </div>
    );
  }
  if (id === 2) {
    return (
      <div className="w-11 h-11 rounded-xl bg-[#0B0F0D] text-[#F2D624] flex items-center justify-center shrink-0">
        <Shirt className="w-5 h-5" />
      </div>
    );
  }
  return (
    <div className="w-11 h-11 rounded-xl bg-amber-100 text-[#0B0F0D] flex items-center justify-center shrink-0">
      <Footprints className="w-5 h-5" />
    </div>
  );
}

export function BookingView({
  state,
  courtId,
  date,
  selectedSlots,
  gearQty,
  onBackHome,
  onChangeCourt,
  onChangeDate,
  onToggleSlot,
  onChangeGearQty,
  onSubmitBooking,
  onNotify,
}: BookingViewProps) {
  const [paymentMethod, setPaymentMethod] = useState<PaymentMethod>('QRIS Instan');
  const [shakingSlot, setShakingSlot] = useState<string | null>(null);

  const activeCourt = state.courts.find((c) => c.id === courtId) ?? state.courts[0];
  const bookedList = state.bookedSlotsMap[`${courtId}_${date}`] ?? [];
  const summary = computeBookingSummary(activeCourt, selectedSlots, state.equipment, gearQty);

  const handleSlotClick = (slot: string) => {
    try {
      assertSlotAvailable(state.bookedSlotsMap, courtId, date, slot);
      onToggleSlot(slot);
    } catch (err) {
      if (err instanceof JadwalBentrokException) {
        setShakingSlot(slot);
        setTimeout(() => setShakingSlot(null), 320);
        onNotify('JadwalBentrokException', err.message, 'error');
      }
    }
  };

  const handleGearDelta = (eqId: number, delta: number) => {
    const item = state.equipment.find((e) => e.id === eqId);
    if (!item) return;
    const current = gearQty[eqId] ?? 0;
    const next = current + delta;
    if (next < 0) return;

    try {
      assertEquipmentStock(item, next);
      onChangeGearQty(eqId, next);
    } catch (err) {
      if (err instanceof StokHabisException) {
        onNotify('StokHabisException', err.message, 'warning');
      }
    }
  };

  return (
    <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
          <button
            type="button"
            onClick={onBackHome}
            className="text-xs font-semibold text-[#146B3A] hover:underline inline-flex items-center gap-1 mb-2"
          >
            <ArrowLeft className="w-3.5 h-3.5" />
            <span>Kembali ke Beranda</span>
          </button>
          <h1 className="text-2xl sm:text-3xl font-extrabold text-[#0B0F0D] tracking-tight">
            Cek Jadwal &amp; Reservasi Lapangan
          </h1>
          <p className="text-sm text-slate-600 mt-1">
            Pilih lapangan, tanggal main, slot jam, serta perlengkapan tambahan.
          </p>
        </div>
        <div className="flex items-center gap-2 bg-white px-4 py-2.5 rounded-2xl border border-slate-200 shadow-sm text-xs font-semibold text-slate-700">
          <span>
            Penyewa Aktif: <strong className="text-[#0B0F0D]">{state.currentUser.nama}</strong>
          </span>
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div className="lg:col-span-7 xl:col-span-8 space-y-6">
          {/* Step 1: Court & Date */}
          <div className="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-sm">
            <div className="flex items-center gap-2.5 mb-5">
              <span className="w-7 h-7 rounded-lg bg-[#146B3A] text-white text-xs font-bold flex items-center justify-center">
                1
              </span>
              <h2 className="text-lg font-bold text-[#0B0F0D]">Pilih Lapangan &amp; Tanggal Main</h2>
            </div>

            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
              {state.courts.map((court) => {
                const isSelected = court.id === courtId;
                const isVinyl = court.jenis === 'vinyl';
                return (
                  <button
                    key={court.id}
                    type="button"
                    onClick={() => onChangeCourt(court.id)}
                    className={`p-4 rounded-2xl border-2 text-left transition-all ${
                      isSelected
                        ? 'border-[#146B3A] bg-[#EAF6EF]/70 shadow-sm'
                        : 'border-slate-200 bg-white hover:border-slate-300'
                    }`}
                  >
                    <div className="flex items-center justify-between mb-1">
                      <span
                        className={`text-xs font-extrabold uppercase tracking-wider ${
                          isSelected ? 'text-[#146B3A]' : 'text-slate-400'
                        }`}
                      >
                        {isVinyl
                          ? `Vinyl Pro · Diskon ${court.diskonPersen ?? 10}%`
                          : `Sintetis · +${formatRupiah(court.biayaPerawatan ?? 15000)}`}
                      </span>
                      {isSelected && <CheckCircle2 className="w-4 h-4 text-[#146B3A]" />}
                    </div>
                    <p className="font-bold text-sm sm:text-base text-[#0B0F0D]">{court.nama}</p>
                    <p className="text-xs font-semibold text-slate-600 mt-1 tabular-nums">
                      {formatRupiah(court.hargaPerJam)} / jam
                    </p>
                  </button>
                );
              })}
            </div>

            <div>
              <div className="flex items-center justify-between mb-2.5 gap-3">
                <label
                  htmlFor="booking-date-input"
                  className="text-xs font-bold uppercase tracking-wider text-slate-500"
                >
                  Pilih Tanggal Pertandingan
                </label>
                <input
                  type="date"
                  id="booking-date-input"
                  value={date}
                  min="2026-11-27"
                  onChange={(e) => onChangeDate(e.target.value)}
                  className="text-xs font-semibold px-3 py-1.5 rounded-lg border border-slate-200 bg-slate-50 text-[#0B0F0D] focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
                />
              </div>

              <div className="grid grid-cols-2 sm:grid-cols-5 gap-2.5">
                {UPCOMING_DATES.map((d) => {
                  const isSelected = d.date === date;
                  return (
                    <button
                      key={d.date}
                      type="button"
                      onClick={() => onChangeDate(d.date)}
                      className={`py-2.5 px-3 rounded-xl border text-center transition-all ${
                        isSelected
                          ? 'bg-[#146B3A] border-[#146B3A] text-white shadow-sm'
                          : 'bg-slate-50 border-slate-200 text-slate-700 hover:border-[#146B3A]'
                      }`}
                    >
                      <span
                        className={`block text-[11px] ${
                          isSelected ? 'text-[#F2D624] font-bold' : 'text-slate-500'
                        }`}
                      >
                        {d.dayName}
                      </span>
                      <span className="block text-xs sm:text-sm font-extrabold mt-0.5">
                        {d.label}
                      </span>
                    </button>
                  );
                })}
              </div>
            </div>
          </div>

          {/* Step 2: Time Slots */}
          <div className="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-sm">
            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5">
              <div className="flex items-center gap-2.5">
                <span className="w-7 h-7 rounded-lg bg-[#146B3A] text-white text-xs font-bold flex items-center justify-center">
                  2
                </span>
                <div>
                  <h2 className="text-lg font-bold text-[#0B0F0D]">
                    Pilih Slot Waktu (08:00 - 22:00 WIB)
                  </h2>
                  <p className="text-xs text-slate-500">Klik satu atau lebih jam yang tersedia.</p>
                </div>
              </div>

              <div className="flex flex-wrap items-center gap-3 text-[11px] font-semibold">
                <span className="flex items-center gap-1.5 text-slate-600">
                  <span className="w-3 h-3 rounded bg-white border-2 border-[#146B3A] inline-block" />
                  Tersedia
                </span>
                <span className="flex items-center gap-1.5 text-[#146B3A]">
                  <span className="w-3 h-3 rounded bg-[#146B3A] inline-block" />
                  Dipilih
                </span>
                <span className="flex items-center gap-1.5 text-slate-400">
                  <span className="w-3 h-3 rounded bg-slate-200 inline-block" />
                  Dipesan
                </span>
              </div>
            </div>

            <div className="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
              {TIME_SLOTS.map((slot) => {
                const isBooked = bookedList.includes(slot);
                const isSelected = selectedSlots.includes(slot);
                const isShaking = shakingSlot === slot;

                if (isBooked) {
                  return (
                    <button
                      key={slot}
                      type="button"
                      onClick={() => handleSlotClick(slot)}
                      aria-label={`Slot ${slot} Dipesan`}
                      className={`p-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 text-left transition-all ${
                        isShaking ? 'animate-shake border-red-400' : ''
                      }`}
                    >
                      <div className="flex items-center justify-between">
                        <span className="text-xs font-bold line-through tabular-nums">{slot}</span>
                        <Lock className="w-3.5 h-3.5 text-slate-400" />
                      </div>
                      <span className="block text-[10px] font-bold uppercase tracking-wider mt-1 text-red-600">
                        Dipesan
                      </span>
                    </button>
                  );
                }

                if (isSelected) {
                  return (
                    <button
                      key={slot}
                      type="button"
                      onClick={() => handleSlotClick(slot)}
                      aria-label={`Slot ${slot} Dipilih`}
                      className="p-3 rounded-xl bg-[#146B3A] border-2 border-[#146B3A] text-white text-left shadow-md transition-all transform scale-[1.02]"
                    >
                      <div className="flex items-center justify-between">
                        <span className="text-xs font-extrabold tabular-nums">{slot}</span>
                        <span className="w-4 h-4 rounded-full bg-[#F2D624] text-[#0B0F0D] flex items-center justify-center">
                          <Check className="w-3 h-3 stroke-[3]" />
                        </span>
                      </div>
                      <span className="block text-[10px] font-bold uppercase tracking-wider mt-1 text-[#F2D624]">
                        Dipilih
                      </span>
                    </button>
                  );
                }

                return (
                  <button
                    key={slot}
                    type="button"
                    onClick={() => handleSlotClick(slot)}
                    aria-label={`Slot ${slot} Tersedia`}
                    className="p-3 rounded-xl bg-white border-2 border-[#146B3A]/40 hover:border-[#146B3A] hover:bg-[#EAF6EF]/30 text-[#0B0F0D] text-left transition-all"
                  >
                    <div className="flex items-center justify-between">
                      <span className="text-xs font-bold tabular-nums">{slot}</span>
                    </div>
                    <span className="block text-[10px] font-semibold uppercase tracking-wider mt-1 text-[#146B3A]">
                      Tersedia
                    </span>
                  </button>
                );
              })}
            </div>
          </div>

          {/* Step 3: Equipment Add-ons */}
          <div className="bg-white rounded-2xl border border-slate-200/90 p-5 sm:p-6 shadow-sm">
            <div className="flex items-center gap-2.5 mb-5">
              <span className="w-7 h-7 rounded-lg bg-[#146B3A] text-white text-xs font-bold flex items-center justify-center">
                3
              </span>
              <div>
                <h2 className="text-lg font-bold text-[#0B0F0D]">
                  Tambah Sewa Perlengkapan{' '}
                  <span className="text-xs font-normal text-slate-500">(Opsional)</span>
                </h2>
                <p className="text-xs text-slate-500">
                  Biaya dihitung per sesi reservasi sesuai jumlah item.
                </p>
              </div>
            </div>

            <div className="space-y-3">
              {state.equipment.map((item) => {
                const qty = gearQty[item.id] ?? 0;
                return (
                  <div
                    key={item.id}
                    className={`flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-2xl border transition-colors ${
                      qty > 0
                        ? 'border-[#146B3A] bg-[#EAF6EF]/40'
                        : 'border-slate-200 bg-slate-50/60'
                    }`}
                  >
                    <div className="flex items-center gap-3.5">
                      <EquipmentThumb id={item.id} />
                      <div>
                        <div className="flex items-center gap-2 flex-wrap">
                          <h4 className="font-bold text-sm text-[#0B0F0D]">{item.nama}</h4>
                          <span className="text-[11px] font-bold text-slate-500 tabular-nums">
                            · Stok: {item.stok}
                          </span>
                        </div>
                        <p className="text-xs font-bold text-[#146B3A] mt-0.5 tabular-nums">
                          {formatRupiah(item.hargaSewa)}{' '}
                          <span className="font-normal text-slate-500">/ {item.satuan}</span>
                        </p>
                      </div>
                    </div>

                    <div className="flex items-center gap-3 self-end sm:self-center">
                      <button
                        type="button"
                        onClick={() => handleGearDelta(item.id, -1)}
                        aria-label={`Kurangi ${item.nama}`}
                        className="w-10 h-10 rounded-xl border border-slate-300 bg-white hover:bg-slate-100 text-[#0B0F0D] font-bold flex items-center justify-center transition-colors"
                      >
                        <Minus className="w-4 h-4" />
                      </button>
                      <span
                        data-testid={`gear-qty-${item.id}`}
                        className="w-8 text-center font-extrabold text-sm text-[#0B0F0D] tabular-nums"
                      >
                        {qty}
                      </span>
                      <button
                        type="button"
                        onClick={() => handleGearDelta(item.id, 1)}
                        aria-label={`Tambah ${item.nama}`}
                        className="w-10 h-10 rounded-xl bg-[#146B3A] hover:bg-[#0D4A28] text-white font-bold flex items-center justify-center transition-colors"
                      >
                        <Plus className="w-4 h-4" />
                      </button>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>
        </div>

        {/* Right Sticky Summary */}
        <div className="lg:col-span-5 xl:col-span-4 lg:sticky lg:top-24">
          <div className="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div className="bg-[#146B3A] px-6 py-4 text-white flex items-center justify-between">
              <div className="flex items-center gap-2">
                <Receipt className="w-5 h-5 text-[#F2D624]" />
                <h3 className="font-bold text-base">Ringkasan Reservasi</h3>
              </div>
              <span className="text-[11px] font-bold text-[#F2D624]">Otomatis</span>
            </div>

            <div className="p-6 space-y-5">
              <div className="bg-slate-50 rounded-xl p-4 border border-slate-200/70 space-y-2.5 text-sm">
                <div className="flex justify-between items-start gap-2">
                  <span className="text-slate-500 text-xs">Lapangan</span>
                  <span className="font-bold text-[#0B0F0D] text-right">{activeCourt.nama}</span>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-slate-500 text-xs">Tanggal Main</span>
                  <span className="font-semibold text-[#0B0F0D]">{formatDateIndo(date)}</span>
                </div>
                <div className="flex justify-between items-start gap-2">
                  <span className="text-slate-500 text-xs">Slot Jam</span>
                  <span className="font-semibold text-[#146B3A] text-right tabular-nums">
                    {summary.durasi > 0
                      ? `${selectedSlots.join(', ')} (${summary.durasi} Jam)`
                      : 'Belum dipilih'}
                  </span>
                </div>
              </div>

              <div className="space-y-2.5 text-sm border-t border-slate-100 pt-4">
                <div className="flex justify-between text-slate-600">
                  <span>
                    Sewa Lapangan ({summary.durasi} jam x {formatRupiah(activeCourt.hargaPerJam)})
                  </span>
                  <span className="font-semibold text-[#0B0F0D] tabular-nums">
                    {formatRupiah(summary.baseCourtTotal)}
                  </span>
                </div>

                {summary.durasi > 0 && activeCourt.jenis === 'vinyl' && (
                  <div className="flex justify-between text-emerald-700 font-medium">
                    <span>Diskon Lapangan Vinyl (-{activeCourt.diskonPersen ?? 10}%)</span>
                    <span className="tabular-nums">-{formatRupiah(summary.diskonNominal)}</span>
                  </div>
                )}

                {summary.durasi > 0 && activeCourt.jenis === 'sintetis' && (
                  <div className="flex justify-between text-amber-700 font-medium">
                    <span>Biaya Perawatan Sintetis</span>
                    <span className="tabular-nums">+{formatRupiah(summary.biayaPerawatan)}</span>
                  </div>
                )}

                <div className="flex justify-between text-slate-600">
                  <span>
                    Perlengkapan{' '}
                    {summary.rentedLines.length > 0
                      ? `(${summary.rentedLines.map((g) => `${g.qty}x ${g.nama}`).join(', ')})`
                      : ''}
                  </span>
                  <span className="font-semibold text-[#0B0F0D] tabular-nums">
                    {formatRupiah(summary.gearTotal)}
                  </span>
                </div>
              </div>

              <div className="border-t-2 border-dashed border-slate-200 pt-4 flex items-center justify-between">
                <div>
                  <p className="text-xs font-bold uppercase tracking-wider text-slate-500">
                    Total Biaya
                  </p>
                  <p className="text-[11px] text-slate-500">Termasuk pajak &amp; biaya layanan</p>
                </div>
                <p
                  data-testid="summary-grand-total"
                  className="text-2xl font-extrabold text-[#146B3A] tabular-nums"
                >
                  {formatRupiah(summary.grandTotal)}
                </p>
              </div>

              <div className="pt-2">
                <p className="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2.5">
                  Metode Pembayaran
                </p>
                <div className="grid grid-cols-3 gap-2">
                  {(
                    [
                      { value: 'QRIS Instan', label: 'QRIS', icon: QrCode },
                      { value: 'Transfer Bank', label: 'Transfer', icon: Landmark },
                      { value: 'Tunai di Lokasi', label: 'Tunai', icon: Banknote },
                    ] as const
                  ).map(({ value, label, icon: Icon }) => {
                    const checked = paymentMethod === value;
                    return (
                      <label key={value} className="cursor-pointer">
                        <input
                          type="radio"
                          name="payment-method"
                          value={value}
                          checked={checked}
                          onChange={() => setPaymentMethod(value)}
                          className="sr-only"
                        />
                        <div
                          className={`p-2.5 rounded-xl border text-center transition-all ${
                            checked
                              ? 'border-[#146B3A] bg-[#EAF6EF]'
                              : 'border-slate-200 bg-white hover:border-slate-300'
                          }`}
                        >
                          <Icon className="w-4 h-4 mx-auto mb-1 text-[#146B3A]" />
                          <span className="block text-[11px] font-bold text-[#0B0F0D]">
                            {label}
                          </span>
                        </div>
                      </label>
                    );
                  })}
                </div>
              </div>

              <button
                type="button"
                onClick={() => onSubmitBooking(paymentMethod)}
                className="w-full py-4 px-6 rounded-xl bg-[#F2D624] hover:bg-[#E0C312] text-[#0B0F0D] font-extrabold text-sm transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2 shadow-md"
              >
                <CheckCircle2 className="w-5 h-5 stroke-[2.5]" />
                <span>Konfirmasi &amp; Bayar Sekarang</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
