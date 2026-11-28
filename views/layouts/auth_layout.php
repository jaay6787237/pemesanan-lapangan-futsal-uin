<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/components/crest_logo.php';

$pageTitle = $pageTitle ?? 'Portal Autentikasi — FUTSAL UIN RADEN INTAN';
$activeAuthMode = $activeAuthMode ?? 'login_pelanggan';
$csrfToken = $csrfToken ?? '';
$flash = $flash ?? null;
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

    <div class="flex-grow flex flex-col min-h-screen">
        <!-- Centered Auth Card & Mode Switcher -->
        <main class="flex-grow flex flex-col justify-center items-center p-5 sm:p-10 lg:p-14 bg-uin-slate">
            <div class="w-full max-w-lg mb-4 flex items-center justify-between">
                <a href="/" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-600 hover:text-uin-green transition-colors">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                    <span>Kembali ke Beranda</span>
                </a>
                <span class="text-xs font-extrabold tracking-tight text-uin-black">FUTSAL UIN RADEN INTAN</span>
            </div>
            <div class="w-full max-w-lg bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                <!-- Mode Switcher Segmented Control -->
                <div role="tablist" aria-label="Pilih Portal Autentikasi" class="grid grid-cols-3 gap-1 p-1.5 bg-slate-100 rounded-2xl border border-slate-200/70">
                    <a href="/login"
                       class="py-2.5 px-1.5 sm:px-3 rounded-xl text-[11px] sm:text-sm text-center leading-tight transition-all sm:whitespace-nowrap <?= $activeAuthMode === 'login_pelanggan' ? 'bg-uin-green text-white font-bold shadow-sm' : 'font-semibold text-slate-600 hover:text-uin-black' ?>">
                        Sign In Pelanggan
                    </a>
                    <a href="/register"
                       class="py-2.5 px-1.5 sm:px-3 rounded-xl text-[11px] sm:text-sm text-center leading-tight transition-all sm:whitespace-nowrap <?= $activeAuthMode === 'register_pelanggan' ? 'bg-uin-green text-white font-bold shadow-sm' : 'font-semibold text-slate-600 hover:text-uin-black' ?>">
                        Daftar Pelanggan
                    </a>
                    <a href="/admin/login"
                       class="py-2.5 px-1.5 sm:px-3 rounded-xl text-[11px] sm:text-sm text-center leading-tight transition-all sm:whitespace-nowrap <?= $activeAuthMode === 'login_admin' ? 'bg-uin-black text-uin-gold font-bold shadow-sm' : 'font-semibold text-slate-600 hover:text-uin-black' ?>">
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
