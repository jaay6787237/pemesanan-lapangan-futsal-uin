export class JadwalBentrokException extends Error {
  constructor(message = 'Slot waktu yang dipilih sudah dipesan.') {
    super(message);
    this.name = 'JadwalBentrokException';
  }
}

export class StokHabisException extends Error {
  constructor(message = 'Stok perlengkapan tidak mencukupi.') {
    super(message);
    this.name = 'StokHabisException';
  }
}

export class ValidasiInputException extends Error {
  constructor(message = 'Silakan pilih minimal 1 slot jam bermain sebelum melakukan pembayaran.') {
    super(message);
    this.name = 'ValidasiInputException';
  }
}

export type CourtType = 'vinyl' | 'sintetis';
export type PaymentStatus = 'lunas' | 'pending' | 'gagal';
export type ReservationStatus = 'aktif' | 'selesai' | 'batal';
export type PaymentMethod = 'QRIS Instan' | 'Transfer Bank' | 'Tunai di Lokasi';

export interface CourtConfig {
  id: number;
  nama: string;
  lokasi: string;
  jenis: CourtType;
  hargaPerJam: number;
  diskonPersen?: number;
  ketebalanLantai?: number;
  biayaPerawatan?: number;
  jenisRumput?: string;
}

export interface EquipmentItem {
  id: number;
  nama: string;
  satuan: string;
  hargaSewa: number;
  stok: number;
  deskripsi: string;
}

export interface RentedGearLine {
  id: number;
  nama: string;
  qty: number;
  subtotal: number;
}

export interface ReservationRecord {
  kode: string;
  penyewa: string;
  courtId: number;
  courtName: string;
  courtType: CourtType;
  date: string;
  slots: string[];
  durasi: number;
  perlengkapan: RentedGearLine[];
  totalBiaya: number;
  metodeBayar: PaymentMethod;
  statusPembayaran: PaymentStatus;
  statusReservasi: ReservationStatus;
}

export interface UserProfile {
  id: number;
  nama: string;
  email: string;
  noHp: string;
}

export interface ArenaState {
  currentUser: UserProfile;
  courts: CourtConfig[];
  equipment: EquipmentItem[];
  bookedSlotsMap: Record<string, string[]>;
  reservations: ReservationRecord[];
}

export const TIME_SLOTS: readonly string[] = [
  '08:00 - 09:00',
  '09:00 - 10:00',
  '10:00 - 11:00',
  '11:00 - 12:00',
  '12:00 - 13:00',
  '13:00 - 14:00',
  '14:00 - 15:00',
  '15:00 - 16:00',
  '16:00 - 17:00',
  '17:00 - 18:00',
  '18:00 - 19:00',
  '19:00 - 20:00',
  '20:00 - 21:00',
  '21:00 - 22:00',
];

export const UPCOMING_DATES: readonly { date: string; dayName: string; label: string }[] = [
  { date: '2026-11-27', dayName: 'Jumat', label: '27 Nov' },
  { date: '2026-11-28', dayName: 'Sabtu', label: '28 Nov' },
  { date: '2026-11-29', dayName: 'Minggu', label: '29 Nov' },
  { date: '2026-11-30', dayName: 'Senin', label: '30 Nov' },
  { date: '2026-12-01', dayName: 'Selasa', label: '01 Des' },
];

export function formatRupiah(amount: number): string {
  return 'Rp ' + Math.round(amount || 0).toLocaleString('id-ID');
}

export function formatDateIndo(dateStr: string): string {
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const parts = dateStr.split('-');
  if (parts.length !== 3) return dateStr;
  const d = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
  if (Number.isNaN(d.getTime())) return dateStr;
  return `${days[d.getDay()]}, ${Number(parts[2])} ${months[d.getMonth()]} ${parts[0]}`;
}

export function getUserInitials(nama: string): string {
  const parts = nama.trim().split(/\s+/).filter(Boolean);
  return parts.slice(0, 2).map((p) => p[0].toUpperCase()).join('') || 'U';
}

export function getShortName(nama: string): string {
  const parts = nama.trim().split(/\s+/).filter(Boolean);
  return parts.slice(0, 2).join(' ') || 'Penyewa';
}

