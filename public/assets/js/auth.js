/**
 * FUTSAL UIN RADEN INTAN — Client Micro-interactions for Auth Portal
 */
(function () {
    // Eye-icon password visibility toggle
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const icon = btn.querySelector('i');
            if (icon) {
                icon.setAttribute('data-lucide', isPassword ? 'eye-off' : 'eye');
                if (window.lucide) {
                    window.lucide.createIcons();
                }
            }
        });
    });

    // Live password strength meter on registration form
    const regPassword = document.getElementById('reg-password');
    const strengthBar = document.getElementById('reg-strength-bar');
    const strengthText = document.getElementById('reg-strength-text');

    if (regPassword && strengthBar && strengthText) {
        regPassword.addEventListener('input', () => {
            const val = regPassword.value || '';
            if (val.length === 0) {
                strengthBar.className = 'h-full w-0 bg-slate-300 transition-all duration-200';
                strengthText.textContent = 'Kekuatan kata sandi: Belum diisi';
                strengthText.className = 'text-[11px] font-medium text-slate-500';
                return;
            }

            let score = 0;
            if (val.length >= 8) score++;
            if (/[a-z]/.test(val) && /[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            if (score <= 1) {
                strengthBar.className = 'h-full w-1/4 bg-red-500 transition-all duration-200';
                strengthText.textContent = 'Kekuatan kata sandi: Lemah (gunakan min. 8 karakter)';
                strengthText.className = 'text-[11px] font-semibold text-red-600';
            } else if (score === 2) {
                strengthBar.className = 'h-full w-2/4 bg-amber-500 transition-all duration-200';
                strengthText.textContent = 'Kekuatan kata sandi: Cukup (tambahkan huruf besar atau angka)';
                strengthText.className = 'text-[11px] font-semibold text-amber-700';
            } else if (score === 3) {
                strengthBar.className = 'h-full w-3/4 bg-emerald-500 transition-all duration-200';
                strengthText.textContent = 'Kekuatan kata sandi: Kuat';
                strengthText.className = 'text-[11px] font-semibold text-emerald-700';
            } else {
                strengthBar.className = 'h-full w-full bg-uin-green transition-all duration-200';
                strengthText.textContent = 'Kekuatan kata sandi: Sangat Kuat';
                strengthText.className = 'text-[11px] font-bold text-uin-green';
            }
        });
    }

    // Quick-fill demo credentials
    window.fillDemoPelanggan = function () {
        const userEl = document.getElementById('login-pelanggan-username');
        const passEl = document.getElementById('login-pelanggan-password');
        if (userEl) userEl.value = 'sohib_futsal';
        if (passEl) passEl.value = 'Pelanggan2026!';
    };

    window.fillDemoAdmin = function () {
        const userEl = document.getElementById('login-admin-username');
        const passEl = document.getElementById('login-admin-password');
        if (userEl) userEl.value = 'admin_uin';
        if (passEl) passEl.value = 'AdminUIN2026!';
    };

    // Submit loading state guard
    document.querySelectorAll('.auth-submit-form').forEach((form) => {
        form.addEventListener('submit', () => {
            const btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            const label = btn.querySelector('.btn-label');
            if (label) {
                label.textContent = 'Memproses Autentikasi...';
            }
            btn.setAttribute('disabled', 'disabled');
            btn.classList.add('opacity-80', 'cursor-wait');
        });
    });
})();
