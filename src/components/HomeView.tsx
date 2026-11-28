import { useState } from 'react';
import {
  ArrowRight,
  Calendar,
  CalendarPlus,
  ChevronRight,
  Dribbble,
  Footprints,
  Layers,
  Plus,
  Search,
  ShieldCheck,
  Shirt,
  Trophy,
} from 'lucide-react';
import {
  ArenaState,
  CourtType,
  TIME_SLOTS,
  formatRupiah,
} from '../domain/futsalEngine';
import { CrestLogo } from './CrestLogo';

interface HomeViewProps {
  state: ArenaState;
  onNavigateBooking: (courtId?: number, date?: string) => void;
  onQuickAddEquipment: (equipmentId: number) => void;
}

function CourtPitchBanner({ type, nama }: { type: CourtType; nama: string }) {
  if (type === 'vinyl') {
    return (
      <svg
        viewBox="0 0 600 260"
        className="w-full h-full object-cover"
        xmlns="http://www.w3.org/2000/svg"
        role="img"
        aria-label={`Ilustrasi 2D ${nama}`}
      >
        <defs>
          <linearGradient id="vinylGrad" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" stopColor="#0E4F2B" />
            <stop offset="50%" stopColor="#146B3A" />
            <stop offset="100%" stopColor="#0A361D" />
          </linearGradient>
          <pattern id="vinylGrid" width="24" height="24" patternUnits="userSpaceOnUse">
            <path d="M 24 0 L 0 0 0 24" fill="none" stroke="#FFFFFF" strokeWidth="0.6" strokeOpacity="0.06" />
          </pattern>
        </defs>
        <rect width="600" height="260" fill="url(#vinylGrad)" />
        <rect width="600" height="260" fill="url(#vinylGrid)" />
        <rect x="44" y="24" width="512" height="212" rx="4" fill="none" stroke="#F2D624" strokeWidth="2.8" strokeOpacity="0.9" />
        <line x1="300" y1="24" x2="300" y2="236" stroke="#FFFFFF" strokeWidth="2.2" strokeOpacity="0.85" />
        <circle cx="300" cy="130" r="40" fill="none" stroke="#FFFFFF" strokeWidth="2.2" strokeOpacity="0.85" />
        <circle cx="300" cy="130" r="4" fill="#F2D624" />
        <path d="M 44 74 A 56 56 0 0 1 44 186" fill="none" stroke="#FFFFFF" strokeWidth="2.2" strokeOpacity="0.85" />
        <path d="M 556 74 A 56 56 0 0 0 556 186" fill="none" stroke="#FFFFFF" strokeWidth="2.2" strokeOpacity="0.85" />
        <rect x="34" y="106" width="10" height="48" fill="none" stroke="#F2D624" strokeWidth="2" />
        <rect x="556" y="106" width="10" height="48" fill="none" stroke="#F2D624" strokeWidth="2" />
        <circle cx="112" cy="130" r="3" fill="#FFFFFF" fillOpacity="0.85" />
        <circle cx="488" cy="130" r="3" fill="#FFFFFF" fillOpacity="0.85" />
        <path d="M 44 36 A 12 12 0 0 0 56 24" fill="none" stroke="#F2D624" strokeWidth="2" />
        <path d="M 544 24 A 12 12 0 0 0 556 36" fill="none" stroke="#F2D624" strokeWidth="2" />
        <path d="M 44 224 A 12 12 0 0 1 56 236" fill="none" stroke="#F2D624" strokeWidth="2" />
        <path d="M 544 236 A 12 12 0 0 1 556 224" fill="none" stroke="#F2D624" strokeWidth="2" />
      </svg>
    );
  }

  return (
    <svg
      viewBox="0 0 600 260"
      className="w-full h-full object-cover"
      xmlns="http://www.w3.org/2000/svg"
      role="img"
      aria-label={`Ilustrasi 2D ${nama}`}
    >
      <defs>
        <linearGradient id="turfGrad" x1="0%" y1="0%" x2="100%" y2="100%">
          <stop offset="0%" stopColor="#0B0F0D" />
          <stop offset="55%" stopColor="#14532D" />
          <stop offset="100%" stopColor="#146B3A" />
        </linearGradient>
        <pattern id="turfStripes" width="48" height="260" patternUnits="userSpaceOnUse">
          <rect width="24" height="260" fill="#FFFFFF" fillOpacity="0.04" />
        </pattern>
      </defs>
      <rect width="600" height="260" fill="url(#turfGrad)" />
      <rect width="600" height="260" fill="url(#turfStripes)" />
      <rect x="44" y="24" width="512" height="212" rx="4" fill="none" stroke="#FFFFFF" strokeWidth="2.8" strokeOpacity="0.9" />
      <line x1="300" y1="24" x2="300" y2="236" stroke="#F2D624" strokeWidth="2.2" strokeOpacity="0.85" />
      <circle cx="300" cy="130" r="40" fill="none" stroke="#F2D624" strokeWidth="2.2" strokeOpacity="0.85" />
      <circle cx="300" cy="130" r="4" fill="#FFFFFF" />
      <path d="M 44 74 A 56 56 0 0 1 44 186" fill="none" stroke="#F2D624" strokeWidth="2.2" strokeOpacity="0.85" />
      <path d="M 556 74 A 56 56 0 0 0 556 186" fill="none" stroke="#F2D624" strokeWidth="2.2" strokeOpacity="0.85" />
      <rect x="34" y="106" width="10" height="48" fill="none" stroke="#FFFFFF" strokeWidth="2" />
      <rect x="556" y="106" width="10" height="48" fill="none" stroke="#FFFFFF" strokeWidth="2" />
      <circle cx="112" cy="130" r="3" fill="#F2D624" />
      <circle cx="488" cy="130" r="3" fill="#F2D624" />
      <path d="M 44 36 A 12 12 0 0 0 56 24" fill="none" stroke="#FFFFFF" strokeWidth="2" />
      <path d="M 544 24 A 12 12 0 0 0 556 36" fill="none" stroke="#FFFFFF" strokeWidth="2" />
      <path d="M 44 224 A 12 12 0 0 1 56 236" fill="none" stroke="#FFFFFF" strokeWidth="2" />
      <path d="M 544 236 A 12 12 0 0 1 556 224" fill="none" stroke="#FFFFFF" strokeWidth="2" />
    </svg>
  );
}

