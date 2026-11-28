<?php

declare(strict_types=1);
?>
<div class="space-y-6">
    <div class="space-y-1.5">
        <p class="text-xs font-bold text-uin-green">Portal Pelanggan &amp; Mahasiswa</p>
        <h2 class="text-2xl font-extrabold text-uin-black tracking-tight">Masuk ke Akun Pelanggan</h2>
        <p class="text-sm text-slate-600">Masukkan username dan kata sandi Anda untuk memesan lapangan atau melihat E-Ticket QR.</p>
    </div>

    <form id="form-login-pelanggan" method="POST" action="/login" class="space-y-4 auth-submit-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <div>
            <label for="login-pelanggan-username" class="block text-xs font-bold text-slate-700 mb-1.5">Username</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="user" class="w-4 h-4"></i>
                </span>
                <input
                    id="login-pelanggan-username"
                    name="username"
                    type="text"
                    required
                    autocomplete="username"
                    placeholder="Contoh: sohib_futsal"
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-uin-green focus:border-uin-green transition-shadow"
                >
            </div>
        </div>

        <div>
            <label for="login-pelanggan-password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                </span>
                <input
                    id="login-pelanggan-password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="w-full pl-10 pr-11 py-3 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-uin-green focus:border-uin-green transition-shadow"
                >
                <button
                    type="button"
                    data-toggle-password="login-pelanggan-password"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-uin-black"
                >
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <div class="flex items-center justify-between gap-4 pt-1">
            <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-slate-300 text-uin-green focus:ring-uin-green">
                <span>Ingat Saya di perangkat ini</span>
            </label>
            <a href="/register" class="text-xs font-bold text-uin-green hover:underline whitespace-nowrap">Belum punya akun? Daftar</a>
        </div>

        <button
            type="submit"
            class="w-full py-3.5 px-5 rounded-xl bg-uin-green hover:bg-uin-greenDark text-white font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-sm"
        >
            <span class="btn-label">Masuk ke Portal Pelanggan</span>
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
    </form>

    <div class="pt-4 border-t border-slate-200 space-y-2.5">
        <p class="text-xs text-slate-500">Ingin mencoba langsung tanpa mendaftar?</p>
        <button
            type="button"
            onclick="fillDemoPelanggan()"
            class="w-full py-2.5 px-4 rounded-xl border border-uin-green/35 bg-uin-greenLight/70 hover:bg-uin-greenLight text-uin-green text-xs font-bold transition-colors flex items-center justify-center gap-2"
        >
            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
            <span>Isi Akun Demo Pelanggan (@sohib_futsal)</span>
        </button>
    </div>
</div>
