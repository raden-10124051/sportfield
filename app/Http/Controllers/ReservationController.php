<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request, ReservationService $reservationService): View
    {
        $reservationService->expireOverdueReservations();

        $status = $request->query('status');

        $reservations = Auth::user()
            ->reservations()
            ->with(['field', 'payment'])
            ->when(
                $status && array_key_exists($status, Reservation::STATUS_LABELS),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reservations.index', compact('reservations', 'status'));
    }

    public function store(Request $request, Field $field, ReservationService $reservationService): RedirectResponse
    {
        $validated = $request->validate([
            'reservation_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', 'string'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:24'],
        ], [
            'reservation_date.required' => 'Tanggal reservasi wajib dipilih.',
            'reservation_date.date' => 'Format tanggal tidak valid.',
            'reservation_date.after_or_equal' => 'Tanggal reservasi minimal hari ini.',
            'start_time.required' => 'Jam mulai wajib dipilih.',
            'duration_hours.required' => 'Durasi bermain wajib dipilih.',
            'duration_hours.integer' => 'Durasi bermain harus berupa angka bulat.',
            'duration_hours.min' => 'Durasi bermain minimal 1 jam.',
        ]);

        $reservation = $reservationService->createReservation(
            Auth::user(),
            $field->id,
            $validated['reservation_date'],
            $validated['start_time'],
            (int) $validated['duration_hours']
        );

        return redirect()
            ->route('reservations.payment', $reservation)
            ->with('success', 'Reservasi dibuat! Selesaikan pembayaran simulasi dalam 5 menit agar slot tidak dilepaskan.');
    }

    public function show(Reservation $reservation, ReservationService $reservationService): View
    {
        abort_if($reservation->user_id !== Auth::id(), 403, 'Anda tidak berhak mengakses reservasi ini.');

        $reservationService->expireOverdueReservations(
            $reservation->field_id,
            $reservation->reservation_date->toDateString()
        );

        $reservation->load(['field.operationalSchedule', 'payment']);

        return view('reservations.show', compact('reservation'));
    }
}
