import { useCallback, useEffect, useState } from 'react';
import {
  AlertOctagon,
  AlertTriangle,
  CalendarCheck,
  CheckCircle2,
  Clock,
  Home,
  LogIn,
  MapPin,
  Menu,
  Phone,
  ShieldCheck,
  Ticket,
  User,
  X,
} from 'lucide-react';
import {
  ArenaState,
  AutentikasiException,
  PaymentMethod,
  ReservationRecord,
  ValidasiInputException,
  authenticateAdmin,
  authenticatePelanggan,
  buildReservationsCsv,
  createInitialArenaState,
  executeBooking,
  executeCancelReservation,
  formatDateIndo,
  getShortName,
  getUserInitials,
  logoutSession,
  migrateArenaState,
  registerPelanggan,
  updateArenaProfile,
} from './domain/futsalEngine';
import { AdminView } from './components/AdminView';
import { AuthMode, AuthPortalView } from './components/AuthPortalView';
import { BookingView } from './components/BookingView';
import { CrestLogo } from './components/CrestLogo';
import { HomeView } from './components/HomeView';
import {
  ConfirmCancelModal,
  ETicketModal,
  ProfileModal,
} from './components/Modals';
import { PelangganDashboardView } from './components/PelangganDashboardView';
import { RiwayatView } from './components/RiwayatView';

type ViewKey = 'beranda' | 'booking' | 'riwayat' | 'auth' | 'pelanggan_dashboard' | 'admin';

interface ToastItem {
  id: number;
  title: string;
  message: string;
  type: 'success' | 'error' | 'warning';
}

const STORAGE_KEY = 'futsal_uin_arena_state_v2';

function loadStoredArenaState(): ArenaState {
  try {
    const raw = window.localStorage.getItem(STORAGE_KEY)
      ?? window.localStorage.getItem('futsal_uin_arena_state_v1');
    if (!raw) return createInitialArenaState();
    const parsed = JSON.parse(raw) as Partial<ArenaState>;
    if (parsed && typeof parsed === 'object') {
      return migrateArenaState(parsed);
    }
  } catch {
    // Fallback cleanly to seeded initial state
  }
  return createInitialArenaState();
}

