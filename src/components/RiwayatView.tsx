import { useState } from 'react';
import { BadgeCheck, PlusCircle } from 'lucide-react';
import {
  ArenaState,
  ReservationRecord,
  ReservationStatus,
  formatDateIndo,
  formatRupiah,
  getUserInitials,
} from '../domain/futsalEngine';
import { ETicketCard } from './ETicketCard';

interface RiwayatViewProps {
  state: ArenaState;
  onNavigateBooking: () => void;
  onOpenETicket: (res: ReservationRecord) => void;
  onPromptCancel: (kode: string) => void;
  onOpenProfileModal: () => void;
}

export function RiwayatView({
  state,
  onNavigateBooking,
  onOpenETicket,
  onPromptCancel,
  onOpenProfileModal,
}: RiwayatViewProps) {
  const [filter, setFilter] = useState<'all' | ReservationStatus>('all');
  const userReservations = state.reservations.filter(
    (r) => !state.authSession || r.penyewa.toLowerCase() === state.authSession.nama.toLowerCase()
  );
  const activeReservation = userReservations.find((r) => r.statusReservasi === 'aktif');
  const filtered = userReservations.filter((r) =>
    filter === 'all' ? true : r.statusReservasi === filter
  );

  return (
    <section className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
      {/* Profile Banner */}
      <div className="bg-gradient-to-r from-[#146B3A] to-[#0D4A28] rounded-3xl p-6 sm:p-8 text-white shadow-lg flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div className="flex items-center gap-4 sm:gap-5">
          <div className="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-[#F2D624] text-[#0B0F0D] font-extrabold text-2xl flex items-center justify-center shrink-0 shadow-lg">
            {getUserInitials(state.currentUser.nama)}
          </div>
          <div>
            <div className="flex flex-wrap items-center gap-2 mb-1">
              <h1 className="text-xl sm:text-2xl font-extrabold">{state.currentUser.nama}</h1>
              <span className="inline-flex items-center gap-1 text-xs font-bold text-[#F2D624]">
                <BadgeCheck className="w-4 h-4" />
                Penyewa Terverifikasi
              </span>
            </div>
            <p className="text-emerald-100 text-xs sm:text-sm">
              {state.currentUser.email} · {state.currentUser.noHp} · Mahasiswa UIN Raden Intan
            </p>
          </div>
        </div>
        <div className="flex flex-wrap gap-2.5 shrink-0">
          <button
            type="button"
            onClick={onOpenProfileModal}
            className="px-4 py-3 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white font-bold text-sm transition-all whitespace-nowrap"
          >
            Edit Profil
          </button>
          <button
            type="button"
            onClick={onNavigateBooking}
            className="px-5 py-3 rounded-xl bg-[#F2D624] hover:bg-[#E0C312] text-[#0B0F0D] font-bold text-sm shadow-lg transition-all inline-flex items-center justify-center gap-2 whitespace-nowrap"
          >
            <PlusCircle className="w-4 h-4" />
            <span>Booking Baru</span>
          </button>
        </div>
      </div>

      {/* Featured Active E-Ticket */}
      {activeReservation && (
        <div className="space-y-3">
          <h2 className="text-sm font-bold uppercase tracking-wider text-slate-500">
            E-Ticket Aktif Berikutnya
          </h2>
          <ETicketCard reservation={activeReservation} />
        </div>
      )}

      {/* History Table */}
      <div className="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
        <div className="p-6 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
          <div>
            <h2 className="text-lg font-extrabold text-[#0B0F0D]">Riwayat Reservasi Lapangan</h2>
            <p className="text-xs text-slate-500 mt-0.5">
              Kelola jadwal bermain, lihat E-Ticket QR, atau batalkan reservasi aktif.
            </p>
          </div>

          <div className="flex flex-wrap gap-1.5 bg-slate-100 p-1 rounded-xl">
            {(
              [
                { key: 'all', label: 'Semua' },
                { key: 'aktif', label: 'Aktif' },
                { key: 'selesai', label: 'Selesai' },
                { key: 'batal', label: 'Dibatalkan' },
              ] as const
            ).map((tab) => (
              <button
                key={tab.key}
                type="button"
                onClick={() => setFilter(tab.key)}
                className={`px-3 py-1.5 rounded-lg text-xs transition-colors whitespace-nowrap ${
                  filter === tab.key
                    ? 'font-bold bg-[#146B3A] text-white'
                    : 'font-semibold text-slate-600 hover:text-[#0B0F0D]'
                }`}
              >
                {tab.label}
              </button>
            ))}
          </div>
        </div>

        <div className="overflow-x-auto">
          <table className="w-full text-left border-collapse">
            <thead>
              <tr className="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                <th className="py-3.5 px-5">Kode Booking</th>
                <th className="py-3.5 px-5">Lapangan</th>
                <th className="py-3.5 px-5">Jadwal Main</th>
                <th className="py-3.5 px-5">Perlengkapan</th>
                <th className="py-3.5 px-5">Total Biaya</th>
                <th className="py-3.5 px-5">Status</th>
                <th className="py-3.5 px-5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-100 text-sm">
              {filtered.length === 0 ? (
                <tr>
                  <td colSpan={7} className="py-10 text-center text-slate-400 text-sm">
                    Tidak ada data reservasi pada kategori ini.
                  </td>
                </tr>
              ) : (
                filtered.map((res) => {
                  const gearSummary =
                    res.perlengkapan.length > 0
                      ? res.perlengkapan.map((g) => `${g.qty}x ${g.nama}`).join(', ')
                      : '-';

                  return (
                    <tr key={res.kode} className="hover:bg-slate-50/80 transition-colors">
                      <td className="py-4 px-5 font-mono text-xs font-extrabold text-[#0B0F0D] whitespace-nowrap">
                        #{res.kode}
                      </td>
                      <td className="py-4 px-5 font-bold text-[#0B0F0D] whitespace-nowrap">
                        {res.courtName}
                      </td>
                      <td className="py-4 px-5 text-xs text-slate-600">
                        <span className="font-semibold text-[#0B0F0D] block whitespace-nowrap">
                          {formatDateIndo(res.date)}
                        </span>
                        <span className="tabular-nums">{res.slots.join(', ')}</span>
                      </td>
                      <td className="py-4 px-5 text-xs text-slate-600">{gearSummary}</td>
                      <td className="py-4 px-5 font-extrabold text-[#146B3A] tabular-nums whitespace-nowrap">
                        {formatRupiah(res.totalBiaya)}
                      </td>
                      <td className="py-4 px-5">
                        <span
                          className={`px-2.5 py-1 rounded-full text-xs font-bold ${
                            res.statusReservasi === 'aktif'
                              ? 'bg-emerald-100 text-emerald-800'
                              : res.statusReservasi === 'selesai'
                                ? 'bg-slate-100 text-slate-700'
                                : 'bg-red-100 text-red-700'
                          }`}
                        >
                          {res.statusReservasi === 'aktif'
                            ? 'Aktif'
                            : res.statusReservasi === 'selesai'
                              ? 'Selesai'
                              : 'Dibatalkan'}
                        </span>
                      </td>
                      <td className="py-4 px-5 text-right space-x-1.5 whitespace-nowrap">
                        <button
                          type="button"
                          onClick={() => onOpenETicket(res)}
                          aria-label={`Lihat E-Ticket ${res.kode}`}
                          className="px-3 py-1.5 rounded-lg bg-[#EAF6EF] text-[#146B3A] hover:bg-[#146B3A] hover:text-white text-xs font-bold transition-colors"
                        >
                          E-Ticket
                        </button>
                        {res.statusReservasi === 'aktif' && (
                          <button
                            type="button"
                            onClick={() => onPromptCancel(res.kode)}
                            aria-label={`Batalkan ${res.kode}`}
                            className="px-3 py-1.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 text-xs font-bold transition-colors"
                          >
                            Batalkan
                          </button>
                        )}
                      </td>
                    </tr>
                  );
                })
              )}
            </tbody>
          </table>
        </div>
      </div>
    </section>
  );
}
