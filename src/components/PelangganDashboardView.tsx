import { Calendar, CalendarPlus, LogOut, Ticket } from 'lucide-react';
import {
  ArenaState,
  AuthSession,
  ReservationRecord,
  formatDateIndo,
  formatRupiah,
  getUserInitials,
} from '../domain/futsalEngine';
import { ETicketCard } from './ETicketCard';

interface PelangganDashboardViewProps {
  state: ArenaState;
  session: AuthSession;
  onNavigateBooking: () => void;
  onNavigateRiwayat: () => void;
  onOpenETicket: (res: ReservationRecord) => void;
  onLogout: () => void;
}

export function PelangganDashboardView({
  state,
  session,
  onNavigateBooking,
  onNavigateRiwayat,
  onOpenETicket,
  onLogout,
}: PelangganDashboardViewProps) {
  const userReservations = state.reservations.filter(
    (r) => r.penyewa.toLowerCase() === session.nama.toLowerCase()
  );
  const activeTickets = userReservations.filter((r) => r.statusReservasi === 'aktif');
  const featuredTicket = activeTickets[0] ?? userReservations[0] ?? null;

  return (
    <section>
      <div className="bg-gradient-to-r from-[#146B3A] to-[#0D4A28] text-white border-b border-emerald-900/40">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
          <div className="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div className="flex items-center gap-4">
              <div className="w-16 h-16 rounded-2xl bg-[#F2D624] text-[#0B0F0D] font-extrabold text-2xl flex items-center justify-center shrink-0 shadow-lg">
                {getUserInitials(session.nama)}
              </div>
              <div>
                <p className="text-xs font-bold uppercase tracking-wider text-[#F2D624]">
                  Dashboard Pelanggan Terverifikasi
                </p>
                <h1 className="text-2xl sm:text-3xl font-extrabold tracking-tight mt-0.5">
                  {session.nama}
                </h1>
                <p className="text-xs sm:text-sm text-emerald-100 mt-1">
                  <span className="font-mono font-bold text-white">@{session.username}</span>{' '}
                  &middot; {session.email} &middot; {session.noHp}
                </p>
              </div>
            </div>

            <div className="flex flex-wrap items-center gap-3">
              <button
                type="button"
                onClick={onNavigateBooking}
                className="px-5 py-3 rounded-xl bg-[#F2D624] hover:bg-[#E0C312] text-[#0B0F0D] font-bold text-sm transition-all inline-flex items-center gap-2 shadow-sm whitespace-nowrap"
              >
                <CalendarPlus className="w-4 h-4" />
                <span>Booking Lapangan Baru</span>
              </button>
              <button
                type="button"
                onClick={onLogout}
                className="px-4 py-3 rounded-xl bg-white/10 hover:bg-white/20 border border-white/25 text-white font-bold text-sm transition-all inline-flex items-center gap-2 whitespace-nowrap"
              >
                <LogOut className="w-4 h-4" />
                <span>Keluar / Logout</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">
        <div className="grid grid-cols-1 sm:grid-cols-3 gap-5">
          <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p className="text-xs font-bold uppercase tracking-wider text-slate-400">
              Tiket Aktif Anda
            </p>
            <p className="text-2xl font-extrabold text-[#0B0F0D] mt-2 tabular-nums">
              {activeTickets.length} Jadwal
            </p>
            <p className="text-xs text-[#146B3A] font-semibold mt-1">
              Siap scan E-Ticket QR di arena
            </p>
          </div>
          <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p className="text-xs font-bold uppercase tracking-wider text-slate-400">
              Total Riwayat Sewa
            </p>
            <p className="text-2xl font-extrabold text-[#0B0F0D] mt-2 tabular-nums">
              {userReservations.length} Transaksi
            </p>
            <p className="text-xs text-slate-500 mt-1">
              Tercatat pada akun <span className="font-mono">@{session.username}</span>
            </p>
          </div>
          <div className="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <p className="text-xs font-bold uppercase tracking-wider text-slate-400">
              Lapangan Tersedia
            </p>
            <p className="text-2xl font-extrabold text-[#0B0F0D] mt-2 tabular-nums">
              {state.courts.length} Arena
            </p>
            <p className="text-xs text-slate-500 mt-1">Vinyl Pro &amp; Sintetis Arena</p>
          </div>
        </div>

        {featuredTicket ? (
          <div className="space-y-3">
            <div className="flex items-center justify-between">
              <h2 className="text-sm font-bold uppercase tracking-wider text-slate-500">
                E-Ticket QR Pertandingan Aktif
              </h2>
              <button
                type="button"
                onClick={onNavigateRiwayat}
                className="text-xs font-bold text-[#146B3A] hover:underline inline-flex items-center gap-1"
              >
                <Ticket className="w-3.5 h-3.5" />
                <span>Kelola Semua E-Ticket</span>
              </button>
            </div>
            <ETicketCard reservation={featuredTicket} />
          </div>
        ) : (
          <div className="bg-white rounded-3xl border border-slate-200 p-8 text-center space-y-3">
            <div className="w-12 h-12 rounded-2xl bg-[#EAF6EF] text-[#146B3A] flex items-center justify-center mx-auto">
              <Calendar className="w-6 h-6" />
            </div>
            <h2 className="text-lg font-extrabold text-[#0B0F0D]">Belum Ada Reservasi Aktif</h2>
            <p className="text-sm text-slate-600 max-w-md mx-auto">
              Pilih jadwal bermain di Lapangan Vinyl Pro atau Sintetis Arena untuk mendapatkan E-Ticket QR instan.
            </p>
            <div className="pt-2">
              <button
                type="button"
                onClick={onNavigateBooking}
                className="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#146B3A] text-white font-bold text-sm hover:bg-[#0D4A28] transition-colors"
              >
                <CalendarPlus className="w-4 h-4" />
                <span>Cek Jadwal &amp; Booking Sekarang</span>
              </button>
            </div>
          </div>
        )}

        <div className="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
          <div className="px-6 py-4 border-b border-slate-200 flex items-center justify-between gap-4">
            <div>
              <h2 className="text-base font-extrabold text-[#0B0F0D]">
                Riwayat Pemesanan Pelanggan
              </h2>
              <p className="text-xs text-slate-500">
                Daftar transaksi reservasi terkait akun @{session.username}.
              </p>
            </div>
            <button
              type="button"
              onClick={onNavigateRiwayat}
              className="text-xs font-bold text-[#146B3A] hover:underline"
            >
              Lihat Selengkapnya
            </button>
          </div>
          <div className="overflow-x-auto">
            <table className="w-full text-left border-collapse">
              <thead>
                <tr className="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                  <th className="py-3 px-5">Kode</th>
                  <th className="py-3 px-5">Lapangan</th>
                  <th className="py-3 px-5">Jadwal</th>
                  <th className="py-3 px-5">Total</th>
                  <th className="py-3 px-5">Status</th>
                  <th className="py-3 px-5 text-right">Aksi</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-100 text-sm">
                {userReservations.length === 0 ? (
                  <tr>
                    <td colSpan={6} className="py-8 text-center text-slate-400 text-xs">
                      Belum ada riwayat pemesanan pada akun ini.
                    </td>
                  </tr>
                ) : (
                  userReservations.map((r) => (
                    <tr key={r.kode} className="hover:bg-slate-50">
                      <td className="py-3.5 px-5 font-mono text-xs font-extrabold text-[#0B0F0D]">
                        #{r.kode}
                      </td>
                      <td className="py-3.5 px-5 font-semibold text-[#0B0F0D]">{r.courtName}</td>
                      <td className="py-3.5 px-5 text-xs text-slate-600 tabular-nums">
                        {formatDateIndo(r.date)} &middot; {r.slots.join(', ')}
                      </td>
                      <td className="py-3.5 px-5 font-extrabold text-[#146B3A] tabular-nums">
                        {formatRupiah(r.totalBiaya)}
                      </td>
                      <td className="py-3.5 px-5">
                        <span
                          className={`px-2.5 py-1 rounded-full text-xs font-bold ${
                            r.statusReservasi === 'aktif'
                              ? 'bg-emerald-100 text-emerald-800'
                              : r.statusReservasi === 'selesai'
                                ? 'bg-slate-100 text-slate-700'
                                : 'bg-red-100 text-red-700'
                          }`}
                        >
                          {r.statusReservasi === 'aktif'
                            ? 'Aktif'
                            : r.statusReservasi === 'selesai'
                              ? 'Selesai'
                              : 'Dibatalkan'}
                        </span>
                      </td>
                      <td className="py-3.5 px-5 text-right">
                        <button
                          type="button"
                          onClick={() => onOpenETicket(r)}
                          className="px-3 py-1.5 rounded-lg bg-[#EAF6EF] text-[#146B3A] hover:bg-[#146B3A] hover:text-white text-xs font-bold transition-colors"
                        >
                          E-Ticket
                        </button>
                      </td>
                    </tr>
                  ))
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </section>
  );
}