export default function App() {
  const [arenaState, setArenaState] = useState<ArenaState>(() => loadStoredArenaState());
  const [currentView, setCurrentView] = useState<ViewKey>('beranda');
  const [authMode, setAuthMode] = useState<AuthMode>('login_pelanggan');
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

  useEffect(() => {
    try {
      window.localStorage.setItem(STORAGE_KEY, JSON.stringify(arenaState));
    } catch {
      // Ignore storage quota errors
    }
  }, [arenaState]);

  // Booking form state
  const [bookingCourtId, setBookingCourtId] = useState<number>(1);
  const [bookingDate, setBookingDate] = useState<string>('2026-11-27');
  const [selectedSlots, setSelectedSlots] = useState<string[]>(['09:00 - 10:00']);
  const [gearQty, setGearQty] = useState<Record<number, number>>({ 1: 0, 2: 0, 3: 0 });

  // Modals & Toasts
  const [toasts, setToasts] = useState<ToastItem[]>([]);
  const [modalTicket, setModalTicket] = useState<ReservationRecord | null>(null);
  const [profileModalOpen, setProfileModalOpen] = useState(false);
  const [cancelKode, setCancelKode] = useState<string | null>(null);

  const notify = useCallback(
    (title: string, message: string, type: 'success' | 'error' | 'warning' = 'success') => {
      const id = Date.now() + Math.floor(Math.random() * 1000);
      setToasts((prev) => [...prev, { id, title, message, type }]);
      setTimeout(() => {
        setToasts((prev) => prev.filter((t) => t.id !== id));
      }, 3800);
    },
    []
  );

  const authSession = arenaState.authSession;
  const activeCount =
    authSession?.role === 'penyewa'
      ? arenaState.reservations.filter(
          (r) =>
            r.statusReservasi === 'aktif' &&
            r.penyewa.toLowerCase() === authSession.nama.toLowerCase()
        ).length
      : 0;

  const navigateTo = (view: ViewKey, preferredAuthMode?: AuthMode) => {
    if (view === 'admin') {
      if (!authSession) {
        setAuthMode('login_admin');
        setCurrentView('auth');
        setMobileMenuOpen(false);
        notify(
          'Akses Administrator Diperlukan',
          'Silakan masuk melalui Portal Login Admin terlebih dahulu.',
          'warning'
        );
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
      }
      if (authSession.role !== 'admin') {
        setAuthMode('login_admin');
        setCurrentView('auth');
        setMobileMenuOpen(false);
        notify(
          'AutentikasiException',
          'Akses ditolak: Akun Anda tidak memiliki hak akses Administrator.',
          'error'
        );
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
      }
    }

    if (view === 'riwayat') {
      if (!authSession) {
        setAuthMode('login_pelanggan');
        setCurrentView('auth');
        setMobileMenuOpen(false);
        notify(
          'Login Pelanggan Diperlukan',
          'Silakan masuk sebagai pelanggan terlebih dahulu untuk membuka Riwayat & E-Ticket.',
          'warning'
        );
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
      }
      if (authSession.role !== 'penyewa') {
        setAuthMode('login_pelanggan');
        setCurrentView('auth');
        setMobileMenuOpen(false);
        notify(
          'Akses Khusus Pelanggan',
          'Halaman Riwayat & E-Ticket khusus untuk akun pelanggan. Silakan masuk sebagai pelanggan.',
          'warning'
        );
        window.scrollTo({ top: 0, behavior: 'smooth' });
        return;
      }
    }

    if (view === 'pelanggan_dashboard' && (!authSession || authSession.role !== 'penyewa')) {
      setAuthMode('login_pelanggan');
      setCurrentView('auth');
      setMobileMenuOpen(false);
      notify('Sesi Diperlukan', 'Silakan masuk sebagai pelanggan untuk membuka dashboard.', 'warning');
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    if (view === 'auth' && preferredAuthMode) {
      setAuthMode(preferredAuthMode);
    }

    setCurrentView(view);
    setMobileMenuOpen(false);
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleLoginPelanggan = (username: string, password: string, remember: boolean) => {
    try {
      const { nextState, session } = authenticatePelanggan(arenaState, username, password, remember);
      setArenaState(nextState);
      setCurrentView('pelanggan_dashboard');
      notify('Berhasil Masuk', `Selamat datang kembali, ${session.nama}!`, 'success');
      window.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (err) {
      if (err instanceof AutentikasiException) {
        notify('AutentikasiException', err.message, 'error');
      } else if (err instanceof ValidasiInputException) {
        notify('ValidasiInputException', err.message, 'error');
      } else if (err instanceof Error) {
        notify(err.name, err.message, 'error');
      }
    }
  };

  const handleRegisterPelanggan = (input: {
    nama: string;
    username: string;
    email: string;
    noHp: string;
    password: string;
    confirmPassword: string;
  }) => {
    try {
      const { nextState, session } = registerPelanggan(arenaState, input);
      setArenaState(nextState);
      setCurrentView('pelanggan_dashboard');
      notify(
        'Registrasi Berhasil',
        `Akun pelanggan @${session.username} berhasil dibuat.`,
        'success'
      );
      window.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (err) {
      if (err instanceof ValidasiInputException) {
        notify('ValidasiInputException', err.message, 'error');
      } else if (err instanceof AutentikasiException) {
        notify('AutentikasiException', err.message, 'error');
      } else if (err instanceof Error) {
        notify(err.name, err.message, 'error');
      }
    }
  };

  const handleLoginAdmin = (username: string, password: string, remember: boolean) => {
    try {
      const { nextState, session } = authenticateAdmin(arenaState, username, password, remember);
      setArenaState(nextState);
      setCurrentView('admin');
      notify(
        'Akses Admin Aktif',
        `Selamat datang di Portal Administrator, ${session.nama}.`,
        'success'
      );
      window.scrollTo({ top: 0, behavior: 'smooth' });
    } catch (err) {
      if (err instanceof AutentikasiException) {
        notify('AutentikasiException', err.message, 'error');
      } else if (err instanceof ValidasiInputException) {
        notify('ValidasiInputException', err.message, 'error');
      } else if (err instanceof Error) {
        notify(err.name, err.message, 'error');
      }
    }
  };

  const handleLogout = () => {
    setArenaState((prev) => logoutSession(prev));
    setAuthMode('login_pelanggan');
    setCurrentView('auth');
    notify('Keluar Berhasil', 'Sesi Anda telah diakhiri dengan aman.', 'success');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const handleNavigateBooking = (courtId?: number, date?: string) => {
    const nextCourt = courtId ?? bookingCourtId;
    const nextDate = date ?? bookingDate;
    const booked = arenaState.bookedSlotsMap[`${nextCourt}_${nextDate}`] ?? [];

    setBookingCourtId(nextCourt);
    setBookingDate(nextDate);
    setSelectedSlots((prev) => prev.filter((s) => !booked.includes(s)));
    navigateTo('booking');
    if (date) {
      notify('Jadwal Diperbarui', `Menampilkan slot untuk ${formatDateIndo(date)}.`, 'success');
    }
  };

  const handleQuickAddEquipment = (eqId: number) => {
    const item = arenaState.equipment.find((e) => e.id === eqId);
    if (!item || item.stok <= 0) return;
    setGearQty((prev) => ({
      ...prev,
      [eqId]: Math.min(item.stok, (prev[eqId] ?? 0) + 1),
    }));
    navigateTo('booking');
    notify(
      'Perlengkapan Ditambahkan',
      `${item.nama} ditambahkan ke ringkasan reservasi.`,
      'success'
    );
  };

  const handleChangeBookingCourt = (nextCourtId: number) => {
    const booked = arenaState.bookedSlotsMap[`${nextCourtId}_${bookingDate}`] ?? [];
    setBookingCourtId(nextCourtId);
    setSelectedSlots((prev) => prev.filter((s) => !booked.includes(s)));
  };

  const handleChangeBookingDate = (nextDate: string) => {
    const booked = arenaState.bookedSlotsMap[`${bookingCourtId}_${nextDate}`] ?? [];
    setBookingDate(nextDate);
    setSelectedSlots((prev) => prev.filter((s) => !booked.includes(s)));
  };

  const handleToggleSlot = (slot: string) => {
    setSelectedSlots((prev) =>
      prev.includes(slot) ? prev.filter((s) => s !== slot) : [...prev, slot].sort()
    );
  };

  const handleSubmitBooking = (method: PaymentMethod) => {
    if (!authSession || authSession.role !== 'penyewa') {
      setAuthMode('login_pelanggan');
      setCurrentView('auth');
      setMobileMenuOpen(false);
      notify(
        'Login Pelanggan Diperlukan',
        'Silakan masuk sebagai pelanggan terlebih dahulu untuk menyelesaikan reservasi dan membuka E-Ticket.',
        'warning'
      );
      window.scrollTo({ top: 0, behavior: 'smooth' });
      return;
    }

    try {
      const { nextState, reservation } = executeBooking(
        arenaState,
        bookingCourtId,
        bookingDate,
        selectedSlots,
        gearQty,
        method
      );
      setArenaState(nextState);
      setSelectedSlots([]);
      setGearQty({ 1: 0, 2: 0, 3: 0 });
      notify(
        'Reservasi Berhasil!',
        `Kode Booking ${reservation.kode} telah diterbitkan.`,
        'success'
      );
      setModalTicket(reservation);
    } catch (err) {
      if (err instanceof ValidasiInputException) {
        notify('ValidasiInputException', err.message, 'error');
      } else if (err instanceof Error) {
        notify(err.name, err.message, 'error');
      }
    }
  };

  const handleConfirmCancel = (kode: string) => {
    setArenaState((prev) => executeCancelReservation(prev, kode));
    setCancelKode(null);
    notify(
      'Reservasi Dibatalkan',
      `Kode #${kode} dibatalkan dan slot jadwal kembali tersedia.`,
      'warning'
    );
  };

  const handleAdminConfirmPayment = (kode: string) => {
    setArenaState((prev) => ({
      ...prev,
      reservations: prev.reservations.map((r) =>
        r.kode === kode ? { ...r, statusPembayaran: 'lunas' } : r
      ),
    }));
    notify('Pembayaran Dikonfirmasi', `Reservasi #${kode} telah ditandai Lunas.`, 'success');
  };

  const handleUpdateCourt = (
    courtId: number,
    field: 'harga' | 'diskon' | 'perawatan',
    value: number
  ) => {
    const safeVal = Math.max(0, value);
    setArenaState((prev) => ({
      ...prev,
      courts: prev.courts.map((c) => {
        if (c.id !== courtId) return c;
        if (field === 'harga') return { ...c, hargaPerJam: safeVal };
        if (field === 'diskon') return { ...c, diskonPersen: Math.min(50, safeVal) };
        return { ...c, biayaPerawatan: safeVal };
      }),
    }));
    const courtName = arenaState.courts.find((c) => c.id === courtId)?.nama ?? 'Lapangan';
    notify('Tarif Diperbarui', `Pengaturan ${courtName} berhasil disimpan.`, 'success');
  };

  const handleAdjustStock = (eqId: number, delta: number) => {
    setArenaState((prev) => ({
      ...prev,
      equipment: prev.equipment.map((item) =>
        item.id === eqId ? { ...item, stok: Math.max(0, item.stok + delta) } : item
      ),
    }));
  };

  const handleExportCsv = () => {
    const csv = buildReservationsCsv(arenaState.reservations);
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.download = 'laporan-reservasi-futsal-uin-raden-intan.csv';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
    notify(
      'Export CSV Berhasil',
      'File laporan-reservasi-futsal-uin-raden-intan.csv telah diunduh.',
      'success'
    );
  };

  const handleSaveProfile = (updated: { nama: string; email: string; noHp: string }) => {
    setArenaState((prev) => updateArenaProfile(prev, updated));
    setProfileModalOpen(false);
    notify('Profil Diperbarui', `Selamat datang, ${updated.nama}!`, 'success');
  };

  const activeDisplayName = authSession?.nama ?? arenaState.currentUser.nama;

  return (
    <div className="min-h-screen flex flex-col">
      {/* Toast Stack */}
      <div
        aria-live="polite"
        className="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"
      >
        {toasts.map((toast) => (
          <div
            key={toast.id}
            role="status"
            className="pointer-events-auto p-4 rounded-2xl border border-slate-200 bg-white shadow-xl flex items-start gap-3"
          >
            {toast.type === 'success' && (
              <div className="w-8 h-8 rounded-xl bg-[#EAF6EF] text-[#146B3A] flex items-center justify-center shrink-0">
                <CheckCircle2 className="w-4 h-4" />
              </div>
            )}
            {toast.type === 'error' && (
              <div className="w-8 h-8 rounded-xl bg-red-100 text-red-600 flex items-center justify-center shrink-0">
                <AlertOctagon className="w-4 h-4" />
              </div>
            )}
            {toast.type === 'warning' && (
              <div className="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                <AlertTriangle className="w-4 h-4" />
              </div>
            )}
            <div className="flex-1 min-w-0">
              <p className="text-xs font-extrabold text-[#0B0F0D]">{toast.title}</p>
              <p className="text-xs text-slate-600 mt-0.5 leading-relaxed">{toast.message}</p>
            </div>
          </div>
        ))}
      </div>

      {/* Sticky 3-Zone Header */}
      <header className="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div className="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
          <div className="flex items-center justify-between gap-2 sm:gap-4 h-16 sm:h-20">
            <button
              type="button"
              onClick={() => navigateTo('beranda')}
              className="flex items-center gap-2 sm:gap-3 text-left group min-w-0 shrink"
            >
              <div className="w-9 h-9 sm:w-11 sm:h-11 shrink-0 transition-transform duration-300 group-hover:scale-105">
                <CrestLogo />
              </div>
              <span className="font-extrabold text-sm sm:text-lg tracking-tight text-[#0B0F0D] truncate">
                FUTSAL UIN RADEN INTAN
              </span>
            </button>

            <nav className="hidden md:flex items-center gap-1.5 bg-slate-100/90 p-1.5 rounded-full border border-slate-200/70">
              <button
                type="button"
                onClick={() => navigateTo('beranda')}
                className={`px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap shrink-0 ${
                  currentView === 'beranda'
                    ? 'bg-[#146B3A] text-white font-semibold shadow-sm'
                    : 'font-medium text-slate-600 hover:text-[#0B0F0D]'
                }`}
              >
                Beranda
              </button>
              <button
                type="button"
                onClick={() => navigateTo('booking')}
                className={`px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap shrink-0 ${
                  currentView === 'booking'
                    ? 'bg-[#146B3A] text-white font-semibold shadow-sm'
                    : 'font-medium text-slate-600 hover:text-[#0B0F0D]'
                }`}
              >
                Cek Jadwal &amp; Booking
              </button>
              <button
                type="button"
                onClick={() => navigateTo('riwayat')}
                className={`px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap shrink-0 flex items-center gap-2 ${
                  currentView === 'riwayat'
                    ? 'bg-[#146B3A] text-white font-semibold shadow-sm'
                    : 'font-medium text-slate-600 hover:text-[#0B0F0D]'
                }`}
              >
                <span>Riwayat &amp; E-Ticket</span>
                {authSession?.role === 'penyewa' && (
                  <span
                    data-testid="nav-badge-count"
                    className="px-2 py-0.5 text-[11px] font-extrabold bg-[#F2D624] text-[#0B0F0D] rounded-full leading-none tabular-nums"
                  >
                    {activeCount}
                  </span>
                )}
              </button>
              <button
                type="button"
                onClick={() => navigateTo('admin')}
                className={`px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap shrink-0 flex items-center gap-1.5 ${
                  currentView === 'admin'
                    ? 'bg-[#0B0F0D] text-[#F2D624] font-bold shadow-sm'
                    : 'font-medium text-slate-600 hover:text-[#0B0F0D]'
                }`}
              >
                <ShieldCheck className="w-3.5 h-3.5" />
                <span>Panel Admin</span>
              </button>
            </nav>

            <div className="hidden md:flex items-center shrink-0">
              {authSession ? (
                <button
                  type="button"
                  onClick={() =>
                    navigateTo(authSession.role === 'admin' ? 'admin' : 'pelanggan_dashboard')
                  }
                  className="pl-2 pr-4 py-1.5 rounded-full text-xs font-bold border border-slate-200 bg-white hover:border-[#146B3A] text-[#0B0F0D] transition-all flex items-center gap-2.5 shadow-sm whitespace-nowrap"
                >
                  <span
                    className={`w-7 h-7 rounded-full text-[11px] font-extrabold flex items-center justify-center ${
                      authSession.role === 'admin'
                        ? 'bg-[#0B0F0D] text-[#F2D624]'
                        : 'bg-[#146B3A] text-white'
                    }`}
                  >
                    {getUserInitials(activeDisplayName)}
                  </span>
                  <span>{getShortName(activeDisplayName)}</span>
                </button>
              ) : (
                <button
                  type="button"
                  onClick={() => navigateTo('auth', 'login_pelanggan')}
                  className="px-4 py-2.5 rounded-full text-xs font-bold bg-[#146B3A] hover:bg-[#0D4A28] text-white transition-all flex items-center gap-2 shadow-sm whitespace-nowrap"
                >
                  <LogIn className="w-3.5 h-3.5" />
                  <span>Masuk / Daftar</span>
                </button>
              )}
            </div>

            <div className="flex items-center gap-2 md:hidden">
              <button
                type="button"
                onClick={() =>
                  authSession
                    ? navigateTo(authSession.role === 'admin' ? 'admin' : 'pelanggan_dashboard')
                    : navigateTo('auth', 'login_pelanggan')
                }
                className="px-3 py-2 rounded-full text-xs font-bold bg-[#F2D624] text-[#0B0F0D] whitespace-nowrap"
              >
                {authSession ? getShortName(activeDisplayName) : 'Masuk'}
              </button>
              <button
                type="button"
                onClick={() => setMobileMenuOpen((v) => !v)}
                aria-label={mobileMenuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'}
                className="p-2.5 rounded-xl text-[#0B0F0D] hover:bg-slate-100 border border-slate-200"
              >
                {mobileMenuOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
              </button>
            </div>
          </div>
        </div>

        {mobileMenuOpen && (
          <div className="md:hidden bg-white border-t border-slate-200 px-4 pt-3 pb-5 space-y-2 shadow-xl">
            <button
              type="button"
              onClick={() => navigateTo('beranda')}
              className={`w-full text-left px-4 py-3 rounded-xl text-sm flex items-center gap-3 ${
                currentView === 'beranda'
                  ? 'font-semibold bg-[#146B3A] text-white'
                  : 'font-medium text-slate-700 hover:bg-slate-100'
              }`}
            >
              <Home className="w-4 h-4" />
              <span>Beranda</span>
            </button>
            <button
              type="button"
              onClick={() => navigateTo('booking')}
              className={`w-full text-left px-4 py-3 rounded-xl text-sm flex items-center gap-3 ${
                currentView === 'booking'
                  ? 'font-semibold bg-[#146B3A] text-white'
                  : 'font-medium text-slate-700 hover:bg-slate-100'
              }`}
            >
              <CalendarCheck className="w-4 h-4" />
              <span>Cek Jadwal &amp; Booking</span>
            </button>
            <button
              type="button"
              onClick={() => navigateTo('riwayat')}
              className={`w-full text-left px-4 py-3 rounded-xl text-sm flex items-center justify-between ${
                currentView === 'riwayat'
                  ? 'font-semibold bg-[#146B3A] text-white'
                  : 'font-medium text-slate-700 hover:bg-slate-100'
              }`}
            >
              <span className="flex items-center gap-3">
                <Ticket className="w-4 h-4" />
                <span>Riwayat &amp; E-Ticket</span>
              </span>
              {authSession?.role === 'penyewa' && (
                <span className="px-2 py-0.5 text-xs font-bold bg-[#F2D624] text-[#0B0F0D] rounded-full tabular-nums">
                  {activeCount}
                </span>
              )}
            </button>
            <div className="pt-2 border-t border-slate-100 flex gap-2">
              <button
                type="button"
                onClick={() => navigateTo('admin')}
                className="flex-1 py-2.5 px-3 rounded-xl text-xs font-bold bg-[#0B0F0D] text-[#F2D624] flex items-center justify-center gap-1.5"
              >
                <ShieldCheck className="w-4 h-4" />
                <span>Panel Admin</span>
              </button>
              <button
                type="button"
                onClick={() =>
                  authSession
                    ? navigateTo(authSession.role === 'admin' ? 'admin' : 'pelanggan_dashboard')
                    : navigateTo('auth', 'login_pelanggan')
                }
                className="flex-1 py-2.5 px-3 rounded-xl text-xs font-semibold border border-[#146B3A] text-[#146B3A] flex items-center justify-center gap-1.5"
              >
                <User className="w-4 h-4" />
                <span>{authSession ? 'Dashboard Saya' : 'Masuk / Daftar'}</span>
              </button>
            </div>
          </div>
        )}
      </header>

      {/* Main Content */}
      <main className="flex-grow">
        {currentView === 'beranda' && (
          <HomeView
            state={arenaState}
            onNavigateBooking={handleNavigateBooking}
            onQuickAddEquipment={handleQuickAddEquipment}
          />
        )}

        {currentView === 'booking' && (
          <BookingView
            state={arenaState}
            courtId={bookingCourtId}
            date={bookingDate}
            selectedSlots={selectedSlots}
            gearQty={gearQty}
            onBackHome={() => navigateTo('beranda')}
            onChangeCourt={handleChangeBookingCourt}
            onChangeDate={handleChangeBookingDate}
            onToggleSlot={handleToggleSlot}
            onChangeGearQty={(id, nextQty) => setGearQty((prev) => ({ ...prev, [id]: nextQty }))}
            onSubmitBooking={handleSubmitBooking}
            onNotify={notify}
          />
        )}

        {currentView === 'riwayat' && authSession?.role === 'penyewa' && (
          <RiwayatView
            state={arenaState}
            onNavigateBooking={() => navigateTo('booking')}
            onOpenETicket={(res) => setModalTicket(res)}
            onPromptCancel={(kode) => setCancelKode(kode)}
            onOpenProfileModal={() => setProfileModalOpen(true)}
          />
        )}

        {currentView === 'auth' && (
          <AuthPortalView
            mode={authMode}
            onChangeMode={setAuthMode}
            onBackHome={() => navigateTo('beranda')}
            onLoginPelanggan={handleLoginPelanggan}
            onRegisterPelanggan={handleRegisterPelanggan}
            onLoginAdmin={handleLoginAdmin}
          />
        )}

        {currentView === 'pelanggan_dashboard' && authSession?.role === 'penyewa' && (
          <PelangganDashboardView
            state={arenaState}
            session={authSession}
            onNavigateBooking={() => navigateTo('booking')}
            onNavigateRiwayat={() => navigateTo('riwayat')}
            onOpenETicket={(res) => setModalTicket(res)}
            onLogout={handleLogout}
          />
        )}

        {currentView === 'admin' && authSession?.role === 'admin' && (
          <AdminView
            state={arenaState}
            authSession={authSession}
            onConfirmPayment={handleAdminConfirmPayment}
            onPromptCancel={(kode) => setCancelKode(kode)}
            onUpdateCourt={handleUpdateCourt}
            onAdjustStock={handleAdjustStock}
            onExportCsv={handleExportCsv}
            onLogout={handleLogout}
          />
        )}
      </main>

      {/* Institutional Footer */}
      <footer className="bg-[#0B0F0D] text-white border-t border-neutral-800 mt-auto">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
          <div className="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-neutral-800">
            <div className="md:col-span-5 space-y-4">
              <div className="flex items-center gap-3.5">
                <div className="w-14 h-14 shrink-0">
                  <CrestLogo />
                </div>
                <div>
                  <h3 className="font-extrabold text-lg tracking-tight text-white">
                    FUTSAL UIN RADEN INTAN
                  </h3>
                  <p className="text-xs font-semibold text-[#F2D624]">
                    Unit Kegiatan &amp; Sarana Olahraga Kampus
                  </p>
                </div>
              </div>
            </div>

            <div className="md:col-span-4 space-y-3">
              <h4 className="text-xs font-bold uppercase tracking-wider text-[#F2D624]">
                Lokasi &amp; Jam Operasional
              </h4>
              <div className="space-y-2.5 text-xs sm:text-sm text-slate-300">
                <p className="flex items-start gap-2.5">
                  <MapPin className="w-4 h-4 text-[#F2D624] shrink-0 mt-0.5" />
                  <span>
                    Jl. Letnan Kolonel H. Endro Suratmin, Sukarame, Kec. Sukarame, Kota Bandar
                    Lampung, Lampung 35131
                  </span>
                </p>
                <p className="flex items-center gap-2.5">
                  <Clock className="w-4 h-4 text-[#F2D624] shrink-0" />
                  <span>Setiap Hari: 08:00 - 23:00 WIB</span>
                </p>
                <p className="flex items-center gap-2.5">
                  <Phone className="w-4 h-4 text-[#F2D624] shrink-0" />
                  <span>+62 812-7200-1968 (Admin Arena)</span>
                </p>
              </div>
            </div>

            <div className="md:col-span-3 space-y-3">
              <h4 className="text-xs font-bold uppercase tracking-wider text-[#F2D624]">
                Menu Cepat &amp; Portal
              </h4>
              <ul className="space-y-2 text-xs sm:text-sm text-slate-300">
                <li>
                  <button
                    type="button"
                    onClick={() => navigateTo('beranda')}
                    className="hover:text-[#F2D624] transition-colors"
                  >
                    Beranda &amp; Katalog Lapangan
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    onClick={() => navigateTo('booking')}
                    className="hover:text-[#F2D624] transition-colors"
                  >
                    Cek Jadwal &amp; Booking
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    onClick={() => navigateTo('auth', 'login_pelanggan')}
                    className="hover:text-[#F2D624] transition-colors"
                  >
                    Sign In &amp; Daftar Pelanggan
                  </button>
                </li>
                <li>
                  <button
                    type="button"
                    onClick={() => navigateTo('auth', 'login_admin')}
                    className="hover:text-[#F2D624] transition-colors"
                  >
                    Portal Login Administrator
                  </button>
                </li>
              </ul>
            </div>
          </div>

          <div className="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>&copy; 2026 Futsal UIN Raden Intan Lampung. Seluruh hak cipta dilindungi.</p>
          </div>
        </div>
      </footer>

      {/* Modals */}
      <ETicketModal
        reservation={authSession?.role === 'penyewa' ? modalTicket : null}
        onClose={() => setModalTicket(null)}
      />
      <ProfileModal
        key={`${arenaState.currentUser.nama}-${profileModalOpen ? 'open' : 'closed'}`}
        isOpen={profileModalOpen}
        user={arenaState.currentUser}
        onClose={() => setProfileModalOpen(false)}
        onSave={handleSaveProfile}
      />
      <ConfirmCancelModal
        kodeBooking={cancelKode}
        onClose={() => setCancelKode(null)}
        onConfirm={handleConfirmCancel}
      />
    </div>
  );
}
