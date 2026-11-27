import { useState } from 'react';
import { AlertTriangle, FileText, Printer, Ticket, X } from 'lucide-react';
import {
  ReservationRecord,
  UserProfile,
  formatDateIndo,
  formatRupiah,
} from '../domain/futsalEngine';
import { CrestLogo } from './CrestLogo';
import { ETicketCard } from './ETicketCard';

export function ETicketModal({
  reservation,
  onClose,
}: {
  reservation: ReservationRecord | null;
  onClose: () => void;
}) {
  if (!reservation) return null;

  return (
    <div
      onClick={(e) => {
        if (e.target === e.currentTarget) onClose();
      }}
      className="fixed inset-0 z-50 bg-[#0B0F0D]/75 backdrop-blur-sm flex items-center justify-center p-4"
    >
      <div className="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-slate-200">
        <div className="bg-[#146B3A] px-6 py-4 text-white flex items-center justify-between">
          <div className="flex items-center gap-2">
            <Ticket className="w-5 h-5 text-[#F2D624]" />
            <h3 className="font-bold text-base">E-Ticket Reservasi Futsal</h3>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Tutup modal E-Ticket"
            className="p-1.5 rounded-lg hover:bg-white/15 transition-colors"
          >
            <X className="w-5 h-5" />
          </button>
        </div>
        <div className="p-6">
          <ETicketCard reservation={reservation} inModal />
        </div>
      </div>
    </div>
  );
}

