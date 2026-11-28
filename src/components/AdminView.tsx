import { useState } from 'react';
import {
  BarChart3,
  CalendarCheck,
  FileSpreadsheet,
  FileText,
  LogOut,
  PackageCheck,
  Search,
  Wallet,
} from 'lucide-react';
import {
  ArenaState,
  AuthSession,
  calculateAdminKpis,
  formatDateIndo,
  formatRupiah,
} from '../domain/futsalEngine';

interface AdminViewProps {
  state: ArenaState;
  authSession: AuthSession;
  onConfirmPayment: (kode: string) => void;
  onPromptCancel: (kode: string) => void;
  onUpdateCourt: (
    courtId: number,
    field: 'harga' | 'diskon' | 'perawatan',
    value: number
  ) => void;
  onAdjustStock: (eqId: number, delta: number) => void;
  onExportCsv: () => void;
  onExportPdf: () => void;
  onLogout: () => void;
}

export function AdminView({
  state,
  authSession,
  onConfirmPayment,
  onPromptCancel,
  onUpdateCourt,
  onAdjustStock,
  onExportCsv,
  onExportPdf,
  onLogout,
}: AdminViewProps) {
  const [activeTab, setActiveTab] = useState<'reservasi' | 'pengguna' | 'lapangan' | 'perlengkapan'>('reservasi');
  const [searchQuery, setSearchQuery] = useState('');
  const [courtFilter, setCourtFilter] = useState<'all' | 'vinyl' | 'sintetis'>('all');

  const kpis = calculateAdminKpis(state);

  const filteredReservations = state.reservations.filter((r) => {
    const q = searchQuery.toLowerCase();
    const matchesSearch =
      r.kode.toLowerCase().includes(q) || r.penyewa.toLowerCase().includes(q);
    const matchesCourt = courtFilter === 'all' || r.courtType === courtFilter;
    return matchesSearch && matchesCourt;
  });

  return (
    <section>
      {/* Dark Admin Sub-Header */}
      <div className="bg-[#0B0F0D] text-white border-b border-neutral-800">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
          <div className="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
              <p className="text-xs font-extrabold uppercase tracking-wider text-[#F2D624] mb-1">
                Administrator · {authSession.hakAkses ?? 'Super Admin Arena'}
              </p>
              <h1 className="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Dashboard Admin &amp; Manajemen Arena
              </h1>
              <p className="text-xs sm:text-sm text-slate-300 mt-1">
                Masuk sebagai <strong className="text-white">{authSession.nama}</strong> (
                <span className="font-mono text-[#F2D624]">@{authSession.username}</span>)
              </p>
            </div>

            <div className="flex flex-wrap items-center gap-3">
              <button
                type="button"
                onClick={onExportCsv}
                className="px-4 py-2.5 rounded-xl bg-white text-[#0B0F0D] hover:bg-slate-100 font-bold text-xs sm:text-sm transition-all flex items-center gap-2 shadow-sm whitespace-nowrap"
              >
                <FileSpreadsheet className="w-4 h-4 text-[#146B3A]" />
                <span>Export CSV</span>
              </button>
              <button
                type="button"
                onClick={onExportPdf}
                className="px-4 py-2.5 rounded-xl bg-[#146B3A] hover:bg-[#0D4A28] text-white font-bold text-xs sm:text-sm transition-all flex items-center gap-2 border border-emerald-500/30 whitespace-nowrap"
              >
                <FileText className="w-4 h-4 text-[#F2D624]" />
                <span>Export PDF</span>
              </button>
              <button
                type="button"
                onClick={onLogout}
                className="px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs sm:text-sm transition-all flex items-center gap-2 whitespace-nowrap"
              >
                <LogOut className="w-4 h-4" />
                <span>Keluar / Logout</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
        {/* 4 KPI Summary Cards */}
        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
          <div className="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm">
            <div className="flex items-center justify-between mb-3">
              <span className="text-xs font-bold uppercase tracking-wider text-slate-400">
                Pendapatan Bulan Ini
              </span>
              <div className="w-9 h-9 rounded-xl bg-[#EAF6EF] text-[#146B3A] flex items-center justify-center">
                <Wallet className="w-4 h-4" />
              </div>
            </div>
            <p className="text-2xl font-extrabold text-[#0B0F0D] tabular-nums">
              {formatRupiah(kpis.paidRevenue)}
            </p>
            <p className="text-xs text-emerald-700 font-semibold mt-1">Status Pembayaran Lunas</p>
          </div>

          <div className="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm">
            <div className="flex items-center justify-between mb-3">
              <span className="text-xs font-bold uppercase tracking-wider text-slate-400">
                Total Reservasi Aktif
              </span>
              <div className="w-9 h-9 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center">
                <CalendarCheck className="w-4 h-4" />
              </div>
            </div>
            <p className="text-2xl font-extrabold text-[#0B0F0D] tabular-nums">
              {kpis.activeCount} Booking
            </p>
            <p className="text-xs text-slate-500 mt-1 tabular-nums">
              Total {kpis.totalCount} transaksi tercatat
            </p>
          </div>

          <div className="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm">
            <div className="flex items-center justify-between mb-3">
              <span className="text-xs font-bold uppercase tracking-wider text-slate-400">
                Okupansi Lapangan
              </span>
              <div className="w-9 h-9 rounded-xl bg-[#0B0F0D] text-[#F2D624] flex items-center justify-center">
                <BarChart3 className="w-4 h-4" />
              </div>
            </div>
            <p className="text-xl font-extrabold text-[#0B0F0D] tabular-nums">
              Vinyl {kpis.vinylOccupancyPct}% · Sintetis {kpis.sintetisOccupancyPct}%
            </p>
            <p className="text-xs text-[#146B3A] font-semibold mt-1">
              Jam Puncak: 16:00 - 22:00 WIB
            </p>
          </div>

          <div className="bg-white rounded-2xl border border-slate-200/90 p-5 shadow-sm">
            <div className="flex items-center justify-between mb-3">
              <span className="text-xs font-bold uppercase tracking-wider text-slate-400">
                Alert Stok Perlengkapan
              </span>
              <div className="w-9 h-9 rounded-xl bg-[#EAF6EF] text-[#146B3A] flex items-center justify-center">
                <PackageCheck className="w-4 h-4" />
              </div>
            </div>
            <p className="text-2xl font-extrabold text-[#0B0F0D] tabular-nums">
              {kpis.totalStock} Unit Ready
            </p>
            <p className="text-xs text-slate-500 mt-1">Bola, Rompi Tim, Sepatu Futsal</p>
          </div>
        </div>

        {/* Admin Tabs */}
        <div className="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
          <div className="border-b border-slate-200 px-6 pt-4 flex flex-wrap gap-2 bg-slate-50/70">
            {(
              [
                { key: 'reservasi', label: 'Data Reservasi & Pembayaran' },
                { key: 'pengguna', label: `Pengguna Terdaftar (${state.accounts.length})` },
                { key: 'lapangan', label: 'Kelola Lapangan & Tarif' },
                { key: 'perlengkapan', label: 'Kelola Stok Perlengkapan' },
              ] as const
            ).map((tab) => (
              <button
                key={tab.key}
                type="button"
                onClick={() => setActiveTab(tab.key)}
                className={`px-4 py-2.5 rounded-t-xl text-xs sm:text-sm transition-colors whitespace-nowrap ${
                  activeTab === tab.key
                    ? 'font-bold bg-white text-[#146B3A] border-t border-x border-slate-200 -mb-px'
                    : 'font-semibold text-slate-600 hover:text-[#0B0F0D]'
                }`}
              >
                {tab.label}
              </button>
            ))}
          </div>

          {activeTab === 'reservasi' && (
            <div className="p-6">
              <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                <div className="relative flex-1 max-w-md">
                  <Search className="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" />
                  <input
                    type="text"
                    value={searchQuery}
                    onChange={(e) => setSearchQuery(e.target.value)}
                    placeholder="Cari kode booking atau nama penyewa..."
                    aria-label="Cari kode booking atau nama penyewa"
                    className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
                  />
                </div>
                <select
                  value={courtFilter}
                  onChange={(e) => setCourtFilter(e.target.value as 'all' | 'vinyl' | 'sintetis')}
                  aria-label="Filter jenis lapangan"
                  className="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-medium bg-slate-50 focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
                >
                  <option value="all">Semua Lapangan</option>
                  <option value="vinyl">Lapangan Vinyl</option>
                  <option value="sintetis">Lapangan Sintetis</option>
                </select>
              </div>

              <div className="overflow-x-auto">
                <table className="w-full text-left border-collapse">
                  <thead>
                    <tr className="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                      <th className="py-3.5 px-4">ID Reservasi</th>
                      <th className="py-3.5 px-4">Penyewa</th>
                      <th className="py-3.5 px-4">Lapangan</th>
                      <th className="py-3.5 px-4">Jadwal Main</th>
                      <th className="py-3.5 px-4">Metode</th>
                      <th className="py-3.5 px-4">Total</th>
                      <th className="py-3.5 px-4">Status</th>
                      <th className="py-3.5 px-4 text-right">Aksi Admin</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100 text-sm">
                    {filteredReservations.map((res) => (
                      <tr key={res.kode} className="hover:bg-slate-50">
                        <td className="py-3.5 px-4 font-mono text-xs font-extrabold text-[#0B0F0D]">
                          #{res.kode}
                        </td>
                        <td className="py-3.5 px-4 font-semibold text-[#0B0F0D]">{res.penyewa}</td>
                        <td className="py-3.5 px-4">
                          <span className="text-xs font-bold block text-[#0B0F0D]">
                            {res.courtName}
                          </span>
                          <span
                            className={`text-[11px] uppercase font-semibold ${
                              res.courtType === 'vinyl' ? 'text-[#146B3A]' : 'text-amber-700'
                            }`}
                          >
                            {res.courtType}
                          </span>
                        </td>
                        <td className="py-3.5 px-4 text-xs text-slate-600">
                          <span className="block font-semibold text-[#0B0F0D]">
                            {formatDateIndo(res.date)}
                          </span>
                          <span className="tabular-nums">{res.slots.join(', ')}</span>
                        </td>
                        <td className="py-3.5 px-4 text-xs font-medium text-slate-600">
                          {res.metodeBayar}
                        </td>
                        <td className="py-3.5 px-4 font-extrabold text-[#146B3A] tabular-nums">
                          {formatRupiah(res.totalBiaya)}
                        </td>
                        <td className="py-3.5 px-4">
                          <span
                            className={`px-2.5 py-1 rounded-full text-xs font-bold ${
                              res.statusPembayaran === 'lunas'
                                ? 'bg-emerald-100 text-emerald-800'
                                : res.statusPembayaran === 'pending'
                                  ? 'bg-amber-100 text-amber-800'
                                  : 'bg-red-100 text-red-700'
                            }`}
                          >
                            {res.statusPembayaran === 'lunas'
                              ? 'Lunas'
                              : res.statusPembayaran === 'pending'
                                ? 'Pending'
                                : 'Batal'}
                          </span>
                        </td>
                        <td className="py-3.5 px-4 text-right space-x-1 whitespace-nowrap">
                          {res.statusPembayaran === 'pending' && res.statusReservasi === 'aktif' && (
                            <button
                              type="button"
                              onClick={() => onConfirmPayment(res.kode)}
                              className="px-2.5 py-1.5 rounded-lg bg-[#146B3A] text-white text-xs font-bold hover:bg-[#0D4A28]"
                            >
                              Konfirmasi Lunas
                            </button>
                          )}
                          {res.statusReservasi === 'aktif' && (
                            <button
                              type="button"
                              onClick={() => onPromptCancel(res.kode)}
                              aria-label={`Hapus reservasi ${res.kode}`}
                              className="px-2.5 py-1.5 rounded-lg border border-red-200 text-red-600 text-xs font-bold hover:bg-red-50"
                            >
                              Hapus
                            </button>
                          )}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          )}

          {activeTab === 'pengguna' && (
            <div className="p-6">
              <div className="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                  <h3 className="font-bold text-base text-[#0B0F0D]">
                    Daftar Pengguna Terdaftar (Tabel akun)
                  </h3>
                  <p className="text-xs text-slate-500">
                    Seluruh akun pelanggan dan administrator yang terdaftar dalam sistem.
                  </p>
                </div>
                <span className="text-xs font-bold text-[#146B3A]">
                  Database: Neon PostgreSQL Terhubung
                </span>
              </div>

              <div className="overflow-x-auto">
                <table className="w-full text-left border-collapse">
                  <thead>
                    <tr className="bg-slate-50 border-b border-slate-200 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                      <th className="py-3.5 px-4">ID</th>
                      <th className="py-3.5 px-4">Nama Lengkap</th>
                      <th className="py-3.5 px-4">Username</th>
                      <th className="py-3.5 px-4">Email</th>
                      <th className="py-3.5 px-4">No. WhatsApp</th>
                      <th className="py-3.5 px-4">Peran</th>
                      <th className="py-3.5 px-4">Terdaftar</th>
                    </tr>
                  </thead>
                  <tbody className="divide-y divide-slate-100 text-sm">
                    {state.accounts.map((acc) => (
                      <tr key={acc.id} className="hover:bg-slate-50">
                        <td className="py-3.5 px-4 font-mono text-xs font-bold text-slate-500 tabular-nums">
                          #{acc.id}
                        </td>
                        <td className="py-3.5 px-4 font-bold text-[#0B0F0D]">{acc.nama}</td>
                        <td className="py-3.5 px-4 font-mono text-xs font-semibold text-[#146B3A]">
                          @{acc.username}
                        </td>
                        <td className="py-3.5 px-4 text-xs text-slate-600">{acc.email}</td>
                        <td className="py-3.5 px-4 text-xs font-mono text-slate-600">
                          {acc.noHp}
                        </td>
                        <td className="py-3.5 px-4">
                          <span
                            className={`px-2.5 py-1 rounded-full text-xs font-bold ${
                              acc.role === 'admin'
                                ? 'bg-[#0B0F0D] text-[#F2D624]'
                                : 'bg-emerald-100 text-emerald-800'
                            }`}
                          >
                            {acc.role === 'admin' ? 'Administrator' : 'Pelanggan'}
                          </span>
                        </td>
                        <td className="py-3.5 px-4 text-xs text-slate-500 tabular-nums">
                          {acc.createdAt}
                        </td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            </div>
          )}

          {activeTab === 'lapangan' && (
            <div className="p-6">
              <div className="mb-4">
                <h3 className="font-bold text-base text-[#0B0F0D]">
                  Pengaturan Tarif &amp; Spesifikasi Lapangan
                </h3>
                <p className="text-xs text-slate-500">
                  Perubahan tarif dasar, diskon Vinyl, atau biaya perawatan Sintetis langsung diperbarui pada kalkulator booking penyewa.
                </p>
              </div>
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                {state.courts.map((court) => {
                  const isVinyl = court.jenis === 'vinyl';
                  return (
                    <div
                      key={court.id}
                      className="p-5 rounded-2xl border border-slate-200 bg-slate-50/70 space-y-4"
                    >
                      <div className="flex items-center justify-between">
                        <h4 className="font-extrabold text-base text-[#0B0F0D]">{court.nama}</h4>
                        <span className="text-xs font-bold text-[#146B3A]">
                          {isVinyl ? 'Tipe Vinyl' : 'Tipe Sintetis'}
                        </span>
                      </div>
                      <div className="grid grid-cols-2 gap-3">
                        <div>
                          <label
                            htmlFor={`court-price-${court.id}`}
                            className="block text-[11px] font-bold text-slate-500 mb-1"
                          >
                            Harga Per Jam (Rp)
                          </label>
                          <input
                            id={`court-price-${court.id}`}
                            type="number"
                            step={5000}
                            value={court.hargaPerJam}
                            onChange={(e) =>
                              onUpdateCourt(court.id, 'harga', Number(e.target.value) || 0)
                            }
                            className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm font-bold tabular-nums"
                          />
                        </div>
                        {isVinyl ? (
                          <div>
                            <label
                              htmlFor={`court-discount-${court.id}`}
                              className="block text-[11px] font-bold text-slate-500 mb-1"
                            >
                              Diskon Member (%)
                            </label>
                            <input
                              id={`court-discount-${court.id}`}
                              type="number"
                              min={0}
                              max={50}
                              value={court.diskonPersen ?? 10}
                              onChange={(e) =>
                                onUpdateCourt(court.id, 'diskon', Number(e.target.value) || 0)
                              }
                              className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm font-bold tabular-nums"
                            />
                          </div>
                        ) : (
                          <div>
                            <label
                              htmlFor={`court-fee-${court.id}`}
                              className="block text-[11px] font-bold text-slate-500 mb-1"
                            >
                              Biaya Perawatan (Rp)
                            </label>
                            <input
                              id={`court-fee-${court.id}`}
                              type="number"
                              step={5000}
                              value={court.biayaPerawatan ?? 15000}
                              onChange={(e) =>
                                onUpdateCourt(court.id, 'perawatan', Number(e.target.value) || 0)
                              }
                              className="w-full px-3 py-2 rounded-xl border border-slate-200 bg-white text-sm font-bold tabular-nums"
                            />
                          </div>
                        )}
                      </div>
                    </div>
                  );
                })}
              </div>
            </div>
          )}

          {activeTab === 'perlengkapan' && (
            <div className="p-6">
              <div className="mb-4">
                <h3 className="font-bold text-base text-[#0B0F0D]">
                  Inventaris Perlengkapan Futsal
                </h3>
                <p className="text-xs text-slate-500">
                  Tambah atau kurangi stok perlengkapan yang tersedia untuk disewa.
                </p>
              </div>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
                {state.equipment.map((item) => (
                  <div
                    key={item.id}
                    className="p-5 rounded-2xl border border-slate-200 bg-slate-50/70 flex flex-col justify-between gap-4"
                  >
                    <div>
                      <h4 className="font-bold text-sm text-[#0B0F0D]">{item.nama}</h4>
                      <p className="text-xs text-[#146B3A] font-bold mt-0.5 tabular-nums">
                        {formatRupiah(item.hargaSewa)} / {item.satuan}
                      </p>
                    </div>
                    <div className="flex items-center justify-between pt-3 border-t border-slate-200">
                      <span className="text-xs font-semibold text-slate-500 tabular-nums">
                        Stok Tersedia: <strong className="text-[#0B0F0D]">{item.stok}</strong>
                      </span>
                      <div className="flex items-center gap-1.5">
                        <button
                          type="button"
                          onClick={() => onAdjustStock(item.id, -1)}
                          aria-label={`Kurangi stok ${item.nama}`}
                          className="w-8 h-8 rounded-lg border border-slate-300 bg-white font-bold text-sm"
                        >
                          -
                        </button>
                        <button
                          type="button"
                          onClick={() => onAdjustStock(item.id, 1)}
                          aria-label={`Tambah stok ${item.nama}`}
                          className="w-8 h-8 rounded-lg bg-[#146B3A] text-white font-bold text-sm"
                        >
                          +
                        </button>
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          )}
        </div>
      </div>
    </section>
  );
}
