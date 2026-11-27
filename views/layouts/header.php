<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/components/crest_logo.php';

$pageTitle = $pageTitle ?? 'FUTSAL UIN RADEN INTAN — Sistem Penyewaan Lapangan Futsal';
$activeView = $activeView ?? 'beranda';
$activeCount = $activeCount ?? 0;
$activeUser = $activeUser ?? ['nama' => 'Sohib Maulana Jaya', 'email' => 'sohib.maulana@radenintan.ac.id', 'no_hp' => '0812-7890-4412'];
$nameParts = array_values(array_filter(explode(' ', trim((string) $activeUser['nama']))));
$shortName = implode(' ', array_slice($nameParts, 0, 2)) ?: 'Penyewa';
$initials = '';
foreach (array_slice($nameParts, 0, 2) as $part) {
    $initials .= strtoupper(substr($part, 0, 1));
}
if ($initials === '') {
    $initials = 'SM';
}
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
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2.5 max-w-sm w-full pointer-events-none px-4 sm:px-0"></div>

    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <a href="/" class="flex items-center gap-3.5 text-left group">
                    <div class="w-11 h-11 sm:w-12 sm:h-12 shrink-0 transition-transform duration-300 group-hover:scale-105">
                        <?= renderCrestLogoSvg() ?>
                    </div>
                    <div class="border-l border-slate-200 pl-3.5">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold text-base sm:text-lg tracking-tight text-uin-black leading-none">FUTSAL</span>
                            <span class="px-2 py-0.5 text-[10px] font-extrabold uppercase tracking-wider bg-uin-gold/90 text-uin-black rounded-md">Official</span>
                        </div>
                        <p class="text-[11px] sm:text-xs font-bold text-uin-green tracking-wider uppercase mt-1">UIN Raden Intan</p>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-1.5 bg-slate-100/90 p-1.5 rounded-full border border-slate-200/70">
                    <a href="/" class="px-5 py-2 rounded-full text-sm transition-all whitespace-nowrap <?= $activeView === 'beranda' ? 'bg-uin-green text-white font-semibold shadow-sm' : 'font-medium text-slate-600 hover:text-uin-black' ?>">
                        Beranda
                    </a>
                    <a href="/booking" class="px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap <?= $activeView === 'booking' ? 'bg-uin-green text-white font-semibold shadow-sm' : 'font-medium text-slate-600 hover:text-uin-black' ?>">
                        Cek Jadwal &amp; Booking
                    </a>
                    <a href="/riwayat" class="px-4 py-2 rounded-full text-sm transition-all whitespace-nowrap flex items-center gap-2 <?= $activeView === 'riwayat' ? 'bg-uin-green text-white font-semibold shadow-sm' : 'font-medium text-slate-600 hover:text-uin-black' ?>">
                        <span>Riwayat &amp; E-Ticket</span>
                        <span id="nav-badge-count" class="px-2 py-0.5 text-[11px] font-extrabold bg-uin-gold text-uin-black rounded-full leading-none tabular-nums"><?= (int) $activeCount ?></span>
                    </a>
                </nav>

                <div class="hidden md:flex items-center gap-2.5">
                    <a href="/admin" class="px-4 py-2.5 rounded-full text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm whitespace-nowrap <?= $activeView === 'admin' ? 'bg-uin-gold text-uin-black' : 'bg-uin-black text-uin-gold hover:bg-neutral-800' ?>">
                        <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                        <span>Panel Admin</span>
                    </a>
                    <button type="button" onclick="openAuthModal()" class="pl-2 pr-4 py-1.5 rounded-full text-xs font-bold border border-slate-200 bg-white hover:border-uin-green text-uin-black transition-all flex items-center gap-2.5 shadow-sm whitespace-nowrap">
                        <span class="w-7 h-7 rounded-full bg-uin-green text-white text-[11px] font-extrabold flex items-center justify-center"><?= htmlspecialchars($initials, ENT_QUOTES, 'UTF-8') ?></span>
                        <span><?= htmlspecialchars($shortName, ENT_QUOTES, 'UTF-8') ?></span>
                    </button>
                </div>
            </div>
        </div>
    </header>
    <main class="flex-grow">