export function computeVinylDiscount(court: CourtConfig, durasi: number): number {
  if (court.jenis !== 'vinyl' || durasi <= 0) return 0;
  const diskon = court.diskonPersen ?? 10;
  return Math.round(court.hargaPerJam * durasi * (diskon / 100));
}

export function computeCourtCost(court: CourtConfig, durasi: number): number {
  if (durasi <= 0) return 0;
  const base = court.hargaPerJam * durasi;
  if (court.jenis === 'vinyl') {
    return base - computeVinylDiscount(court, durasi);
  }
  return base + (court.biayaPerawatan ?? 15000);
}

export function computeBookingSummary(
  court: CourtConfig,
  selectedSlots: string[],
  equipment: EquipmentItem[],
  gearQty: Record<number, number>
): {
  durasi: number;
  baseCourtTotal: number;
  diskonNominal: number;
  biayaPerawatan: number;
  courtFinalCost: number;
  gearTotal: number;
  grandTotal: number;
  rentedLines: RentedGearLine[];
} {
  const durasi = selectedSlots.length;
  const baseCourtTotal = court.hargaPerJam * durasi;
  const diskonNominal = court.jenis === 'vinyl' ? computeVinylDiscount(court, durasi) : 0;
  const biayaPerawatan = court.jenis === 'sintetis' && durasi > 0 ? (court.biayaPerawatan ?? 15000) : 0;
  const courtFinalCost = computeCourtCost(court, durasi);

  const rentedLines: RentedGearLine[] = [];
  let gearTotal = 0;

  for (const item of equipment) {
    const qty = gearQty[item.id] ?? 0;
    if (qty > 0) {
      const subtotal = qty * item.hargaSewa;
      gearTotal += subtotal;
      rentedLines.push({ id: item.id, nama: item.nama, qty, subtotal });
    }
  }

  return {
    durasi,
    baseCourtTotal,
    diskonNominal,
    biayaPerawatan,
    courtFinalCost,
    gearTotal,
    grandTotal: courtFinalCost + gearTotal,
    rentedLines,
  };
}

export function assertSlotAvailable(
  bookedSlotsMap: Record<string, string[]>,
  courtId: number,
  date: string,
  slot: string
): void {
  const key = `${courtId}_${date}`;
  const booked = bookedSlotsMap[key] ?? [];
  if (booked.includes(slot)) {
    throw new JadwalBentrokException(
      `Slot ${slot} sudah dipesan! Silakan pilih jam lain yang berstatus Tersedia.`
    );
  }
}

export function assertEquipmentStock(item: EquipmentItem, nextQty: number): void {
  if (nextQty > item.stok) {
    throw new StokHabisException(
      `Maksimal stok ${item.nama} yang tersedia saat ini adalah ${item.stok} ${item.satuan}.`
    );
  }
}

