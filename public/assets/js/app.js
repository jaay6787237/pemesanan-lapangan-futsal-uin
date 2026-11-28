/**
 * FUTSAL UIN RADEN INTAN — Client Micro-interactions for PHP Views
 */
(function () {
    const root = document.getElementById('php-booking-root');

    const mobileToggle = document.getElementById('mobile-nav-toggle');
    const mobileDrawer = document.getElementById('mobile-nav-drawer');
    if (mobileToggle && mobileDrawer) {
        mobileToggle.addEventListener('click', () => {
            const isHidden = mobileDrawer.classList.toggle('hidden');
            mobileToggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    }

    window.showToast = function (title, message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const borderClass = type === 'error' ? 'border-red-500' : type === 'warning' ? 'border-amber-500' : 'border-uin-green';
        const el = document.createElement('div');
        el.className = `pointer-events-auto p-4 rounded-2xl border border-slate-200 ${borderClass} bg-white shadow-xl`;
        const titleEl = document.createElement('p');
        titleEl.className = 'text-xs font-extrabold text-uin-black';
        titleEl.textContent = String(title || '');
        const msgEl = document.createElement('p');
        msgEl.className = 'text-xs text-slate-600 mt-1';
        msgEl.textContent = String(message || '');
        el.appendChild(titleEl);
        el.appendChild(msgEl);
        container.appendChild(el);
        setTimeout(() => el.remove(), 3800);
    };

    window.openAuthModal = function () {
        document.getElementById('auth-modal')?.classList.remove('hidden');
    };

    window.closeModal = function (id) {
        document.getElementById(id)?.classList.add('hidden');
    };

    window.submitProfileForm = async function (event) {
        event.preventDefault();
        const nama = document.getElementById('auth-name-input')?.value || '';
        const email = document.getElementById('auth-email-input')?.value || '';
        const no_hp = document.getElementById('auth-phone-input')?.value || '';
        const res = await fetch('/api/profile/update', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ nama, email, no_hp })
        });
        const data = await res.json();
        if (data.ok) {
            window.location.reload();
        } else {
            window.showToast('ValidasiInputException', data.message || 'Input tidak valid', 'error');
        }
    };

    window.cancelPhpReservation = async function (kodeBooking) {
        const res = await fetch('/api/riwayat/cancel', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ kode_booking: kodeBooking })
        });
        const data = await res.json();
        if (data.ok) {
            window.location.reload();
        }
    };

    if (!root) return;

    const courts = JSON.parse(root.dataset.courts || '[]');
    const equipment = JSON.parse(root.dataset.equipment || '[]');
    let bookedSlots = JSON.parse(root.dataset.booked || '[]');
    let selectedCourtId = Number(root.dataset.selectedCourt || 1);
    let selectedDate = root.dataset.selectedDate || '2026-11-27';
    let selectedSlots = [];
    const gearQty = {};

    function formatRupiah(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    }

    function renderPhpBookingState() {
        const activeCourt = courts.find((c) => Number(c.id) === selectedCourtId) || courts[0];
        const tabsEl = document.getElementById('booking-court-tabs');
        if (tabsEl) {
            tabsEl.innerHTML = courts.map((c) => {
                const active = Number(c.id) === selectedCourtId;
                return `<button type="button" data-court="${c.id}" class="court-tab p-4 rounded-2xl border-2 text-left ${active ? 'border-uin-green bg-uin-greenLight/60' : 'border-slate-200 bg-white'}">
                    <p class="font-bold text-sm text-uin-black">${c.nama}</p>
                    <p class="text-xs font-semibold text-slate-600 mt-1">${formatRupiah(c.hargaPerJam)} / jam</p>
                </button>`;
            }).join('');
            tabsEl.querySelectorAll('.court-tab').forEach((btn) => {
                btn.addEventListener('click', async () => {
                    selectedCourtId = Number(btn.dataset.court);
                    selectedSlots = [];
                    const r = await fetch(`/api/booking/slots?lapangan=${selectedCourtId}&tanggal=${encodeURIComponent(selectedDate)}`);
                    const j = await r.json();
                    bookedSlots = j.bookedSlots || [];
                    renderPhpBookingState();
                });
            });
        }

        document.querySelectorAll('.slot-btn').forEach((btn) => {
            const slot = btn.dataset.slot;
            const isBooked = bookedSlots.includes(slot);
            const isSelected = selectedSlots.includes(slot);
            btn.className = isBooked
                ? 'slot-btn p-3 rounded-xl bg-slate-100 border border-slate-200 text-slate-400 text-left'
                : isSelected
                    ? 'slot-btn p-3 rounded-xl bg-uin-green border-2 border-uin-green text-white text-left'
                    : 'slot-btn p-3 rounded-xl bg-white border-2 border-uin-green/40 text-uin-black text-left';
            btn.onclick = () => {
                if (isBooked) {
                    btn.classList.add('animate-shake');
                    setTimeout(() => btn.classList.remove('animate-shake'), 300);
                    window.showToast('JadwalBentrokException', `Slot ${slot} sudah dipesan!`, 'error');
                    return;
                }
                const idx = selectedSlots.indexOf(slot);
                if (idx >= 0) selectedSlots.splice(idx, 1);
                else selectedSlots.push(slot);
                renderPhpBookingState();
            };
        });

        const eqEl = document.getElementById('booking-equipment-list');
        if (eqEl) {
            eqEl.innerHTML = equipment.map((item) => {
                const qty = gearQty[item.id_perlengkapan] || 0;
                return `<div class="flex items-center justify-between p-4 rounded-2xl border border-slate-200">
                    <div>
                        <p class="font-bold text-sm text-uin-black">${item.nama}</p>
                        <p class="text-xs text-uin-green font-bold">${formatRupiah(item.harga_sewa)} / ${item.satuan} (Stok: ${item.stok})</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" data-eq="${item.id_perlengkapan}" data-delta="-1" class="eq-btn w-8 h-8 rounded-lg border border-slate-300 font-bold">-</button>
                        <span class="w-6 text-center font-bold text-sm">${qty}</span>
                        <button type="button" data-eq="${item.id_perlengkapan}" data-delta="1" class="eq-btn w-8 h-8 rounded-lg bg-uin-green text-white font-bold">+</button>
                    </div>
                </div>`;
            }).join('');
            eqEl.querySelectorAll('.eq-btn').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const id = Number(btn.dataset.eq);
                    const delta = Number(btn.dataset.delta);
                    const item = equipment.find((e) => Number(e.id_perlengkapan) === id);
                    const next = (gearQty[id] || 0) + delta;
                    if (next < 0) return;
                    if (item && next > Number(item.stok)) {
                        window.showToast('StokHabisException', `Maksimal stok ${item.nama} adalah ${item.stok}.`, 'warning');
                        return;
                    }
                    gearQty[id] = next;
                    renderPhpBookingState();
                });
            });
        }

        const durasi = selectedSlots.length;
        let baseCost = 0;
        let discountAmt = 0;
        let maintenanceFee = 0;
        let courtCost = 0;
        if (activeCourt && durasi > 0) {
            baseCost = Number(activeCourt.hargaPerJam) * durasi;
            if (activeCourt.jenis === 'vinyl') {
                discountAmt = Math.round(baseCost * (Number(activeCourt.diskonPersen || 10) / 100));
                courtCost = baseCost - discountAmt;
            } else {
                maintenanceFee = Number(activeCourt.biayaPerawatan || 15000);
                courtCost = baseCost + maintenanceFee;
            }
        }
        let gearCost = 0;
        const gearRows = [];
        equipment.forEach((item) => {
            const q = gearQty[item.id_perlengkapan] || 0;
            if (q > 0) {
                const sub = q * Number(item.harga_sewa);
                gearCost += sub;
                gearRows.push(`<div class="flex justify-between text-slate-600"><span>${item.nama} (&times;${q})</span><span class="font-semibold tabular-nums">${formatRupiah(sub)}</span></div>`);
            }
        });

        const breakdownEl = document.getElementById('summary-cost-breakdown');
        if (breakdownEl) {
            if (durasi === 0) {
                breakdownEl.innerHTML = '<p class="text-xs text-slate-500">Pilih minimal 1 slot jam untuk melihat rincian tarif otomatis.</p>';
            } else {
                const lines = [
                    `<div class="flex justify-between text-slate-700"><span>${activeCourt ? activeCourt.nama : 'Lapangan'} (${durasi} jam)</span><span class="font-bold tabular-nums">${formatRupiah(baseCost)}</span></div>`
                ];
                if (discountAmt > 0) {
                    lines.push(`<div class="flex justify-between text-uin-green"><span>Diskon Vinyl (${Number(activeCourt?.diskonPersen || 10)}%)</span><span class="font-bold tabular-nums">-${formatRupiah(discountAmt)}</span></div>`);
                }
                if (maintenanceFee > 0) {
                    lines.push(`<div class="flex justify-between text-slate-600"><span>Biaya Perawatan Rumput</span><span class="font-semibold tabular-nums">+${formatRupiah(maintenanceFee)}</span></div>`);
                }
                breakdownEl.innerHTML = lines.concat(gearRows).join('');
            }
        }

        const totalEl = document.getElementById('summary-grand-total');
        if (totalEl) totalEl.textContent = formatRupiah(courtCost + gearCost);
    }

    document.getElementById('booking-date-input')?.addEventListener('change', async (e) => {
        selectedDate = e.target.value;
        selectedSlots = [];
        const r = await fetch(`/api/booking/slots?lapangan=${selectedCourtId}&tanggal=${encodeURIComponent(selectedDate)}`);
        const j = await r.json();
        bookedSlots = j.bookedSlots || [];
        renderPhpBookingState();
    });

    window.submitPhpBooking = async function () {
        const metode = document.querySelector('input[name="payment-method"]:checked')?.value || 'QRIS Instan';
        const res = await fetch('/api/booking/submit', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                id_lapangan: selectedCourtId,
                tanggal_main: selectedDate,
                slots: selectedSlots,
                perlengkapan: gearQty,
                metode_bayar: metode
            })
        });
        const data = await res.json();
        if (res.status === 401) {
            window.showToast('Login Pelanggan Diperlukan', data.message || 'Silakan masuk sebagai pelanggan terlebih dahulu.', 'warning');
            setTimeout(() => {
                window.location.href = '/login';
            }, 900);
            return;
        }
        if (data.ok) {
            window.location.href = '/riwayat';
        } else {
            window.showToast(data.exception || 'Error', data.message || 'Gagal booking', 'error');
        }
    };

    renderPhpBookingState();
})();
