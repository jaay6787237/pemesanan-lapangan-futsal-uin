import test from 'node:test';
import assert from 'node:assert/strict';
import {
  JadwalBentrokException,
  StokHabisException,
  ValidasiInputException,
  assertEquipmentStock,
  assertSlotAvailable,
  buildReservationsCsv,
  calculateAdminKpis,
  computeBookingSummary,
  computeCourtCost,
  createInitialArenaState,
  executeBooking,
  executeCancelReservation,
} from './futsalEngine';

test('polymorphic court cost applies 10% discount on vinyl and Rp 15.000 fee on sintetis', () => {
  const state = createInitialArenaState();
  const vinyl = state.courts[0];
  const sintetis = state.courts[1];

  // 2 hours vinyl: 240.000 - 10% (24.000) = 216.000
  assert.equal(computeCourtCost(vinyl, 2), 216000);
  // 2 hours sintetis: 300.000 + 15.000 = 315.000
  assert.equal(computeCourtCost(sintetis, 2), 315000);
  assert.equal(computeCourtCost(sintetis, 0), 0);
});

test('custom exceptions trigger for booked slots, stock overflow, and empty slot checkout', () => {
  const state = createInitialArenaState();

  assert.throws(
    () => assertSlotAvailable(state.bookedSlotsMap, 1, '2026-11-27', '16:00 - 17:00'),
    JadwalBentrokException
  );

  assert.throws(
    () => assertEquipmentStock(state.equipment[1], 6),
    StokHabisException
  );

  assert.throws(
    () => executeBooking(state, 1, '2026-11-27', [], {}, 'QRIS Instan'),
    ValidasiInputException
  );
});

test('booking locks slots, deducts equipment stock, and cancellation restores both cleanly', () => {
  const state = createInitialArenaState();
  const { nextState, reservation } = executeBooking(
    state,
    1,
    '2026-11-27',
    ['10:00 - 11:00', '11:00 - 12:00'],
    { 1: 2 },
    'QRIS Instan'
  );

  // 216.000 + (2 * 15.000) = 246.000
  assert.equal(reservation.totalBiaya, 246000);
  assert.equal(reservation.statusPembayaran, 'lunas');
  assert.equal(nextState.equipment[0].stok, 6);
  assert.ok(nextState.bookedSlotsMap['1_2026-11-27'].includes('10:00 - 11:00'));

  const afterCancel = executeCancelReservation(nextState, reservation.kode);
  const cancelled = afterCancel.reservations.find((r) => r.kode === reservation.kode);
  assert.equal(cancelled?.statusReservasi, 'batal');
  assert.equal(afterCancel.equipment[0].stok, 8);
  assert.ok(!afterCancel.bookedSlotsMap['1_2026-11-27'].includes('10:00 - 11:00'));
});

test('summary breakdown, KPIs, and CSV export produce accurate deterministic outputs', () => {
  const state = createInitialArenaState();
  const summary = computeBookingSummary(
    state.courts[0],
    ['08:00 - 09:00'],
    state.equipment,
    { 1: 1, 2: 1 }
  );
  // 120.000 - 12.000 + 15.000 + 20.000 = 143.000
  assert.equal(summary.grandTotal, 143000);

  const kpis = calculateAdminKpis(state);
  assert.equal(kpis.activeCount, 2);
  assert.equal(kpis.paidRevenue, 689000);
  assert.equal(kpis.totalStock, 25);

  const csv = buildReservationsCsv(state.reservations);
  assert.ok(csv.includes('RSV-2026-089'));
  assert.ok(csv.includes('Kode Booking'));
});
