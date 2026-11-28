import { FormEvent, useState } from 'react';
import {
  ArrowLeft,
  ArrowRight,
  AtSign,
  BadgeCheck,
  CalendarCheck,
  Database,
  Eye,
  EyeOff,
  Key,
  KeyRound,
  Lock,
  Mail,
  Phone,
  QrCode,
  Shield,
  ShieldAlert,
  ShieldCheck,
  Sparkles,
  User,
  UserPlus,
} from 'lucide-react';
import { evaluatePasswordStrength } from '../domain/futsalEngine';
import { CrestLogo } from './CrestLogo';

export type AuthMode = 'login_pelanggan' | 'register_pelanggan' | 'login_admin';

interface AuthPortalViewProps {
  mode: AuthMode;
  onChangeMode: (mode: AuthMode) => void;
  onBackHome: () => void;
  onLoginPelanggan: (username: string, password: string, remember: boolean) => void;
  onRegisterPelanggan: (input: {
    nama: string;
    username: string;
    email: string;
    noHp: string;
    password: string;
    confirmPassword: string;
  }) => void;
  onLoginAdmin: (username: string, password: string, remember: boolean) => void;
}

export function AuthPortalView({
  mode,
  onChangeMode,
  onBackHome,
  onLoginPelanggan,
  onRegisterPelanggan,
  onLoginAdmin,
}: AuthPortalViewProps) {
  // Pelanggan Login State
  const [pelUsername, setPelUsername] = useState('');
  const [pelPassword, setPelPassword] = useState('');
  const [pelRemember, setPelRemember] = useState(false);
  const [showPelPass, setShowPelPass] = useState(false);

  // Register State
  const [regNama, setRegNama] = useState('');
  const [regUsername, setRegUsername] = useState('');
  const [regNoHp, setRegNoHp] = useState('');
  const [regEmail, setRegEmail] = useState('');
  const [regPassword, setRegPassword] = useState('');
  const [regConfirm, setRegConfirm] = useState('');
  const [showRegPass, setShowRegPass] = useState(false);
  const [showRegConfirm, setShowRegConfirm] = useState(false);

  // Admin Login State
  const [adminUsername, setAdminUsername] = useState('');
  const [adminPassword, setAdminPassword] = useState('');
  const [adminRemember, setAdminRemember] = useState(false);
  const [showAdminPass, setShowAdminPass] = useState(false);

  const strength = evaluatePasswordStrength(regPassword);

  const handleSubmitPelanggan = (e: FormEvent) => {
    e.preventDefault();
    onLoginPelanggan(pelUsername, pelPassword, pelRemember);
  };

  const handleSubmitRegister = (e: FormEvent) => {
    e.preventDefault();
    onRegisterPelanggan({
      nama: regNama,
      username: regUsername,
      email: regEmail,
      noHp: regNoHp,
      password: regPassword,
      confirmPassword: regConfirm,
    });
  };

  const handleSubmitAdmin = (e: FormEvent) => {
    e.preventDefault();
    onLoginAdmin(adminUsername, adminPassword, adminRemember);
  };

  return (
    <section className="min-h-[calc(100vh-5rem)] flex flex-col lg:flex-row">
      {/* Left 45% Stadium Backdrop */}
      <aside
        className="lg:w-[45%] text-white relative overflow-hidden flex flex-col justify-between p-6 sm:p-10 lg:p-12"
        style={{
          backgroundImage:
            'radial-gradient(circle at 80% 18%, rgba(242, 214, 36, 0.14), transparent 44%), radial-gradient(circle at 18% 82%, rgba(20, 107, 58, 0.45), transparent 50%), linear-gradient(155deg, #082E19 0%, #0B0F0D 62%, #082E19 100%)',
        }}
      >
        <svg
          className="absolute inset-0 w-full h-full opacity-15 pointer-events-none"
          viewBox="0 0 600 800"
          fill="none"
          preserveAspectRatio="xMidYMid slice"
          aria-hidden="true"
        >
          <rect x="32" y="32" width="536" height="736" rx="12" stroke="#FFFFFF" strokeWidth="2" />
          <line x1="32" y1="400" x2="568" y2="400" stroke="#FFFFFF" strokeWidth="2" />
          <circle cx="300" cy="400" r="88" stroke="#F2D624" strokeWidth="2" />
          <circle cx="300" cy="400" r="6" fill="#F2D624" />
          <path d="M180 32 V120 A120 120 0 0 0 420 120 V32" stroke="#FFFFFF" strokeWidth="2" />
          <path d="M180 768 V680 A120 120 0 0 1 420 680 V768" stroke="#FFFFFF" strokeWidth="2" />
        </svg>

        <div className="relative z-10 flex items-center justify-between gap-4">
          <div className="flex items-center gap-3.5">
            <div className="w-12 h-12 shrink-0">
              <CrestLogo />
            </div>
            <div>
              <span className="block font-extrabold text-base sm:text-lg tracking-tight text-white">
                FUTSAL UIN RADEN INTAN
              </span>
              <span className="block text-xs font-medium text-[#F2D624]">
                Sport Center Kampus Sukarame
              </span>
            </div>
          </div>
          <button
            type="button"
            onClick={onBackHome}
            className="text-xs font-semibold text-slate-300 hover:text-white transition-colors whitespace-nowrap inline-flex items-center gap-1.5"
          >
            <ArrowLeft className="w-3.5 h-3.5" />
            <span>Beranda</span>
          </button>
        </div>

        <div className="relative z-10 my-10 lg:my-0 space-y-6 max-w-md">
          <p className="text-xs font-bold uppercase tracking-wider text-[#F2D624]">
            Portal Resmi · UIN Raden Intan Lampung
          </p>
          <h1 className="text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight [text-wrap:balance]">
            Masuk ke Sistem Reservasi &amp; Arena Kampus
          </h1>
          <p className="text-sm sm:text-base text-slate-300 leading-relaxed">
            Kelola pemesanan jadwal lapangan Vinyl Pro dan Sintetis Arena, unduh E-Ticket QR pertandingan, serta pantau operasional arena secara terpadu.
          </p>

          <div className="space-y-3.5 pt-3 border-t border-white/15">
            <div className="flex items-start gap-3">
              <div className="w-8 h-8 rounded-lg bg-white/10 text-[#F2D624] flex items-center justify-center shrink-0">
                <CalendarCheck className="w-4 h-4" />
              </div>
              <div>
                <p className="text-sm font-bold text-white">Validasi Jadwal Anti-Bentrok</p>
                <p className="text-xs text-slate-300">
                  Ketersediaan slot jam lapangan terverifikasi langsung di database.
                </p>
              </div>
            </div>
            <div className="flex items-start gap-3">
              <div className="w-8 h-8 rounded-lg bg-white/10 text-[#F2D624] flex items-center justify-center shrink-0">
                <QrCode className="w-4 h-4" />
              </div>
              <div>
                <p className="text-sm font-bold text-white">E-Ticket QR &amp; Riwayat Sewa</p>
                <p className="text-xs text-slate-300">
                  Check-in cepat di lokasi lapangan tanpa perlu antre di loket.
                </p>
              </div>
            </div>
            <div className="flex items-start gap-3">
              <div className="w-8 h-8 rounded-lg bg-white/10 text-[#F2D624] flex items-center justify-center shrink-0">
                <ShieldCheck className="w-4 h-4" />
              </div>
              <div>
                <p className="text-sm font-bold text-white">Kontrol Akses Berbasis Peran</p>
                <p className="text-xs text-slate-300">
                  Pemisahan aman antara portal Pelanggan dan Administrator Arena.
                </p>
              </div>
            </div>
          </div>
        </div>

        <div className="relative z-10 pt-5 border-t border-white/15 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-300">
          <span>&copy; 2026 Futsal UIN Raden Intan Lampung</span>
          <span className="inline-flex items-center gap-1.5 font-medium text-emerald-300">
            <Database className="w-3.5 h-3.5" />
            <span>Database: Neon PostgreSQL Terhubung</span>
          </span>
        </div>
      </aside>

      {/* Right 55% Form Panel */}
      <div className="lg:w-[55%] flex flex-col justify-center items-center p-5 sm:p-10 lg:p-14 bg-[#F6F8F7]">
        <div className="w-full max-w-lg bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
          {/* Segmented Control Mode Switcher */}
          <div
            role="tablist"
            aria-label="Pilih Portal Autentikasi"
            className="grid grid-cols-3 gap-1.5 p-1.5 bg-slate-100 rounded-2xl border border-slate-200/70"
          >
            <button
              type="button"
              role="tab"
              aria-selected={mode === 'login_pelanggan'}
              onClick={() => onChangeMode('login_pelanggan')}
              className={`py-2.5 px-2.5 rounded-xl text-xs sm:text-sm text-center transition-all whitespace-nowrap ${
                mode === 'login_pelanggan'
                  ? 'bg-[#146B3A] text-white font-bold shadow-sm'
                  : 'font-semibold text-slate-600 hover:text-[#0B0F0D]'
              }`}
            >
              Sign In Pelanggan
            </button>
            <button
              type="button"
              role="tab"
              aria-selected={mode === 'register_pelanggan'}
              onClick={() => onChangeMode('register_pelanggan')}
              className={`py-2.5 px-2.5 rounded-xl text-xs sm:text-sm text-center transition-all whitespace-nowrap ${
                mode === 'register_pelanggan'
                  ? 'bg-[#146B3A] text-white font-bold shadow-sm'
                  : 'font-semibold text-slate-600 hover:text-[#0B0F0D]'
              }`}
            >
              Daftar Pelanggan
            </button>
            <button
              type="button"
              role="tab"
              aria-selected={mode === 'login_admin'}
              onClick={() => onChangeMode('login_admin')}
              className={`py-2.5 px-2.5 rounded-xl text-xs sm:text-sm text-center transition-all whitespace-nowrap ${
                mode === 'login_admin'
                  ? 'bg-[#0B0F0D] text-[#F2D624] font-bold shadow-sm'
                  : 'font-semibold text-slate-600 hover:text-[#0B0F0D]'
              }`}
            >
              Login Admin
            </button>
          </div>

          {/* 1. Sign In Pelanggan */}
          {mode === 'login_pelanggan' && (
            <div className="space-y-6">
              <div className="space-y-1.5">
                <p className="text-xs font-bold text-[#146B3A]">Portal Pelanggan &amp; Mahasiswa</p>
                <h2 className="text-2xl font-extrabold text-[#0B0F0D] tracking-tight">
                  Masuk ke Akun Pelanggan
                </h2>
                <p className="text-sm text-slate-600">
                  Masukkan username dan kata sandi Anda untuk memesan lapangan atau melihat E-Ticket QR.
                </p>
              </div>

              <form onSubmit={handleSubmitPelanggan} className="space-y-4">
                <div>
                  <label
                    htmlFor="login-pelanggan-username"
                    className="block text-xs font-bold text-slate-700 mb-1.5"
                  >
                    Username
                  </label>
                  <div className="relative">
                    <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                      <User className="w-4 h-4" />
                    </span>
                    <input
                      id="login-pelanggan-username"
                      type="text"
                      required
                      value={pelUsername}
                      onChange={(e) => setPelUsername(e.target.value)}
                      placeholder="Contoh: sohib_futsal"
                      className="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#146B3A] focus:border-[#146B3A]"
                    />
                  </div>
                </div>

                <div>
                  <label
                    htmlFor="login-pelanggan-password"
                    className="block text-xs font-bold text-slate-700 mb-1.5"
                  >
                    Kata Sandi
                  </label>
                  <div className="relative">
                    <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                      <Lock className="w-4 h-4" />
                    </span>
                    <input
                      id="login-pelanggan-password"
                      type={showPelPass ? 'text' : 'password'}
                      required
                      value={pelPassword}
                      onChange={(e) => setPelPassword(e.target.value)}
                      placeholder="Masukkan kata sandi"
                      className="w-full pl-10 pr-11 py-3 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#146B3A] focus:border-[#146B3A]"
                    />
                    <button
                      type="button"
                      onClick={() => setShowPelPass((v) => !v)}
                      aria-label="Tampilkan atau sembunyikan kata sandi"
                      className="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#0B0F0D]"
                    >
                      {showPelPass ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                    </button>
                  </div>
                </div>

                <div className="flex items-center justify-between gap-4 pt-1">
                  <label className="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
                    <input
                      type="checkbox"
                      checked={pelRemember}
                      onChange={(e) => setPelRemember(e.target.checked)}
                      className="w-4 h-4 rounded border-slate-300 text-[#146B3A] focus:ring-[#146B3A]"
                    />
                    <span>Ingat Saya di perangkat ini</span>
                  </label>
                  <button
                    type="button"
                    onClick={() => onChangeMode('register_pelanggan')}
                    className="text-xs font-bold text-[#146B3A] hover:underline whitespace-nowrap"
                  >
                    Belum punya akun? Daftar
                  </button>
                </div>

                <button
                  type="submit"
                  className="w-full py-3.5 px-5 rounded-xl bg-[#146B3A] hover:bg-[#0D4A28] text-white font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-sm"
                >
                  <span>Masuk ke Portal Pelanggan</span>
                  <ArrowRight className="w-4 h-4" />
                </button>
              </form>

              <div className="pt-4 border-t border-slate-200 space-y-2.5">
                <p className="text-xs text-slate-500">Ingin mencoba langsung tanpa mendaftar?</p>
                <button
                  type="button"
                  onClick={() => {
                    setPelUsername('sohib_futsal');
                    setPelPassword('Pelanggan2026!');
                  }}
                  className="w-full py-2.5 px-4 rounded-xl border border-[#146B3A]/35 bg-[#EAF6EF]/70 hover:bg-[#EAF6EF] text-[#146B3A] text-xs font-bold transition-colors flex items-center justify-center gap-2"
                >
                  <Sparkles className="w-3.5 h-3.5" />
                  <span>Isi Akun Demo Pelanggan (@sohib_futsal)</span>
                </button>
              </div>
            </div>
          )}

          {/* 2. Daftar Pelanggan Baru */}
          {mode === 'register_pelanggan' && (
            <div className="space-y-5">
              <div className="space-y-1.5">
                <p className="text-xs font-bold text-[#146B3A]">Registrasi Pelanggan Baru</p>
                <h2 className="text-2xl font-extrabold text-[#0B0F0D] tracking-tight">
                  Buat Akun Futsal UIN
                </h2>
                <p className="text-sm text-slate-600">
                  Daftar satu kali untuk menyimpan riwayat sewa, E-Ticket QR, dan profil tim Anda.
                </p>
              </div>

              <form onSubmit={handleSubmitRegister} className="space-y-3.5">
                <div>
                  <label htmlFor="reg-nama" className="block text-xs font-bold text-slate-700 mb-1">
                    Nama Lengkap
                  </label>
                  <div className="relative">
                    <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                      <BadgeCheck className="w-4 h-4" />
                    </span>
                    <input
                      id="reg-nama"
                      type="text"
                      required
                      minLength={3}
                      value={regNama}
                      onChange={(e) => setRegNama(e.target.value)}
                      placeholder="Contoh: Fajar Pratama"
                      className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
                    />
                  </div>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                  <div>
                    <label
                      htmlFor="reg-username"
                      className="block text-xs font-bold text-slate-700 mb-1"
                    >
                      Username
                    </label>
                    <div className="relative">
                      <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <AtSign className="w-4 h-4" />
                      </span>
                      <input
                        id="reg-username"
                        type="text"
                        required
                        value={regUsername}
                        onChange={(e) => setRegUsername(e.target.value)}
                        placeholder="fajar_uin"
                        className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
                      />
                    </div>
                  </div>
                  <div>
                    <label
                      htmlFor="reg-nohp"
                      className="block text-xs font-bold text-slate-700 mb-1"
                    >
                      Nomor WhatsApp
                    </label>
                    <div className="relative">
                      <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <Phone className="w-4 h-4" />
                      </span>
                      <input
                        id="reg-nohp"
                        type="text"
                        required
                        value={regNoHp}
                        onChange={(e) => setRegNoHp(e.target.value)}
                        placeholder="0812-3456-7890"
                        className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
                      />
                    </div>
                  </div>
                </div>

                <div>
                  <label htmlFor="reg-email" className="block text-xs font-bold text-slate-700 mb-1">
                    Email Aktif
                  </label>
                  <div className="relative">
                    <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                      <Mail className="w-4 h-4" />
                    </span>
                    <input
                      id="reg-email"
                      type="email"
                      required
                      value={regEmail}
                      onChange={(e) => setRegEmail(e.target.value)}
                      placeholder="nama@radenintan.ac.id"
                      className="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
                    />
                  </div>
                </div>

                <div>
                  <label
                    htmlFor="reg-password"
                    className="block text-xs font-bold text-slate-700 mb-1"
                  >
                    Kata Sandi (Min. 8 Karakter)
                  </label>
                  <div className="relative">
                    <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                      <Lock className="w-4 h-4" />
                    </span>
                    <input
                      id="reg-password"
                      type={showRegPass ? 'text' : 'password'}
                      required
                      minLength={8}
                      value={regPassword}
                      onChange={(e) => setRegPassword(e.target.value)}
                      placeholder="Kombinasi huruf besar, kecil, & angka"
                      className="w-full pl-10 pr-11 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
                    />
                    <button
                      type="button"
                      onClick={() => setShowRegPass((v) => !v)}
                      aria-label="Tampilkan atau sembunyikan kata sandi pendaftaran"
                      className="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#0B0F0D]"
                    >
                      {showRegPass ? <EyeOff className="w-4 h-4" /> : <Eye className="w-4 h-4" />}
                    </button>
                  </div>
                  <div className="mt-2 space-y-1">
                    <div className="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                      <div
                        data-testid="password-strength-bar"
                        className={`h-full transition-all duration-200 ${strength.widthClass}`}
                      />
                    </div>
                    <p
                      data-testid="password-strength-text"
                      className={`text-[11px] ${strength.colorClass}`}
                    >
                      {strength.label}
                    </p>
                  </div>
                </div>

                <div>
                  <label
                    htmlFor="reg-confirm"
                    className="block text-xs font-bold text-slate-700 mb-1"
                  >
                    Konfirmasi Kata Sandi
                  </label>
                  <div className="relative">
                    <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                      <ShieldCheck className="w-4 h-4" />
                    </span>
                    <input
                      id="reg-confirm"
                      type={showRegConfirm ? 'text' : 'password'}
                      required
                      minLength={8}
                      value={regConfirm}
                      onChange={(e) => setRegConfirm(e.target.value)}
                      placeholder="Ulangi kata sandi"
                      className="w-full pl-10 pr-11 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#146B3A]"
                    />
                    <button
                      type="button"
                      onClick={() => setShowRegConfirm((v) => !v)}
                      aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                      className="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#0B0F0D]"
                    >
                      {showRegConfirm ? (
                        <EyeOff className="w-4 h-4" />
                      ) : (
                        <Eye className="w-4 h-4" />
                      )}
                    </button>
                  </div>
                </div>

                <button
                  type="submit"
                  className="w-full py-3.5 px-5 rounded-xl bg-[#146B3A] hover:bg-[#0D4A28] text-white font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-sm"
                >
                  <span>Daftar &amp; Buat Akun Sekarang</span>
                  <UserPlus className="w-4 h-4" />
                </button>
              </form>

              <p className="text-xs text-center text-slate-500">
                Sudah memiliki akun pelanggan?{' '}
                <button
                  type="button"
                  onClick={() => onChangeMode('login_pelanggan')}
                  className="font-bold text-[#146B3A] hover:underline"
                >
                  Masuk di sini
                </button>
              </p>
            </div>
          )}

          {/* 3. Portal Login Admin */}
          {mode === 'login_admin' && (
            <div className="space-y-6">
              <div className="rounded-2xl bg-[#0B0F0D] text-white p-5 space-y-2 border border-neutral-800">
                <span className="inline-flex items-center gap-1.5 text-xs font-bold text-[#F2D624]">
                  <ShieldAlert className="w-4 h-4" />
                  <span>Akses Terbatas · Administrator Arena</span>
                </span>
                <h2 className="text-xl font-extrabold tracking-tight text-white">
                  Portal Khusus Administrator
                </h2>
                <p className="text-xs text-slate-300 leading-relaxed">
                  Khusus pengelola resmi Sport Center UIN Raden Intan. Akun pelanggan biasa akan ditolak otomatis oleh sistem.
                </p>
              </div>

              <form onSubmit={handleSubmitAdmin} className="space-y-4">
                <div>
                  <label
                    htmlFor="login-admin-username"
                    className="block text-xs font-bold text-slate-700 mb-1.5"
                  >
                    Username Administrator
                  </label>
                  <div className="relative">
                    <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                      <Shield className="w-4 h-4" />
                    </span>
                    <input
                      id="login-admin-username"
                      type="text"
                      required
                      value={adminUsername}
                      onChange={(e) => setAdminUsername(e.target.value)}
                      placeholder="Contoh: admin_uin"
                      className="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-[#0B0F0D] focus:border-[#0B0F0D]"
                    />
                  </div>
                </div>

                <div>
                  <label
                    htmlFor="login-admin-password"
                    className="block text-xs font-bold text-slate-700 mb-1.5"
                  >
                    Kata Sandi Administrator
                  </label>
                  <div className="relative">
                    <span className="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                      <KeyRound className="w-4 h-4" />
                    </span>
                    <input
                      id="login-admin-password"
                      type={showAdminPass ? 'text' : 'password'}
                      required
                      value={adminPassword}
                      onChange={(e) => setAdminPassword(e.target.value)}
                      placeholder="Masukkan kata sandi admin"
                      className="w-full pl-10 pr-11 py-3 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-[#0B0F0D] focus:border-[#0B0F0D]"
                    />
                    <button
                      type="button"
                      onClick={() => setShowAdminPass((v) => !v)}
                      aria-label="Tampilkan atau sembunyikan kata sandi admin"
                      className="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#0B0F0D]"
                    >
                      {showAdminPass ? (
                        <EyeOff className="w-4 h-4" />
                      ) : (
                        <Eye className="w-4 h-4" />
                      )}
                    </button>
                  </div>
                </div>

                <label className="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
                  <input
                    type="checkbox"
                    checked={adminRemember}
                    onChange={(e) => setAdminRemember(e.target.checked)}
                    className="w-4 h-4 rounded border-slate-300 text-[#0B0F0D] focus:ring-[#0B0F0D]"
                  />
                  <span>Pertahankan sesi administrator di perangkat ini</span>
                </label>

                <button
                  type="submit"
                  className="w-full py-3.5 px-5 rounded-xl bg-[#0B0F0D] hover:bg-neutral-800 text-[#F2D624] font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-sm"
                >
                  <span>Masuk ke Panel Administrator</span>
                  <ShieldCheck className="w-4 h-4" />
                </button>
              </form>

              <div className="pt-4 border-t border-slate-200 space-y-2.5">
                <p className="text-xs text-slate-500">Pengujian akses cepat untuk Administrator:</p>
                <button
                  type="button"
                  onClick={() => {
                    setAdminUsername('admin_uin');
                    setAdminPassword('AdminUIN2026!');
                  }}
                  className="w-full py-2.5 px-4 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-[#0B0F0D] text-xs font-bold transition-colors flex items-center justify-center gap-2"
                >
                  <Key className="w-3.5 h-3.5 text-[#146B3A]" />
                  <span>Isi Akun Demo Admin (@admin_uin)</span>
                </button>
              </div>
            </div>
          )}
        </div>
      </div>
    </section>
  );
}