export function ProfileModal({
  isOpen,
  user,
  onClose,
  onSave,
}: {
  isOpen: boolean;
  user: UserProfile;
  onClose: () => void;
  onSave: (updated: { nama: string; email: string; noHp: string }) => void;
}) {
  const [nama, setNama] = useState(user.nama);
  const [email, setEmail] = useState(user.email);
  const [noHp, setNoHp] = useState(user.noHp);

  if (!isOpen) return null;

  return (
    <div
      onClick={(e) => {
        if (e.target === e.currentTarget) onClose();
      }}
      className="fixed inset-0 z-50 bg-[#0B0F0D]/75 backdrop-blur-sm flex items-center justify-center p-4"
    >
      <div className="bg-white rounded-3xl max-w-md w-full overflow-hidden shadow-2xl border border-slate-200">
        <div className="bg-[#0B0F0D] px-6 py-5 text-white flex items-center justify-between">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10">
              <CrestLogo />
            </div>
            <div>
              <h3 className="font-bold text-base">Akun Penyewa UIN Raden Intan</h3>
              <p className="text-[11px] text-[#F2D624]">Perbarui profil penyewa aktif</p>
            </div>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Tutup modal profil"
            className="p-1.5 rounded-lg hover:bg-white/15 text-slate-300"
          >
            <X className="w-5 h-5" />
          </button>
        </div>
        <form
          onSubmit={(e) => {
            e.preventDefault();
            onSave({ nama: nama.trim(), email: email.trim(), noHp: noHp.trim() });
          }}
          className="p-6 space-y-4"
        >
          <div>
            <label
              htmlFor="auth-name-input"
              className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5"
            >
              Nama Lengkap Penyewa
            </label>
            <input
              id="auth-name-input"
              type="text"
              required
              value={nama}
              onChange={(e) => setNama(e.target.value)}
              className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
            />
          </div>
          <div>
            <label
              htmlFor="auth-email-input"
              className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5"
            >
              Email Kampus / Pribadi
            </label>
            <input
              id="auth-email-input"
              type="email"
              required
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
            />
          </div>
          <div>
            <label
              htmlFor="auth-phone-input"
              className="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5"
            >
              Nomor WhatsApp
            </label>
            <input
              id="auth-phone-input"
              type="text"
              required
              value={noHp}
              onChange={(e) => setNoHp(e.target.value)}
              className="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
            />
          </div>
          <div className="pt-2 flex gap-3">
            <button
              type="button"
              onClick={onClose}
              className="flex-1 py-3 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50"
            >
              Batal
            </button>
            <button
              type="submit"
              className="flex-1 py-3 rounded-xl bg-[#146B3A] hover:bg-[#0D4A28] text-white text-sm font-bold"
            >
              Simpan Profil
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}

export function ConfirmCancelModal({
  kodeBooking,
  onClose,
  onConfirm,
}: {
  kodeBooking: string | null;
  onClose: () => void;
  onConfirm: (kode: string) => void;
}) {
  if (!kodeBooking) return null;

  return (
    <div className="fixed inset-0 z-50 bg-[#0B0F0D]/75 backdrop-blur-sm flex items-center justify-center p-4">
      <div className="bg-white rounded-3xl max-w-sm w-full p-6 shadow-2xl border border-slate-200 text-center space-y-4">
        <div className="w-12 h-12 rounded-2xl bg-red-100 text-red-600 flex items-center justify-center mx-auto">
          <AlertTriangle className="w-6 h-6" />
        </div>
        <div>
          <h3 className="font-extrabold text-lg text-[#0B0F0D]">
            Batalkan Reservasi #{kodeBooking}?
          </h3>
          <p className="text-xs sm:text-sm text-slate-600 mt-1">
            Slot waktu akan dilepas kembali menjadi Tersedia dan stok perlengkapan akan dikembalikan.
          </p>
        </div>
        <div className="flex gap-3 pt-2">
          <button
            type="button"
            onClick={onClose}
            className="flex-1 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50"
          >
            Tidak
          </button>
          <button
            type="button"
            onClick={() => onConfirm(kodeBooking)}
            className="flex-1 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold"
          >
            Ya, Batalkan
          </button>
        </div>
      </div>
    </div>
  );
}

export function PdfReportModal({
  isOpen,
  reservations,
  onClose,
}: {
  isOpen: boolean;
  reservations: ReservationRecord[];
  onClose: () => void;
}) {
  if (!isOpen) return null;

  const totalOmzet = reservations
    .filter((r) => r.statusPembayaran === 'lunas' && r.statusReservasi !== 'batal')
    .reduce((sum, r) => sum + r.totalBiaya, 0);

  return (
    <div
      id="pdf-modal"
      className="fixed inset-0 z-50 bg-[#0B0F0D]/75 backdrop-blur-sm flex items-center justify-center p-4"
    >
      <div className="bg-white rounded-3xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden shadow-2xl border border-slate-200">
        <div className="bg-[#0B0F0D] px-6 py-4 text-white flex items-center justify-between shrink-0">
          <div className="flex items-center gap-2">
            <FileText className="w-5 h-5 text-[#F2D624]" />
            <h3 className="font-bold text-base">Pratinjau Laporan PDF</h3>
          </div>
          <div className="flex items-center gap-2">
            <button
              type="button"
              onClick={() => window.print()}
              className="px-4 py-1.5 rounded-xl bg-[#F2D624] text-[#0B0F0D] font-bold text-xs flex items-center gap-1.5"
            >
              <Printer className="w-4 h-4" />
              <span>Cetak / Save PDF</span>
            </button>
            <button
              type="button"
              onClick={onClose}
              aria-label="Tutup pratinjau PDF"
              className="p-1.5 rounded-lg hover:bg-white/15"
            >
              <X className="w-5 h-5" />
            </button>
          </div>
        </div>

        <div id="print-report-area" className="p-6 sm:p-8 overflow-y-auto space-y-6">
          <div className="flex items-center justify-between border-b-2 border-[#0B0F0D] pb-4">
            <div className="flex items-center gap-3">
              <div className="w-14 h-14">
                <CrestLogo />
              </div>
              <div>
                <h2 className="text-xl font-extrabold text-[#0B0F0D]">
                  FUTSAL UIN RADEN INTAN LAMPUNG
                </h2>
                <p className="text-xs text-slate-600">
                  Laporan Rekapitulasi Penyewaan Lapangan &amp; Perlengkapan
                </p>
              </div>
            </div>
            <div className="text-right text-xs text-slate-500">
              <p className="font-bold text-[#0B0F0D]">Tanggal Cetak:</p>
              <p>27 November 2026</p>
            </div>
          </div>

          <table className="w-full text-left border-collapse text-xs">
            <thead>
              <tr className="bg-[#146B3A] text-white">
                <th className="p-2.5 border border-[#146B3A]">Kode</th>
                <th className="p-2.5 border border-[#146B3A]">Penyewa</th>
                <th className="p-2.5 border border-[#146B3A]">Lapangan</th>
                <th className="p-2.5 border border-[#146B3A]">Jadwal</th>
                <th className="p-2.5 border border-[#146B3A]">Status</th>
                <th className="p-2.5 border border-[#146B3A] text-right">Total Biaya</th>
              </tr>
            </thead>
            <tbody>
              {reservations.map((r) => (
                <tr key={r.kode}>
                  <td className="p-2.5 border border-slate-300 font-mono font-bold whitespace-nowrap">
                    #{r.kode}
                  </td>
                  <td className="p-2.5 border border-slate-300">{r.penyewa}</td>
                  <td className="p-2.5 border border-slate-300">{r.courtName}</td>
                  <td className="p-2.5 border border-slate-300">
                    {formatDateIndo(r.date)} ({r.slots.join(', ')})
                  </td>
                  <td className="p-2.5 border border-slate-300 uppercase font-bold whitespace-nowrap">
                    {r.statusPembayaran}
                  </td>
                  <td className="p-2.5 border border-slate-300 text-right font-bold tabular-nums whitespace-nowrap">
                    {formatRupiah(r.totalBiaya)}
                  </td>
                </tr>
              ))}
            </tbody>
            <tfoot>
              <tr className="bg-slate-100 font-extrabold text-sm">
                <td colSpan={5} className="p-3 border border-slate-300 text-right">
                  Total Pendapatan Lunas:
                </td>
                <td className="p-3 border border-slate-300 text-right text-[#146B3A] tabular-nums whitespace-nowrap">
                  {formatRupiah(totalOmzet)}
                </td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  );
}
