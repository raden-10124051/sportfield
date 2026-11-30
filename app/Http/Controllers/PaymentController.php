<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function show(Reservation $reservation, ReservationService $reservationService): View|RedirectResponse
    {
        abort_if($reservation->user_id !== Auth::id(), 403, 'Anda tidak berhak mengakses pembayaran ini.');

        $reservationService->expireOverdueReservations(
            $reservation->field_id,
            $reservation->reservation_date->toDateString()
        );

        $reservation->load(['field', 'payment']);

        if ($reservation->status !== Reservation::STATUS_PENDING_PAYMENT) {
            $type = $reservation->status === Reservation::STATUS_CONFIRMED ? 'success' : 'warning';

            return redirect()
                ->route('reservations.show', $reservation)
                ->with($type, 'Status reservasi saat ini adalah '.$reservation->statusLabel().'.');
        }

        return view('reservations.payment', compact('reservation'));
    }

    public function process(
        Request $request,
        Reservation $reservation,
        ReservationService $reservationService
    ): RedirectResponse {
        abort_if($reservation->user_id !== Auth::id(), 403, 'Anda tidak berhak memproses pembayaran ini.');

        $validated = $request->validate([
            'method' => ['required', 'in:'.Payment::METHOD_QRIS.','.Payment::METHOD_VIRTUAL_ACCOUNT],
            'outcome' => ['required', 'in:success,failed'],
        ], [
            'method.required' => 'Pilih metode pembayaran simulasi terlebih dahulu.',
            'method.in' => 'Metode pembayaran simulasi tidak valid.',
            'outcome.required' => 'Pilih hasil simulasi pembayaran.',
            'outcome.in' => 'Hasil simulasi tidak valid.',
        ]);

        $updated = $reservationService->processMockPayment(
            $reservation,
            $validated['method'],
            $validated['outcome']
        );

        if ($updated->status === Reservation::STATUS_CONFIRMED) {
            return redirect()
                ->route('reservations.show', $updated)
                ->with('success', 'Pembayaran simulasi berhasil! Status pembayaran Paid dan reservasi Anda telah dikonfirmasi.');
        }

        if ($updated->status === Reservation::STATUS_EXPIRED) {
            return redirect()
                ->route('reservations.show', $updated)
                ->with('error', 'Batas waktu pembayaran 5 menit telah habis. Reservasi kedaluwarsa dan slot telah dilepaskan.');
        }

        return redirect()
            ->route('reservations.show', $updated)
            ->with('warning', 'Pembayaran simulasi gagal. Reservasi dibatalkan dan slot jadwal kembali tersedia.');
    }

    public function simulateExpire(Reservation $reservation, ReservationService $reservationService): RedirectResponse
    {
        abort_unless(app()->isLocal(), 404);
        abort_if($reservation->user_id !== Auth::id(), 403, 'Anda tidak berhak mengakses aksi ini.');

        $updated = $reservationService->simulateExpirationForTesting($reservation);

        return redirect()
            ->route('reservations.show', $updated)
            ->with('warning', 'Simulasi kedaluwarsa dijalankan: batas waktu 5 menit telah dilewati, reservasi kedaluwarsa dan slot dilepaskan.');
    }
}