export function createInitialArenaState(): ArenaState {
  return {
    currentUser: {
      id: 101,
      nama: 'Sohib Maulana Jaya',
      email: 'sohib.maulana@radenintan.ac.id',
      noHp: '0812-7890-4412',
    },
    courts: [
      {
        id: 1,
        nama: 'Lapangan A - Vinyl Pro',
        lokasi: 'Sport Center Indoor Timur',
        jenis: 'vinyl',
        hargaPerJam: 120000,
        diskonPersen: 10,
        ketebalanLantai: 8,
      },
      {
        id: 2,
        nama: 'Lapangan B - Sintetis Arena',
        lokasi: 'Sport Center Indoor Barat',
        jenis: 'sintetis',
        hargaPerJam: 150000,
        biayaPerawatan: 15000,
        jenisRumput: 'Sintetis Monofilament',
      },
    ],
    equipment: [
      {
        id: 1,
        nama: 'Bola Futsal Pro FIFA Quality',
        satuan: 'sesi',
        hargaSewa: 15000,
        stok: 8,
        deskripsi: 'Bola futsal low-bounce standar pertandingan resmi dengan daya pantul stabil.',
      },
      {
        id: 2,
        nama: 'Rompi Tim (1 Set / 10 Pcs)',
        satuan: 'sesi',
        hargaSewa: 20000,
        stok: 5,
        deskripsi: 'Paket 10 rompi latihan ringan & bersih untuk membedakan dua tim saat tanding.',
      },
      {
        id: 3,
        nama: 'Sepatu Futsal Arena Grip',
        satuan: 'pasang',
        hargaSewa: 25000,
        stok: 12,
        deskripsi: 'Tersedia ukuran 39-44 dengan sol karet non-marking khusus lantai vinyl & sintetis.',
      },
    ],
    bookedSlotsMap: {
      '1_2026-11-27': ['16:00 - 17:00', '17:00 - 18:00'],
      '2_2026-11-27': ['19:00 - 20:00', '20:00 - 21:00'],
      '1_2026-11-28': ['09:00 - 10:00', '19:00 - 20:00'],
    },
    reservations: [
      {
        kode: 'RSV-2026-089',
        penyewa: 'Sohib Maulana Jaya',
        courtId: 1,
        courtName: 'Lapangan A - Vinyl Pro',
        courtType: 'vinyl',
        date: '2026-11-27',
        slots: ['16:00 - 17:00', '17:00 - 18:00'],
        durasi: 2,
        perlengkapan: [
          { id: 1, nama: 'Bola Futsal Pro FIFA Quality', qty: 1, subtotal: 15000 },
          { id: 2, nama: 'Rompi Tim (1 Set / 10 Pcs)', qty: 1, subtotal: 20000 },
        ],
        totalBiaya: 251000,
        metodeBayar: 'QRIS Instan',
        statusPembayaran: 'lunas',
        statusReservasi: 'aktif',
      },
      {
        kode: 'RSV-2026-088',
        penyewa: 'Sohib Maulana Jaya',
        courtId: 2,
        courtName: 'Lapangan B - Sintetis Arena',
        courtType: 'sintetis',
        date: '2026-11-27',
        slots: ['19:00 - 20:00', '20:00 - 21:00'],
        durasi: 2,
        perlengkapan: [
          { id: 1, nama: 'Bola Futsal Pro FIFA Quality', qty: 1, subtotal: 15000 },
        ],
        totalBiaya: 330000,
        metodeBayar: 'Transfer Bank',
        statusPembayaran: 'lunas',
        statusReservasi: 'aktif',
      },
      {
        kode: 'RSV-2026-082',
        penyewa: 'Sohib Maulana Jaya',
        courtId: 1,
        courtName: 'Lapangan A - Vinyl Pro',
        courtType: 'vinyl',
        date: '2026-11-20',
        slots: ['20:00 - 21:00'],
        durasi: 1,
        perlengkapan: [],
        totalBiaya: 108000,
        metodeBayar: 'QRIS Instan',
        statusPembayaran: 'lunas',
        statusReservasi: 'selesai',
      },
    ],
  };
}

export function executeBooking(
  state: ArenaState,
  courtId: number,
  date: string,
  selectedSlots: string[],
  gearQty: Record<number, number>,
  metodeBayar: PaymentMethod
): { nextState: ArenaState; reservation: ReservationRecord } {
  const uniqueSlots = Array.from(new Set(selectedSlots)).sort();
  if (uniqueSlots.length === 0) {
    throw new ValidasiInputException(
      'Silakan pilih minimal 1 slot jam bermain sebelum melakukan pembayaran.'
    );
  }

  const court = state.courts.find((c) => c.id === courtId);
  if (!court) {
    throw new ValidasiInputException('Lapangan yang dipilih tidak ditemukan.');
  }

  for (const slot of uniqueSlots) {
    assertSlotAvailable(state.bookedSlotsMap, courtId, date, slot);
  }

  const nextEquipment = state.equipment.map((item) => {
    const qty = gearQty[item.id] ?? 0;
    if (qty > 0) {
      assertEquipmentStock(item, qty);
      return { ...item, stok: item.stok - qty };
    }
    return item;
  });

  const summary = computeBookingSummary(court, uniqueSlots, state.equipment, gearQty);
  const nextNumber = 90 + state.reservations.length;
  const kode = `RSV-2026-${String(nextNumber).padStart(3, '0')}`;

  const slotKey = `${courtId}_${date}`;
  const nextBooked = [...(state.bookedSlotsMap[slotKey] ?? []), ...uniqueSlots];

  const reservation: ReservationRecord = {
    kode,
    penyewa: state.currentUser.nama,
    courtId: court.id,
    courtName: court.nama,
    courtType: court.jenis,
    date,
    slots: uniqueSlots,
    durasi: summary.durasi,
    perlengkapan: summary.rentedLines,
    totalBiaya: summary.grandTotal,
    metodeBayar,
    statusPembayaran: metodeBayar === 'Tunai di Lokasi' ? 'pending' : 'lunas',
    statusReservasi: 'aktif',
  };

  return {
    nextState: {
      ...state,
      equipment: nextEquipment,
      bookedSlotsMap: {
        ...state.bookedSlotsMap,
        [slotKey]: nextBooked,
      },
      reservations: [reservation, ...state.reservations],
    },
    reservation,
  };
}

