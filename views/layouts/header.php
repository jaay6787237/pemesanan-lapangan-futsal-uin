<?php

declare(strict_types=1);

use App\Core\SessionManager;

require_once dirname(__DIR__) . '/components/crest_logo.php';

$pageTitle = $pageTitle ?? 'FUTSAL UIN RADEN INTAN — Sistem Penyewaan Lapangan Futsal';
$activeView = $activeView ?? 'beranda';
$activeCount = $activeCount ?? 0;
$sessionAuthUser = SessionManager::getAuthUser();
$flash = $flash ?? SessionManager::consumeFlash();
$activeUser = $activeUser ?? ($sessionAuthUser ?? ['nama' => 'Sohib Maulana Jaya', 'email' => 'sohib.maulana@radenintan.ac.id', 'no_hp' => '0812-7890-4412']);
$nameParts = array_values(array_filter(explode(' ', trim((string) $activeUser['nama']))));
$shortName = implode(' ', array_slice($nameParts, 0, 2)) ?: 'Penyewa';
$initials = '';
foreach (array_slice($nameParts, 0, 2) as $part) {
    $initials .= strtoupper(substr($part, 0, 1));
}
if ($initials === '') {
    $initials = 'SM';
}
$isAuthLoggedIn = $sessionAuthUser !== null;
$authRole = (string) ($sessionAuthUser['role'] ?? '');
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
        .ticket-cutout-top, .ticket-cutout-bottom {
            position: absolute;
            left: -13px;
            width: 24px;
            height: 24px;
            border-radius: 9999px;
            background-color: #F6F8F7;
            border: 1px solid rgba(226, 232, 240, 0.9);
        }
        .ticket-cutout-top { top: -12px; }
        .ticket-cutout-bottom { bottom: -12px; }
        @keyframes shakeSlot {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-4px); }
            75% { transform: translateX(4px); }
        }
        .animate-shake { animation: shakeSlot 0.28s ease-in-out; }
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
            <div class="pointer-events-auto p-4 rounded-2xl border <?= $borderTone ?> bg-white shadow-xl flex items-start gap-3">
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

    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-3 h-20">
                <a href="/" class="flex items-center gap-3 text-left group min-w-0 shrink">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 shrink-0 transition-transform duration-300 group-hover:scale-105">
                        <?= renderCrestLogoSvg() ?>
                    </div>
                    <span class="font-extrabold text-sm sm:text-lg tracking-tight text-uin-black truncate">FUTSAL UIN RADEN INTAN</span>
                </a>

                <nav class="hidden md:flex items-center gap-1.5 bg-slate-100/90 p-1.5 rounded-full border border-slate-200/70">
                    <a href="/" class="px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap <?= $activeView === 'beranda' ? 'bg-uin-green text-white font-semibold shadow-sm' : 'font-medium text-slate-600 hover:text-uin-black' ?>">
                        Beranda
                    </a>
                    <a href="/booking" class="px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap <?= $activeView === 'booking' ? 'bg-uin-green text-white font-semibold shadow-sm' : 'font-medium text-slate-600 hover:text-uin-black' ?>">
                        Cek Jadwal &amp; Booking
                    </a>
                    <a href="/riwayat" class="px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap flex items-center gap-2 <?= $activeView === 'riwayat' ? 'bg-uin-green text-white font-semibold shadow-sm' : 'font-medium text-slate-600 hover:text-uin-black' ?>">
                        <span>Riwayat &amp; E-Ticket</span>
                        <?php if ($isAuthLoggedIn && $authRole === 'penyewa'): ?>
                            <span id="nav-badge-count" class="px-2 py-0.5 text-[11px] font-extrabold bg-uin-gold text-uin-black rounded-full leading-none tabular-nums"><?= (int) $activeCount ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= $authRole === 'admin' ? '/admin/dashboard' : '/admin/login' ?>" class="px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap flex items-center gap-1.5 <?= ($activeView === 'admin' || $activeView === 'admin_dashboard') ? 'bg-uin-black text-uin-gold font-bold shadow-sm' : 'font-medium text-slate-600 hover:text-uin-black' ?>">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        <span>Panel Admin</span>
                    </a>
                </nav>

                <div class="flex items-center gap-2 shrink-0">
                    <?php if ($isAuthLoggedIn): ?>
                        <a href="<?= $authRole === 'admin' ? '/admin/dashboard' : '/pelanggan/dashboard' ?>" class="hidden md:flex pl-2 pr-4 py-1.5 rounded-full text-xs font-bold border border-slate-200 bg-white hover:border-uin-green text-uin-black transition-all items-center gap-2.5 shadow-sm whitespace-nowrap">
                            <span class="w-7 h-7 rounded-full <?= $authRole === 'admin' ? 'bg-uin-black text-uin-gold' : 'bg-uin-green text-white' ?> text-[11px] font-extrabold flex items-center justify-center"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></span>
                            <span><?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?></span>
                        </a>
                        <a href="<?= $authRole === 'admin' ? '/admin/dashboard' : '/pelanggan/dashboard' ?>" class="md:hidden px-3 py-1.5 rounded-full text-xs font-bold <?= $authRole === 'admin' ? 'bg-uin-black text-uin-gold' : 'bg-uin-green text-white' ?> whitespace-nowrap">
                            <?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    <?php else: ?>
                        <a href="/login" class="hidden md:flex px-4 py-2.5 rounded-full text-xs font-bold bg-uin-green hover:bg-uin-greenDark text-white transition-all items-center gap-2 shadow-sm whitespace-nowrap">
                            <i data-lucide="log-in" class="w-3.5 h-3.5"></i>
                            <span>Masuk / Daftar</span>
                        </a>
                        <a href="/login" class="md:hidden px-3.5 py-2 rounded-full text-xs font-bold bg-uin-gold text-uin-black whitespace-nowrap">
                            Masuk
                        </a>
                    <?php endif; ?>

                    <button type="button" id="mobile-nav-toggle" aria-label="Menu Navigasi" aria-expanded="false" class="md:hidden p-2 rounded-xl border border-slate-200 text-uin-black hover:bg-slate-100">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                </div>
            </div>
        </div>

        <div id="mobile-nav-drawer" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1.5 shadow-lg">
            <a href="/" class="block px-4 py-2.5 rounded-xl text-sm <?= $activeView === 'beranda' ? 'font-semibold bg-uin-green text-white' : 'font-medium text-slate-700 hover:bg-slate-100' ?>">
                Beranda
            </a>
            <a href="/booking" class="block px-4 py-2.5 rounded-xl text-sm <?= $activeView === 'booking' ? 'font-semibold bg-uin-green text-white' : 'font-medium text-slate-700 hover:bg-slate-100' ?>">
                Cek Jadwal &amp; Booking
            </a>
            <a href="/riwayat" class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm <?= $activeView === 'riwayat' ? 'font-semibold bg-uin-green text-white' : 'font-medium text-slate-700 hover:bg-slate-100' ?>">
                <span>Riwayat &amp; E-Ticket</span>
                <?php if ($isAuthLoggedIn && $authRole === 'penyewa'): ?>
                    <span class="px-2 py-0.5 text-xs font-bold bg-uin-gold text-uin-black rounded-full tabular-nums"><?= (int) $activeCount ?></span>
                <?php endif; ?>
            </a>
            <div class="pt-2 border-t border-slate-100 flex gap-2">
                <a href="<?= $authRole === 'admin' ? '/admin/dashboard' : '/admin/login' ?>" class="flex-1 py-2.5 px-3 rounded-xl text-xs font-bold bg-uin-black text-uin-gold text-center">
                    Panel Admin
                </a>
                <a href="<?= $isAuthLoggedIn ? ($authRole === 'admin' ? '/admin/dashboard' : '/pelanggan/dashboard') : '/login' ?>" class="flex-1 py-2.5 px-3 rounded-xl text-xs font-semibold border border-uin-green text-uin-green text-center">
                    <?= $isAuthLoggedIn ? 'Dashboard Saya' : 'Masuk / Daftar' ?>
                </a>
            </div>
        </div>
    </header>
    <main class="flex-grow">
