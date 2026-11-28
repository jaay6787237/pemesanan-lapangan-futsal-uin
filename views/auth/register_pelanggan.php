<?php

declare(strict_types=1);
?>
<div class="space-y-5">
    <div class="space-y-1.5">
        <p class="text-xs font-bold text-uin-green">Registrasi Pelanggan Baru</p>
        <h2 class="text-2xl font-extrabold text-uin-black tracking-tight">Buat Akun Futsal UIN</h2>
        <p class="text-sm text-slate-600">Daftar satu kali untuk menyimpan riwayat sewa, E-Ticket QR, dan profil tim Anda.</p>
    </div>

    <form id="form-register-pelanggan" method="POST" action="/register" class="space-y-3.5 auth-submit-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <div>
            <label for="reg-nama" class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="badge-check" class="w-4 h-4"></i>
                </span>
                <input
                    id="reg-nama"
                    name="nama"
                    type="text"
                    required
                    minlength="3"
                    placeholder="Contoh: Fajar Pratama"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-uin-green focus:border-uin-green"
                >
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
            <div>
                <label for="reg-username" class="block text-xs font-bold text-slate-700 mb-1">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <i data-lucide="at-sign" class="w-4 h-4"></i>
                    </span>
                    <input
                        id="reg-username"
                        name="username"
                        type="text"
                        required
                        pattern="[A-Za-z0-9_]{4,30}"
                        placeholder="Masukkan username"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-uin-green focus:border-uin-green"
                    >
                </div>
            </div>
            <div>
                <label for="reg-nohp" class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                    </span>
                    <input
                        id="reg-nohp"
                        name="no_hp"
                        type="text"
                        required
                        placeholder="0812-3456-7890"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-uin-green focus:border-uin-green"
                    >
                </div>
            </div>
        </div>

        <div>
            <label for="reg-email" class="block text-xs font-bold text-slate-700 mb-1">Email Aktif</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="mail" class="w-4 h-4"></i>
                </span>
                <input
                    id="reg-email"
                    name="email"
                    type="email"
                    required
                    placeholder="nama@radenintan.ac.id"
                    class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-uin-green focus:border-uin-green"
                >
            </div>
        </div>

        <div>
            <label for="reg-password" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi (Min. 8 Karakter)</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                </span>
                <input
                    id="reg-password"
                    name="password"
                    type="password"
                    required
                    minlength="8"
                    placeholder="Kombinasi huruf besar, kecil, & angka"
                    class="w-full pl-10 pr-11 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-uin-green focus:border-uin-green"
                >
                <button
                    type="button"
                    data-toggle-password="reg-password"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-uin-black"
                >
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
            <!-- Live Password Strength Meter -->
            <div class="mt-2 space-y-1">
                <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden">
                    <div id="reg-strength-bar" class="h-full w-0 bg-slate-300 transition-all duration-200"></div>
                </div>
                <p id="reg-strength-text" class="text-[11px] font-medium text-slate-500">Kekuatan kata sandi: Belum diisi</p>
            </div>
        </div>

        <div>
            <label for="reg-confirm" class="block text-xs font-bold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="shield-check" class="w-4 h-4"></i>
                </span>
                <input
                    id="reg-confirm"
                    name="confirm_password"
                    type="password"
                    required
                    minlength="8"
                    placeholder="Ulangi kata sandi"
                    class="w-full pl-10 pr-11 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-uin-green focus:border-uin-green"
                >
                <button
                    type="button"
                    data-toggle-password="reg-confirm"
                    aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-uin-black"
                >
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <button
            type="submit"
            class="w-full py-3.5 px-5 rounded-xl bg-uin-green hover:bg-uin-greenDark text-white font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-sm"
        >
            <span class="btn-label">Daftar &amp; Buat Akun Sekarang</span>
            <i data-lucide="user-plus" class="w-4 h-4"></i>
        </button>
    </form>

    <p class="text-xs text-center text-slate-500">
        Sudah memiliki akun pelanggan? <a href="/login" class="font-bold text-uin-green hover:underline">Masuk di sini</a>
    </p>
</div>