export function executeCancelReservation(state: ArenaState, kode: string): ArenaState {
  const target = state.reservations.find((r) => r.kode === kode);
  if (!target || target.statusReservasi !== 'aktif') {
    return state;
  }

  const slotKey = `${target.courtId}_${target.date}`;
  const updatedSlots = (state.bookedSlotsMap[slotKey] ?? []).filter(
    (s) => !target.slots.includes(s)
  );

  const updatedEquipment = state.equipment.map((item) => {
    const rented = target.perlengkapan.find((g) => g.id === item.id || g.nama === item.nama);
    return rented ? { ...item, stok: item.stok + rented.qty } : item;
  });

  const updatedReservations = state.reservations.map((r) =>
    r.kode === kode
      ? { ...r, statusReservasi: 'batal' as const, statusPembayaran: 'gagal' as const }
      : r
  );

  return {
    ...state,
    equipment: updatedEquipment,
    bookedSlotsMap: {
      ...state.bookedSlotsMap,
      [slotKey]: updatedSlots,
    },
    reservations: updatedReservations,
  };
}

export function buildReservationsCsv(reservations: ReservationRecord[]): string {
  const headers = [
    'Kode Booking',
    'Penyewa',
    'Lapangan',
    'Jenis',
    'Tanggal Main',
    'Slot Jam',
    'Durasi (Jam)',
    'Total Biaya',
    'Metode Bayar',
    'Status Bayar',
    'Status Reservasi',
  ];
  const rows = reservations.map((r) => [
    r.kode,
    `"${r.penyewa.replace(/"/g, '""')}"`,
    `"${r.courtName.replace(/"/g, '""')}"`,
    r.courtType,
    r.date,
    `"${r.slots.join('; ')}"`,
    String(r.durasi),
    String(r.totalBiaya),
    `"${r.metodeBayar}"`,
    r.statusPembayaran,
    r.statusReservasi,
  ]);
  return [headers.join(','), ...rows.map((row) => row.join(','))].join('\n');
}

export function calculateAdminKpis(state: ArenaState): {
  paidRevenue: number;
  activeCount: number;
  totalCount: number;
  totalStock: number;
  vinylOccupancyPct: number;
  sintetisOccupancyPct: number;
} {
  const paidRevenue = state.reservations
    .filter((r) => r.statusPembayaran === 'lunas' && r.statusReservasi !== 'batal')
    .reduce((acc, r) => acc + r.totalBiaya, 0);

  const activeCount = state.reservations.filter((r) => r.statusReservasi === 'aktif').length;
  const totalStock = state.equipment.reduce((acc, e) => acc + e.stok, 0);

  const todayBookedVinyl = (state.bookedSlotsMap['1_2026-11-27'] ?? []).length;
  const todayBookedSintetis = (state.bookedSlotsMap['2_2026-11-27'] ?? []).length;

  return {
    paidRevenue,
    activeCount,
    totalCount: state.reservations.length,
    totalStock,
    vinylOccupancyPct: Math.max(78, Math.round((todayBookedVinyl / TIME_SLOTS.length) * 100)),
    sintetisOccupancyPct: Math.max(85, Math.round((todayBookedSintetis / TIME_SLOTS.length) * 100)),
  };
}
