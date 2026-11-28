<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/components/crest_logo.php';

$pageTitle = $pageTitle ?? 'Portal Autentikasi — FUTSAL UIN RADEN INTAN';
$activeAuthMode = $activeAuthMode ?? 'login_pelanggan';
$csrfToken = $csrfToken ?? '';
$flash = $flash ?? null;
$dbStatusLabel = $dbStatusLabel ?? 'Database: Neon PostgreSQL Terhubung';
$isNeonLive = $isNeonLive ?? false;
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        display: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        uin: {
                            green: '#146B3A',
                            greenDark: '#0D4A28',
                            greenDeep: '#082E19',
                            greenLight: '#EAF6EF',
                            gold: '#F2D624',
                            goldHover: '#E0C312',
                            black: '#0B0F0D',
                            slate: '#F6F8F7'
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F6F8F7;
            color: #0B0F0D;
        }
        .court-lines-bg {
            background-image:
                radial-gradient(circle at 80% 18%, rgba(242, 214, 36, 0.14), transparent 44%),
                radial-gradient(circle at 18% 82%, rgba(20, 107, 58, 0.45), transparent 50%),
                linear-gradient(155deg, #082E19 0%, #0B0F0D 62%, #082E19 100%);
        }
        @keyframes slideInToast {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .toast-enter {
            animation: slideInToast 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-uin-gold selection:text-uin-black">
    <div id="toast-container" aria-live="polite" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0">
        <?php if (is_array($flash)): ?>
            <?php
            $flashType = (string) ($flash['type'] ?? 'success');
            $borderTone = $flashType === 'error' ? 'border-red-300' : ($flashType === 'warning' ? 'border-amber-300' : 'border-emerald-300');
            $iconBg = $flashType === 'error' ? 'bg-red-100 text-red-600' : ($flashType === 'warning' ? 'bg-amber-100 text-amber-700' : 'bg-uin-greenLight text-uin-green');
            $iconName = $flashType === 'error' ? 'alert-octagon' : ($flashType === 'warning' ? 'alert-triangle' : 'check-circle-2');
            ?>
            <div class="toast-enter pointer-events-auto p-4 rounded-2xl border <?= $borderTone ?> bg-white shadow-xl flex items-start gap-3">
                <div class="w-8 h-8 rounded-xl <?= $iconBg ?> flex items-center justify-center shrink-0">
                    <i data-lucide="<?= $iconName ?>" class="w-4 h-4"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-extrabold text-uin-black"><?= htmlspecialchars((string) ($flash['title'] ?? 'Informasi'), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="text-xs text-slate-600 mt-0.5 leading-relaxed"><?= htmlspecialchars((string) ($flash['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="flex-grow flex flex-col lg:flex-row min-h-screen">
        <!-- Left Panel (45% Desktop): Deep Emerald & Pitch-Black Stadium Backdrop -->
        <aside class="lg:w-[45%] court-lines-bg text-white relative overflow-hidden flex flex-col justify-between p-6 sm:p-10 lg:p-12">
            <!-- Architectural Court Lines SVG -->
            <svg class="absolute inset-0 w-full h-full opacity-15 pointer-events-none" viewBox="0 0 600 800" fill="none" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <rect x="32" y="32" width="536" height="736" rx="12" stroke="#FFFFFF" stroke-width="2"/>
                <line x1="32" y1="400" x2="568" y2="400" stroke="#FFFFFF" stroke-width="2"/>
                <circle cx="300" cy="400" r="88" stroke="#F2D624" stroke-width="2"/>
                <circle cx="300" cy="400" r="6" fill="#F2D624"/>
                <path d="M180 32 V120 A120 120 0 0 0 420 120 V32" stroke="#FFFFFF" stroke-width="2"/>
                <path d="M180 768 V680 A120 120 0 0 1 420 680 V768" stroke="#FFFFFF" stroke-width="2"/>
            </svg>

            <div class="relative z-10 flex items-center justify-between gap-4">
                <a href="/" class="flex items-center gap-3.5 group">
                    <div class="w-12 h-12 shrink-0 transition-transform duration-300 group-hover:scale-105">
                        <?= renderCrestLogoSvg() ?>
                    </div>
                    <div>
                        <span class="block font-extrabold text-base sm:text-lg tracking-tight text-white">FUTSAL UIN RADEN INTAN</span>
                        <span class="block text-xs font-medium text-uin-gold">Sport Center Kampus Sukarame</span>
                    </div>
                </a>
                <a href="/" class="text-xs font-semibold text-slate-300 hover:text-white transition-colors whitespace-nowrap flex items-center gap-1.5">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Beranda</span>
                </a>
            </div>

            <div class="relative z-10 my-10 lg:my-0 space-y-6 max-w-md">
                <p class="text-xs font-bold uppercase tracking-wider text-uin-gold">
                    Portal Resmi · UIN Raden Intan Lampung
                </p>
                <h1 class="text-3xl sm:text-4xl font-extrabold leading-tight tracking-tight" style="text-wrap: balance;">
                    Masuk ke Sistem Reservasi &amp; Arena Kampus
                </h1>
                <p class="text-sm sm:text-base text-slate-300 leading-relaxed">
                    Kelola pemesanan jadwal lapangan Vinyl Pro dan Sintetis Arena, unduh E-Ticket QR pertandingan, serta pantau operasional arena secara terpadu.
                </p>

                <div class="space-y-3.5 pt-2 border-t border-white/15">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/10 text-uin-gold flex items-center justify-center shrink-0">
                            <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white">Validasi Jadwal Anti-Bentrok</p>
                            <p class="text-xs text-slate-300">Ketersediaan slot jam lapangan terverifikasi langsung di database.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/10 text-uin-gold flex items-center justify-center shrink-0">
                            <i data-lucide="qr-code" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white">E-Ticket QR &amp; Riwayat Sewa</p>
                            <p class="text-xs text-slate-300">Check-in cepat di lokasi lapangan tanpa perlu antre di loket.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-white/10 text-uin-gold flex items-center justify-center shrink-0">
                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white">Kontrol Akses Berbasis Peran</p>
                            <p class="text-xs text-slate-300">Pemisahan aman antara portal Pelanggan dan Administrator Arena.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="relative z-10 pt-6 border-t border-white/15 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-300">
                <span>&copy; 2026 Futsal UIN Raden Intan Lampung</span>
                <span id="neon-db-status-badge" class="inline-flex items-center gap-1.5 font-medium <?= $isNeonLive ? 'text-emerald-300' : 'text-amber-300' ?>">
                    <i data-lucide="database" class="w-3.5 h-3.5"></i>
                    <span><?= htmlspecialchars($dbStatusLabel, ENT_QUOTES, 'UTF-8') ?></span>
                </span>
            </div>
        </aside>

        <!-- Right Panel (55% Desktop): Crisp Auth Card & Mode Switcher -->
        <main class="lg:w-[55%] flex flex-col justify-center items-center p-5 sm:p-10 lg:p-14 bg-uin-slate">
            <div class="w-full max-w-lg bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                <!-- Mode Switcher Segmented Control -->
                <div role="tablist" aria-label="Pilih Portal Autentikasi" class="grid grid-cols-3 gap-1.5 p-1.5 bg-slate-100 rounded-2xl border border-slate-200/70">
                    <a href="/login"
                       class="py-2.5 px-3 rounded-xl text-xs sm:text-sm text-center transition-all whitespace-nowrap <?= $activeAuthMode === 'login_pelanggan' ? 'bg-uin-green text-white font-bold shadow-sm' : 'font-semibold text-slate-600 hover:text-uin-black' ?>">
                        Sign In Pelanggan
                    </a>
                    <a href="/register"
                       class="py-2.5 px-3 rounded-xl text-xs sm:text-sm text-center transition-all whitespace-nowrap <?= $activeAuthMode === 'register_pelanggan' ? 'bg-uin-green text-white font-bold shadow-sm' : 'font-semibold text-slate-600 hover:text-uin-black' ?>">
                        Daftar Pelanggan
                    </a>
                    <a href="/admin/login"
                       class="py-2.5 px-3 rounded-xl text-xs sm:text-sm text-center transition-all whitespace-nowrap <?= $activeAuthMode === 'login_admin' ? 'bg-uin-black text-uin-gold font-bold shadow-sm' : 'font-semibold text-slate-600 hover:text-uin-black' ?>">
                        Login Admin
                    </a>
                </div>

                <?php
                if ($activeAuthMode === 'register_pelanggan') {
                    require dirname(__DIR__) . '/auth/register_pelanggan.php';
                } elseif ($activeAuthMode === 'login_admin') {
                    require dirname(__DIR__) . '/auth/login_admin.php';
                } else {
                    require dirname(__DIR__) . '/auth/login_pelanggan.php';
                }
                ?>
            </div>
        </main>
    </div>

    <script src="/assets/js/auth.js"></script>
    <script>
        if (window.lucide) {
            window.lucide.createIcons();
        }
    </script>
</body>
</html>
