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

export class AutentikasiException extends Error {
  constructor(message = 'Username atau kata sandi tidak sesuai.') {
    super(message);
    this.name = 'AutentikasiException';
  }
}

export type CourtType = 'vinyl' | 'sintetis';
export type PaymentStatus = 'lunas' | 'pending' | 'gagal';
export type ReservationStatus = 'aktif' | 'selesai' | 'batal';
export type PaymentMethod = 'QRIS Instan' | 'Transfer Bank' | 'Tunai di Lokasi';
export type AccountRole = 'admin' | 'penyewa';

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

export interface UserAccount {
  id: number;
  nama: string;
  username: string;
  email: string;
  noHp: string;
  passwordDigest: string;
  role: AccountRole;
  hakAkses: string | null;
  createdAt: string;
}

export interface AuthSession {
  idAkun: number;
  nama: string;
  username: string;
  email: string;
  noHp: string;
  role: AccountRole;
  hakAkses: string | null;
  rememberMe: boolean;
  loggedInAt: string;
}

export interface ArenaState {
  currentUser: UserProfile;
  accounts: UserAccount[];
  authSession: AuthSession | null;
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

export function hashPasswordDigest(rawPassword: string): string {
  const salted = `futsal-uin-raden-intan::${rawPassword}::2026`;
  let h1 = 0x811c9dc5;
  let h2 = 0x9e3779b9;
  for (let i = 0; i < salted.length; i++) {
    const c = salted.charCodeAt(i);
    h1 ^= c;
    h1 = Math.imul(h1, 0x01000193) >>> 0;
    h2 = (Math.imul(h2 ^ (c + i), 0x85ebca6b) >>> 0);
  }
  return `uin26_${h1.toString(16).padStart(8, '0')}${h2.toString(16).padStart(8, '0')}`;
}

export function evaluatePasswordStrength(password: string): {
  score: 0 | 1 | 2 | 3 | 4;
  label: string;
  colorClass: string;
  widthClass: string;
} {
  if (!password) {
    return {
      score: 0,
      label: 'Kekuatan kata sandi: Belum diisi',
      colorClass: 'text-slate-500',
      widthClass: 'w-0 bg-slate-300',
    };
  }
  let score = 0;
  if (password.length >= 8) score++;
  if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
  if (/[0-9]/.test(password)) score++;
  if (/[^A-Za-z0-9]/.test(password)) score++;

  if (score <= 1) {
    return {
      score: 1,
      label: 'Kekuatan kata sandi: Lemah (gunakan min. 8 karakter)',
      colorClass: 'text-red-600 font-semibold',
      widthClass: 'w-1/4 bg-red-500',
    };
  }
  if (score === 2) {
    return {
      score: 2,
      label: 'Kekuatan kata sandi: Cukup (tambahkan huruf besar atau angka)',
      colorClass: 'text-amber-700 font-semibold',
      widthClass: 'w-2/4 bg-amber-500',
    };
  }
  if (score === 3) {
    return {
      score: 3,
      label: 'Kekuatan kata sandi: Kuat',
      colorClass: 'text-emerald-700 font-semibold',
      widthClass: 'w-3/4 bg-emerald-500',
    };
  }
  return {
    score: 4,
    label: 'Kekuatan kata sandi: Sangat Kuat',
    colorClass: 'text-[#146B3A] font-bold',
    widthClass: 'w-full bg-[#146B3A]',
  };
}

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

export function createSeededAccounts(): UserAccount[] {
  return [
    {
      id: 1,
      nama: 'Admin Arena UIN',
      username: 'admin_uin',
      email: 'admin@futsal-uin.ac.id',
      noHp: '0812-7200-1968',
      passwordDigest: hashPasswordDigest('AdminUIN2026!'),
      role: 'admin',
      hakAkses: 'Super Admin Arena',
      createdAt: '2026-11-20 08:00',
    },
    {
      id: 101,
      nama: 'Sohib Maulana Jaya',
      username: 'sohib_futsal',
      email: 'sohib.maulana@radenintan.ac.id',
      noHp: '0812-7890-4412',
      passwordDigest: hashPasswordDigest('Pelanggan2026!'),
      role: 'penyewa',
      hakAkses: null,
      createdAt: '2026-11-21 09:30',
    },
  ];
}

export function createInitialArenaState(): ArenaState {
  return {
    currentUser: {
      id: 101,
      nama: 'Sohib Maulana Jaya',
      email: 'sohib.maulana@radenintan.ac.id',
      noHp: '0812-7890-4412',
    },
    accounts: createSeededAccounts(),
    authSession: null,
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

export function migrateArenaState(raw: Partial<ArenaState>): ArenaState {
  const base = createInitialArenaState();
  return {
    currentUser: raw.currentUser ?? base.currentUser,
    accounts: Array.isArray(raw.accounts) && raw.accounts.length > 0 ? raw.accounts : base.accounts,
    authSession: raw.authSession ?? null,
    courts: Array.isArray(raw.courts) ? raw.courts : base.courts,
    equipment: Array.isArray(raw.equipment) ? raw.equipment : base.equipment,
    bookedSlotsMap: raw.bookedSlotsMap && typeof raw.bookedSlotsMap === 'object' ? raw.bookedSlotsMap : base.bookedSlotsMap,
    reservations: Array.isArray(raw.reservations) ? raw.reservations : base.reservations,
  };
}

export function authenticatePelanggan(
  state: ArenaState,
  username: string,
  password: string,
  rememberMe = false
): { nextState: ArenaState; session: AuthSession } {
  const normalized = username.trim().toLowerCase();
  if (!normalized || !password) {
    throw new ValidasiInputException('Username dan kata sandi wajib diisi.');
  }

  const account = state.accounts.find((a) => a.username.toLowerCase() === normalized);
  if (!account || account.passwordDigest !== hashPasswordDigest(password)) {
    throw new AutentikasiException('Username atau kata sandi pelanggan salah.');
  }

  if (account.role !== 'penyewa') {
    throw new AutentikasiException(
      'Akun Administrator tidak dapat masuk melalui portal Pelanggan. Silakan gunakan Portal Login Admin.'
    );
  }

  const session: AuthSession = {
    idAkun: account.id,
    nama: account.nama,
    username: account.username,
    email: account.email,
    noHp: account.noHp,
    role: 'penyewa',
    hakAkses: null,
    rememberMe,
    loggedInAt: '2026-11-27 18:00',
  };

  return {
    nextState: {
      ...state,
      authSession: session,
      currentUser: {
        id: account.id,
        nama: account.nama,
        email: account.email,
        noHp: account.noHp,
      },
    },
    session,
  };
}

export function registerPelanggan(
  state: ArenaState,
  input: {
    nama: string;
    username: string;
    email: string;
    noHp: string;
    password: string;
    confirmPassword: string;
  }
): { nextState: ArenaState; session: AuthSession } {
  const nama = input.nama.trim();
  const username = input.username.trim().toLowerCase();
  const email = input.email.trim().toLowerCase();
  const noHp = input.noHp.trim();

  if (nama.length < 3) {
    throw new ValidasiInputException('Nama lengkap minimal terdiri dari 3 karakter.');
  }
  if (!/^[a-z0-9_]{4,30}$/.test(username)) {
    throw new ValidasiInputException('Username harus 4-30 karakter (huruf, angka, atau garis bawah _).');
  }
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
    throw new ValidasiInputException('Format alamat email tidak valid.');
  }
  if (noHp.length < 8) {
    throw new ValidasiInputException('Nomor WhatsApp aktif wajib diisi dengan benar.');
  }
  if (input.password.length < 8) {
    throw new ValidasiInputException('Kata sandi minimal terdiri dari 8 karakter.');
  }
  if (input.password !== input.confirmPassword) {
    throw new ValidasiInputException('Konfirmasi kata sandi tidak cocok.');
  }

  if (state.accounts.some((a) => a.username.toLowerCase() === username)) {
    throw new ValidasiInputException(`Username "${username}" sudah digunakan. Silakan pilih username lain.`);
  }
  if (state.accounts.some((a) => a.email.toLowerCase() === email)) {
    throw new ValidasiInputException(`Email "${email}" sudah terdaftar pada sistem.`);
  }

  const nextId = state.accounts.reduce((max, a) => Math.max(max, a.id), 100) + 1;
  const newAccount: UserAccount = {
    id: nextId,
    nama,
    username,
    email,
    noHp,
    passwordDigest: hashPasswordDigest(input.password),
    role: 'penyewa',
    hakAkses: null,
    createdAt: '2026-11-27 18:00',
  };

  const session: AuthSession = {
    idAkun: newAccount.id,
    nama: newAccount.nama,
    username: newAccount.username,
    email: newAccount.email,
    noHp: newAccount.noHp,
    role: 'penyewa',
    hakAkses: null,
    rememberMe: false,
    loggedInAt: '2026-11-27 18:00',
  };

  return {
    nextState: {
      ...state,
      accounts: [...state.accounts, newAccount],
      authSession: session,
      currentUser: {
        id: newAccount.id,
        nama: newAccount.nama,
        email: newAccount.email,
        noHp: newAccount.noHp,
      },
    },
    session,
  };
}

export function authenticateAdmin(
  state: ArenaState,
  username: string,
  password: string,
  rememberMe = false
): { nextState: ArenaState; session: AuthSession } {
  const normalized = username.trim().toLowerCase();
  if (!normalized || !password) {
    throw new ValidasiInputException('Username dan kata sandi administrator wajib diisi.');
  }

  const account = state.accounts.find((a) => a.username.toLowerCase() === normalized);
  if (!account || account.passwordDigest !== hashPasswordDigest(password)) {
    throw new AutentikasiException('Username atau kata sandi administrator salah.');
  }

  if (account.role !== 'admin') {
    throw new AutentikasiException(
      'Akses ditolak: Akun Anda tidak memiliki hak akses Administrator.'
    );
  }

  const session: AuthSession = {
    idAkun: account.id,
    nama: account.nama,
    username: account.username,
    email: account.email,
    noHp: account.noHp,
    role: 'admin',
    hakAkses: account.hakAkses ?? 'Super Admin Arena',
    rememberMe,
    loggedInAt: '2026-11-27 18:00',
  };

  return {
    nextState: {
      ...state,
      authSession: session,
    },
    session,
  };
}

export function logoutSession(state: ArenaState): ArenaState {
  return {
    ...state,
    authSession: null,
  };
}

export function updateArenaProfile(
  state: ArenaState,
  updated: { nama: string; email: string; noHp: string }
): ArenaState {
  const targetId = state.authSession?.idAkun ?? state.currentUser.id;
  return {
    ...state,
    currentUser: {
      ...state.currentUser,
      ...updated,
    },
    authSession: state.authSession
      ? {
          ...state.authSession,
          nama: updated.nama,
          email: updated.email,
          noHp: updated.noHp,
        }
      : null,
    accounts: state.accounts.map((a) =>
      a.id === targetId ? { ...a, nama: updated.nama, email: updated.email, noHp: updated.noHp } : a
    ),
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
  const penyewaName = state.authSession?.role === 'penyewa'
    ? state.authSession.nama
    : state.currentUser.nama;

  const reservation: ReservationRecord = {
    kode,
    penyewa: penyewaName,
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
