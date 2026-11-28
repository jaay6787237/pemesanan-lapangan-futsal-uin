<?php

declare(strict_types=1);
?>
<div class="space-y-6">
    <!-- Pitch Black & Gold Security Header -->
    <div class="rounded-2xl bg-uin-black text-white p-5 space-y-2 border border-neutral-800">
        <div class="flex items-center justify-between gap-3">
            <span class="inline-flex items-center gap-1.5 text-xs font-bold text-uin-gold">
                <i data-lucide="shield-alert" class="w-4 h-4"></i>
                <span>Akses Terbatas · Administrator Arena</span>
            </span>
        </div>
        <h2 class="text-xl font-extrabold tracking-tight text-white">Portal Khusus Administrator</h2>
        <p class="text-xs text-slate-300 leading-relaxed">
            Khusus pengelola resmi Sport Center UIN Raden Intan. Akun pelanggan biasa akan ditolak otomatis oleh sistem.
        </p>
    </div>

    <form id="form-login-admin" method="POST" action="/admin/login" class="space-y-4 auth-submit-form">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>">

        <div>
            <label for="login-admin-username" class="block text-xs font-bold text-slate-700 mb-1.5">Username Administrator</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="shield" class="w-4 h-4"></i>
                </span>
                <input
                    id="login-admin-username"
                    name="username"
                    type="text"
                    required
                    autocomplete="username"
                    placeholder="Contoh: admin_uin"
                    class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm font-mono focus:outline-none focus:ring-2 focus:ring-uin-black focus:border-uin-black transition-shadow"
                >
            </div>
        </div>

        <div>
            <label for="login-admin-password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi Administrator</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                    <i data-lucide="key-round" class="w-4 h-4"></i>
                </span>
                <input
                    id="login-admin-password"
                    name="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi admin"
                    class="w-full pl-10 pr-11 py-3 rounded-xl border border-slate-200 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-uin-black focus:border-uin-black transition-shadow"
                >
                <button
                    type="button"
                    data-toggle-password="login-admin-password"
                    aria-label="Tampilkan atau sembunyikan kata sandi admin"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-uin-black"
                >
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
        </div>

        <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 cursor-pointer">
            <input type="checkbox" name="remember" value="1" class="w-4 h-4 rounded border-slate-300 text-uin-black focus:ring-uin-black">
            <span>Pertahankan sesi administrator di perangkat ini</span>
        </label>

        <button
            type="submit"
            class="w-full py-3.5 px-5 rounded-xl bg-uin-black hover:bg-neutral-800 text-uin-gold font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-sm"
        >
            <span class="btn-label">Masuk ke Panel Administrator</span>
            <i data-lucide="shield-check" class="w-4 h-4"></i>
        </button>
    </form>

    <div class="pt-4 border-t border-slate-200 space-y-2.5">
        <p class="text-xs text-slate-500">Pengujian akses cepat untuk Administrator:</p>
        <button
            type="button"
            onclick="fillDemoAdmin()"
            class="w-full py-2.5 px-4 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-uin-black text-xs font-bold transition-colors flex items-center justify-center gap-2"
        >
            <i data-lucide="key" class="w-3.5 h-3.5 text-uin-green"></i>
            <span>Isi Akun Demo Admin (@admin_uin)</span>
        </button>
    </div>
</div>
