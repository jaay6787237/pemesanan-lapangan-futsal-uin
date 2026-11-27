import { CalendarClock, CheckCircle2, Clock } from 'lucide-react';
import { formatDateIndo, formatRupiah, ReservationRecord } from '../domain/futsalEngine';

export function QrCodeSvg({ seedText }: { seedText: string }) {
  let hash = 0;
  for (let i = 0; i < seedText.length; i += 1) {
    hash = (hash << 5) - hash + seedText.charCodeAt(i);
    hash |= 0;
  }

  const size = 11;
  const cells: { x: number; y: number; key: string }[] = [];
  for (let r = 0; r < size; r += 1) {
    for (let c = 0; c < size; c += 1) {
      if ((r < 3 && c < 3) || (r < 3 && c > size - 4) || (r > size - 4 && c < 3)) {
        continue;
      }
      if (Math.abs((hash + r * 31 + c * 17) % 3) === 0) {
        cells.push({ x: 12 + c * 8, y: 12 + r * 8, key: `${r}-${c}` });
      }
    }
  }

  return (
    <svg
      viewBox="0 0 112 112"
      className="w-28 h-28 mx-auto bg-white p-1.5 rounded-xl border border-slate-200"
      xmlns="http://www.w3.org/2000/svg"
      role="img"
      aria-label={`QR Code Check-in ${seedText}`}
    >
      <rect x="12" y="12" width="22" height="22" rx="3" fill="none" stroke="#146B3A" strokeWidth="3.5" />
      <rect x="18" y="18" width="10" height="10" rx="1" fill="#0B0F0D" />
      <rect x="78" y="12" width="22" height="22" rx="3" fill="none" stroke="#146B3A" strokeWidth="3.5" />
      <rect x="84" y="18" width="10" height="10" rx="1" fill="#0B0F0D" />
      <rect x="12" y="78" width="22" height="22" rx="3" fill="none" stroke="#146B3A" strokeWidth="3.5" />
      <rect x="18" y="84" width="10" height="10" rx="1" fill="#0B0F0D" />
      {cells.map((cell) => (
        <rect
          key={cell.key}
          x={cell.x}
          y={cell.y}
          width="6.5"
          height="6.5"
          rx="1"
          fill="#0B0F0D"
        />
      ))}
    </svg>
  );
}

export function ETicketCard({
  reservation,
  inModal = false,
}: {
  reservation: ReservationRecord;
  inModal?: boolean;
}) {
  const isPaid = reservation.statusPembayaran === 'lunas';
  const gearText =
    reservation.perlengkapan.length > 0
      ? reservation.perlengkapan.map((g) => `${g.qty}x ${g.nama}`).join(', ')
      : 'Tidak ada perlengkapan tambahan';

  return (
    <div
      className={`bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12 ${
        inModal ? 'modal-ticket-cutout' : ''
      }`}
    >
      <div className="lg:col-span-8 p-6 sm:p-8 space-y-5">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <div className="flex items-center gap-2.5">
            <span className="px-3 py-1 rounded-lg bg-[#0B0F0D] text-[#F2D624] font-mono text-xs font-extrabold tracking-wider">
              #{reservation.kode}
            </span>
            <span className="text-xs font-semibold text-slate-500">E-Ticket Resmi</span>
          </div>
          <span
            className={`px-3 py-1 rounded-full text-xs font-bold inline-flex items-center gap-1.5 ${
              isPaid
                ? 'bg-emerald-100 text-emerald-800'
                : reservation.statusPembayaran === 'pending'
                  ? 'bg-amber-100 text-amber-800'
                  : 'bg-red-100 text-red-700'
            }`}
          >
            {isPaid ? <CheckCircle2 className="w-3.5 h-3.5" /> : <Clock className="w-3.5 h-3.5" />}
            {isPaid
              ? 'Pembayaran Lunas'
              : reservation.statusPembayaran === 'pending'
                ? 'Menunggu Pembayaran Tunai'
                : 'Dibatalkan'}
          </span>
        </div>

        <div>
          <h3 className="text-xl sm:text-2xl font-extrabold text-[#0B0F0D]">
            {reservation.courtName}
          </h3>
          <p className="text-sm font-semibold text-[#146B3A] mt-1 flex items-center gap-2">
            <CalendarClock className="w-4 h-4 shrink-0" />
            <span>
              {formatDateIndo(reservation.date)} • {reservation.slots.join(', ')} (
              {reservation.durasi} Jam)
            </span>
          </p>
        </div>

        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-4 border-t border-slate-100 text-xs">
          <div>
            <p className="text-slate-500">Nama Penyewa</p>
            <p className="font-bold text-[#0B0F0D] text-sm mt-0.5">{reservation.penyewa}</p>
          </div>
          <div>
            <p className="text-slate-500">Perlengkapan Sewa</p>
            <p className="font-semibold text-slate-700 mt-0.5">{gearText}</p>
          </div>
          <div>
            <p className="text-slate-500">Total Dibayar ({reservation.metodeBayar})</p>
            <p className="font-extrabold text-[#146B3A] text-base mt-0.5 tabular-nums whitespace-nowrap">
              {formatRupiah(reservation.totalBiaya)}
            </p>
          </div>
        </div>
      </div>

      <div className="lg:col-span-4 bg-slate-50 border-t lg:border-t-0 lg:border-l-2 border-dashed border-slate-200 p-6 flex flex-col items-center justify-center text-center relative">
        <div className="hidden lg:block ticket-cutout-top" />
        <div className="hidden lg:block ticket-cutout-bottom" />
        <QrCodeSvg seedText={reservation.kode} />
        <p className="text-xs font-extrabold text-[#0B0F0D] mt-3 whitespace-nowrap">
          Scan QR Check-In
        </p>
        <p className="text-[11px] text-slate-500 mt-0.5">
          Tunjukkan ke petugas pos arena sebelum masuk lapangan
        </p>
      </div>
    </div>
  );
}