function EquipmentIcon({ id }: { id: number }) {
  if (id === 1) {
    return (
      <div className="w-12 h-12 rounded-2xl bg-[#146B3A] text-[#F2D624] flex items-center justify-center shrink-0 shadow-sm">
        <Dribbble className="w-6 h-6" />
      </div>
    );
  }
  if (id === 2) {
    return (
      <div className="w-12 h-12 rounded-2xl bg-[#0B0F0D] text-[#F2D624] flex items-center justify-center shrink-0 shadow-sm">
        <Shirt className="w-6 h-6" />
      </div>
    );
  }
  return (
    <div className="w-12 h-12 rounded-2xl bg-amber-100 text-[#0B0F0D] flex items-center justify-center shrink-0 shadow-sm">
      <Footprints className="w-6 h-6" />
    </div>
  );
}

export function HomeView({
  state,
  onNavigateBooking,
  onQuickAddEquipment,
}: HomeViewProps) {
  const [quickDate, setQuickDate] = useState('2026-11-27');
  const [quickCourtFilter, setQuickCourtFilter] = useState<'all' | 'vinyl' | 'sintetis'>('all');

  const today = '2026-11-27';
  const bookedVinyl = (state.bookedSlotsMap[`1_${today}`] ?? []).length;
  const bookedSintetis = (state.bookedSlotsMap[`2_${today}`] ?? []).length;
  const availVinyl = TIME_SLOTS.length - bookedVinyl;
  const availSintetis = TIME_SLOTS.length - bookedSintetis;

  const handleQuickSubmit = () => {
    const targetCourt = quickCourtFilter === 'sintetis' ? 2 : 1;
    onNavigateBooking(targetCourt, quickDate);
  };

  return (
    <section>
      {/* Hero Section */}
      <div className="relative bg-[#0B0F0D] overflow-hidden">
        <div className="absolute inset-0 pointer-events-none">
          <div className="absolute -top-32 -left-24 w-[540px] h-[540px] rounded-full bg-[#146B3A]/35 blur-[120px]" />
          <div className="absolute top-10 right-0 w-[440px] h-[440px] rounded-full bg-emerald-500/15 blur-[110px]" />
          <div className="absolute inset-0 bg-gradient-to-b from-[#082E19]/75 via-[#0B0F0D]/90 to-[#0B0F0D]" />
          <svg
            className="w-full h-full object-cover opacity-20"
            viewBox="0 0 1200 620"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <rect x="72" y="48" width="1056" height="524" rx="20" stroke="#F2D624" strokeWidth="1.5" strokeOpacity="0.35" />
            <line x1="600" y1="48" x2="600" y2="572" stroke="#F2D624" strokeWidth="1.5" strokeOpacity="0.3" />
            <circle cx="600" cy="310" r="96" stroke="#F2D624" strokeWidth="1.5" strokeOpacity="0.3" />
            <circle cx="600" cy="310" r="5" fill="#F2D624" fillOpacity="0.5" />
            <path d="M72 185 H220 V435 H72" stroke="#F2D624" strokeWidth="1.5" strokeOpacity="0.25" />
            <path d="M1128 185 H980 V435 H1128" stroke="#F2D624" strokeWidth="1.5" strokeOpacity="0.25" />
          </svg>
        </div>

        <div className="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-24 sm:pt-16 sm:pb-28">
          <div className="grid lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            {/* Left Copy */}
            <div className="lg:col-span-7 space-y-6">
              <p className="text-xs font-semibold tracking-wide text-[#F2D624]">
                Sistem Reservasi Resmi Kampus · UIN Raden Intan Lampung
              </p>

              <h1 className="font-display text-3xl sm:text-4xl lg:text-[44px] xl:text-[48px] font-extrabold text-white leading-[1.15] tracking-[-0.025em] [text-wrap:balance]">
                Booking Lapangan Futsal
                <span className="block text-[#F2D624] mt-1">UIN Raden Intan</span>
                <span className="block text-white/95 font-bold text-2xl sm:text-3xl lg:text-[34px] mt-1.5">
                  Lebih Cepat, Praktis &amp; Terjadwal
                </span>
              </h1>

              <p className="text-slate-300/90 text-sm sm:text-base max-w-xl leading-relaxed">
                Cek ketersediaan jadwal lapangan Vinyl Pro &amp; Sintetis Arena secara akurat,
                tambahkan sewa perlengkapan pertandingan dalam satu transaksi, dan dapatkan E-Ticket QR resmi tanpa antre.
              </p>

              <div className="flex flex-wrap items-center gap-3.5 pt-1">
                <button
                  type="button"
                  onClick={() => onNavigateBooking()}
                  className="px-6 py-3.5 rounded-xl bg-[#F2D624] hover:bg-[#E0C312] text-[#0B0F0D] font-extrabold text-sm transition-all transform hover:-translate-y-0.5 inline-flex items-center gap-2 whitespace-nowrap shadow-lg"
                >
                  <span>Booking Lapangan Sekarang</span>
                  <ArrowRight className="w-4 h-4 stroke-[2.5]" />
                </button>
                <a
                  href="#katalog-lapangan"
                  className="px-5 py-3.5 rounded-xl bg-white/[0.08] hover:bg-white/[0.14] border border-white/15 text-white font-semibold text-sm transition-all inline-flex items-center gap-2 whitespace-nowrap"
                >
                  <Layers className="w-4 h-4 text-[#F2D624]" />
                  <span>Lihat Spesifikasi Lapangan</span>
                </a>
              </div>

              <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5 pt-3 max-w-xl">
                <div className="flex items-center gap-3 bg-white/[0.05] border border-white/10 px-4 py-3 rounded-2xl">
                  <div className="w-9 h-9 rounded-xl bg-[#146B3A]/90 border border-emerald-400/20 flex items-center justify-center text-[#F2D624] shrink-0">
                    <ShieldCheck className="w-4 h-4" />
                  </div>
                  <div>
                    <p className="text-[11px] text-slate-400 font-medium">Sistem Anti-Bentrok</p>
                    <p className="text-xs sm:text-sm font-bold text-white">Validasi Slot Otomatis</p>
                  </div>
                </div>
                <div className="flex items-center gap-3 bg-white/[0.05] border border-white/10 px-4 py-3 rounded-2xl">
                  <div className="w-9 h-9 rounded-xl bg-[#F2D624] flex items-center justify-center text-[#0B0F0D] shrink-0">
                    <Trophy className="w-4 h-4" />
                  </div>
                  <div>
                    <p className="text-[11px] text-slate-400 font-medium">Standar Kompetisi</p>
                    <p className="text-xs sm:text-sm font-bold text-white">Vinyl Pro &amp; Sintetis</p>
                  </div>
                </div>
              </div>
            </div>

            {/* Right Status Arena Card */}
            <div className="lg:col-span-5 flex justify-center lg:justify-end">
              <div className="w-full max-w-md bg-gradient-to-b from-white/[0.11] to-white/[0.05] backdrop-blur-xl border border-white/15 rounded-3xl p-6 sm:p-7 text-white shadow-2xl relative overflow-hidden">
                <div className="absolute top-0 inset-x-0 h-1 bg-gradient-to-r from-[#146B3A] via-[#F2D624] to-[#146B3A]" />

                <div className="flex items-center justify-between gap-2 mb-5">
                  <span className="text-[11px] font-extrabold uppercase tracking-widest text-[#F2D624]">
                    Status Arena Hari Ini
                  </span>
                  <span className="text-[11px] font-bold text-emerald-300">
                    Buka · 08:00 - 23:00 WIB
                  </span>
                </div>

                <div className="flex items-center gap-4 pb-5 border-b border-white/10">
                  <div className="w-16 h-16 sm:w-20 sm:h-20 shrink-0">
                    <CrestLogo />
                  </div>
                  <div>
                    <h3 className="font-extrabold text-lg sm:text-xl tracking-tight text-white">
                      Sport Center Futsal
                    </h3>
                    <p className="text-xs text-slate-300 leading-relaxed mt-1">
                      Kampus UIN Raden Intan, Sukarame, Bandar Lampung
                    </p>
                  </div>
                </div>

                <div className="space-y-4 pt-5 text-xs">
                  <div>
                    <div className="flex justify-between items-center mb-1.5">
                      <span className="font-semibold text-slate-200">Lapangan A (Vinyl Pro)</span>
                      <span className="font-bold text-[#F2D624] tabular-nums">
                        {availVinyl} Slot Tersedia
                      </span>
                    </div>
                    <div className="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                      <div
                        className="h-full bg-[#F2D624] rounded-full transition-all duration-500"
                        style={{ width: `${Math.round((availVinyl / TIME_SLOTS.length) * 100)}%` }}
                      />
                    </div>
                  </div>

                  <div>
                    <div className="flex justify-between items-center mb-1.5">
                      <span className="font-semibold text-slate-200">Lapangan B (Sintetis Arena)</span>
                      <span className="font-bold text-[#F2D624] tabular-nums">
                        {availSintetis} Slot Tersedia
                      </span>
                    </div>
                    <div className="w-full h-1.5 bg-white/10 rounded-full overflow-hidden">
                      <div
                        className="h-full bg-emerald-400 rounded-full transition-all duration-500"
                        style={{ width: `${Math.round((availSintetis / TIME_SLOTS.length) * 100)}%` }}
                      />
                    </div>
                  </div>
                </div>

                <button
                  type="button"
                  onClick={() => onNavigateBooking()}
                  className="mt-6 w-full py-2.5 px-4 rounded-xl bg-white/10 hover:bg-white/15 border border-white/15 text-xs font-bold text-white flex items-center justify-center gap-1.5 transition-colors"
                >
                  <span>Lihat Matriks Jadwal Lengkap</span>
                  <ChevronRight className="w-4 h-4 text-[#F2D624]" />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      {/* Floating Quick Availability Bar */}
      <div className="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 -mt-12 relative z-20">
        <div className="bg-white rounded-2xl sm:rounded-3xl shadow-xl border border-slate-200/90 p-5 sm:p-6">
          <div className="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div className="md:col-span-4">
              <label
                htmlFor="quick-date"
                className="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2 flex items-center gap-1.5"
              >
                <Calendar className="w-3.5 h-3.5 text-[#146B3A]" />
                <span>Tanggal Main</span>
              </label>
              <input
                type="date"
                id="quick-date"
                value={quickDate}
                min="2026-11-27"
                onChange={(e) => setQuickDate(e.target.value)}
                className="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-[#0B0F0D] focus:outline-none focus:ring-2 focus:ring-[#146B3A] focus:bg-white transition-all"
              />
            </div>

            <div className="md:col-span-5">
              <label
                htmlFor="quick-court-type"
                className="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-2 flex items-center gap-1.5"
              >
                <Layers className="w-3.5 h-3.5 text-[#146B3A]" />
                <span>Jenis Lapangan</span>
              </label>
              <select
                id="quick-court-type"
                value={quickCourtFilter}
                onChange={(e) => setQuickCourtFilter(e.target.value as 'all' | 'vinyl' | 'sintetis')}
                className="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-[#0B0F0D] focus:outline-none focus:ring-2 focus:ring-[#146B3A] focus:bg-white transition-all"
              >
                <option value="all">Semua Jenis (Vinyl &amp; Sintetis)</option>
                <option value="vinyl">Lapangan A - Vinyl Pro (Diskon 10%)</option>
                <option value="sintetis">Lapangan B - Sintetis Arena (Monofilament)</option>
              </select>
            </div>

            <div className="md:col-span-3">
              <button
                type="button"
                onClick={handleQuickSubmit}
                className="w-full py-3.5 px-6 rounded-xl bg-[#F2D624] hover:bg-[#E0C312] text-[#0B0F0D] font-extrabold text-sm transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2 whitespace-nowrap shadow-md"
              >
                <Search className="w-4 h-4 stroke-[2.5]" />
                <span>Cek Ketersediaan</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      {/* Court Catalog */}
      <div id="katalog-lapangan" className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
        <div className="mb-10">
          <p className="text-xs font-bold uppercase tracking-wider text-[#146B3A] mb-2">
            Fasilitas Arena Kampus
          </p>
          <h2 className="text-2xl sm:text-3xl font-extrabold text-[#0B0F0D] tracking-tight">
            Pilihan Lapangan Futsal
          </h2>
          <p className="text-slate-600 text-sm sm:text-base mt-1">
            Dua tipe lapangan berstandar nasional dengan perhitungan tarif otomatis sesuai spesifikasi lantai.
          </p>
        </div>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {state.courts.map((court) => {
            const isVinyl = court.jenis === 'vinyl';
            return (
              <div
                key={court.id}
                className="bg-white rounded-3xl border border-slate-200/90 overflow-hidden shadow-sm hover:-translate-y-1 hover:border-[#146B3A]/40 hover:shadow-xl transition-all duration-300 flex flex-col"
              >
                <div className={`relative h-56 overflow-hidden ${isVinyl ? 'bg-[#0C4425]' : 'bg-[#0C2618]'}`}>
                  <CourtPitchBanner type={court.jenis} nama={court.nama} />
                  <div className="absolute inset-0 bg-gradient-to-t from-[#0B0F0D]/85 via-[#0B0F0D]/15 to-[#0B0F0D]/55" />
                  <div className="absolute top-4 left-5 right-5 flex items-center justify-between text-xs font-bold">
                    <span className="text-emerald-300">Tersedia Hari Ini</span>
                    <span className="text-[#F2D624]">
                      {isVinyl
                        ? `Diskon ${court.diskonPersen ?? 10}%`
                        : court.jenisRumput ?? 'Rumput Monofilament'}
                    </span>
                  </div>
                  <div className="absolute bottom-4 left-5 right-5 text-white">
                    <p className="text-xs text-[#F2D624] font-semibold uppercase tracking-wider">
                      {court.lokasi}
                    </p>
                    <h3 className="text-xl sm:text-2xl font-extrabold tracking-tight">
                      {court.nama}
                    </h3>
                  </div>
                </div>

                <div className="p-6 flex-1 flex flex-col justify-between space-y-6">
                  <div className="grid grid-cols-2 gap-4 text-sm border-b border-slate-100 pb-5">
                    {isVinyl ? (
                      <>
                        <div>
                          <p className="text-xs text-slate-500">Ketebalan Lantai</p>
                          <p className="font-bold text-[#0B0F0D] mt-0.5">
                            {court.ketebalanLantai ?? 8}mm Interlocking
                          </p>
                        </div>
                        <div>
                          <p className="text-xs text-slate-500">Sertifikasi Arena</p>
                          <p className="font-bold text-[#146B3A] mt-0.5">Standar Nasional</p>
                        </div>
                      </>
                    ) : (
                      <>
                        <div>
                          <p className="text-xs text-slate-500">Jenis Rumput</p>
                          <p className="font-bold text-[#0B0F0D] mt-0.5">
                            {court.jenisRumput ?? 'Sintetis Monofilament'}
                          </p>
                        </div>
                        <div>
                          <p className="text-xs text-slate-500">Biaya Perawatan</p>
                          <p className="font-bold text-[#146B3A] mt-0.5 tabular-nums">
                            {formatRupiah(court.biayaPerawatan ?? 15000)} / sesi
                          </p>
                        </div>
                      </>
                    )}
                  </div>

                  <div className="flex items-end justify-between gap-4">
                    <div>
                      <p className="text-xs font-semibold text-slate-500">Tarif Sewa Lapangan</p>
                      <div className="flex flex-wrap items-baseline gap-x-2 gap-y-0.5 mt-0.5">
                        <span className="text-2xl font-extrabold text-[#146B3A] tabular-nums whitespace-nowrap">
                          {formatRupiah(court.hargaPerJam)}
                        </span>
                        <span className="text-xs font-medium text-slate-500">
                          {isVinyl
                            ? `/ jam (Diskon ${court.diskonPersen ?? 10}% saat checkout)`
                            : '/ jam'}
                        </span>
                      </div>
                    </div>
                  </div>

                  <button
                    type="button"
                    onClick={() => onNavigateBooking(court.id)}
                    className="w-full py-3.5 px-5 rounded-xl bg-[#146B3A] hover:bg-[#0D4A28] text-white font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-sm"
                  >
                    <CalendarPlus className="w-4 h-4 text-[#F2D624]" />
                    <span>Pilih Jadwal {isVinyl ? 'Lapangan A' : 'Lapangan B'}</span>
                  </button>
                </div>
              </div>
            );
          })}
        </div>
      </div>

      {/* Equipment Showcase */}
      <div className="bg-white border-y border-slate-200/80 py-16 sm:py-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="text-center max-w-2xl mx-auto mb-12">
            <p className="text-xs font-bold uppercase tracking-wider text-[#146B3A] mb-2">
              Perlengkapan Tambahan
            </p>
            <h2 className="text-2xl sm:text-3xl font-extrabold text-[#0B0F0D] tracking-tight">
              Sewa Perlengkapan Tambahan
            </h2>
            <p className="text-slate-600 text-sm sm:text-base mt-2">
              Lengkapi kebutuhan tanding tim Anda langsung saat melakukan reservasi jadwal. Stok terpantau secara akurat.
            </p>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {state.equipment.map((item) => (
              <div
                key={item.id}
                className="bg-slate-50 rounded-2xl border border-slate-200/80 p-6 flex flex-col justify-between hover:-translate-y-1 hover:border-[#146B3A]/50 hover:bg-white transition-all shadow-sm"
              >
                <div>
                  <div className="flex items-start justify-between gap-3 mb-4">
                    <EquipmentIcon id={item.id} />
                    <span className="text-xs font-bold text-[#146B3A] tabular-nums">
                      Stok: {item.stok} {item.satuan}
                    </span>
                  </div>
                  <h3 className="font-bold text-lg text-[#0B0F0D]">{item.nama}</h3>
                  <p className="text-xs text-slate-500 mt-1 leading-relaxed">{item.deskripsi}</p>
                </div>

                <div className="pt-5 mt-5 border-t border-slate-200/70 flex items-center justify-between">
                  <div>
                    <p className="text-[11px] text-slate-500">Harga Sewa</p>
                    <p className="text-base font-extrabold text-[#146B3A] tabular-nums">
                      {formatRupiah(item.hargaSewa)}{' '}
                      <span className="text-xs font-normal text-slate-500">/ {item.satuan}</span>
                    </p>
                  </div>
                  <button
                    type="button"
                    onClick={() => onQuickAddEquipment(item.id)}
                    aria-label={`Sewa ${item.nama}`}
                    className="px-4 py-2 rounded-xl bg-[#0B0F0D] hover:bg-[#146B3A] text-white text-xs font-bold transition-colors flex items-center gap-1.5 whitespace-nowrap"
                  >
                    <Plus className="w-3.5 h-3.5 text-[#F2D624]" />
                    <span>Sewa</span>
                  </button>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* 3-Step Guide Banner */}
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div className="bg-[#146B3A] rounded-3xl p-8 sm:p-12 text-white relative overflow-hidden shadow-xl">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div className="lg:col-span-5 space-y-4">
              <p className="text-xs font-extrabold uppercase tracking-wider text-[#F2D624]">
                Mudah &amp; Transparan
              </p>
              <h3 className="text-2xl sm:text-3xl font-extrabold leading-tight">
                3 Langkah Reservasi Lapangan Tanpa Ribet
              </h3>
              <p className="text-emerald-100 text-sm leading-relaxed">
                Sistem kami memvalidasi jadwal secara otomatis untuk mencegah bentrok waktu dan langsung menerbitkan E-Ticket QR untuk check-in di lapangan.
              </p>
              <div className="pt-2">
                <button
                  type="button"
                  onClick={() => onNavigateBooking()}
                  className="px-6 py-3.5 rounded-xl bg-[#F2D624] hover:bg-[#E0C312] text-[#0B0F0D] font-bold text-sm transition-all inline-flex items-center gap-2 shadow-lg whitespace-nowrap"
                >
                  <span>Mulai Booking Sekarang</span>
                  <ArrowRight className="w-4 h-4" />
                </button>
              </div>
            </div>

            <div className="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div className="bg-white/10 border border-white/15 rounded-2xl p-5">
                <div className="w-10 h-10 rounded-xl bg-[#F2D624] text-[#0B0F0D] font-extrabold flex items-center justify-center mb-4">
                  1
                </div>
                <h4 className="font-bold text-base mb-1.5">Pilih Slot Jadwal</h4>
                <p className="text-xs text-emerald-100 leading-relaxed">
                  Pilih jenis lapangan, tanggal main, dan jam yang masih berstatus tersedia.
                </p>
              </div>
              <div className="bg-white/10 border border-white/15 rounded-2xl p-5">
                <div className="w-10 h-10 rounded-xl bg-[#F2D624] text-[#0B0F0D] font-extrabold flex items-center justify-center mb-4">
                  2
                </div>
                <h4 className="font-bold text-base mb-1.5">Tambah Perlengkapan</h4>
                <p className="text-xs text-emerald-100 leading-relaxed">
                  Tambahkan bola futsal, rompi tim, atau sepatu jika diperlukan sesuai stok tersedia.
                </p>
              </div>
              <div className="bg-white/10 border border-white/15 rounded-2xl p-5">
                <div className="w-10 h-10 rounded-xl bg-[#F2D624] text-[#0B0F0D] font-extrabold flex items-center justify-center mb-4">
                  3
                </div>
                <h4 className="font-bold text-base mb-1.5">Bayar &amp; E-Ticket QR</h4>
                <p className="text-xs text-emerald-100 leading-relaxed">
                  Selesaikan pembayaran via QRIS, Transfer, atau Tunai dan tunjukkan QR Code di lokasi.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
