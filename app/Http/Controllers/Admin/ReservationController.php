<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request, ReservationService $reservationService): View
    {
        $reservationService->expireOverdueReservations();

        $status = $request->query('status');
        $sportType = $request->query('sport_type');
        $date = $request->query('date');
        $search = trim((string) $request->query('search', ''));

        $reservations = Reservation::with(['user', 'field', 'payment'])
            ->when(
                $status && array_key_exists($status, Reservation::STATUS_LABELS),
                fn ($query) => $query->where('status', $status)
            )
            ->when(
                $sportType && array_key_exists($sportType, Field::SPORT_TYPES),
                fn ($query) => $query->whereHas('field', fn ($fq) => $fq->where('sport_type', $sportType))
            )
            ->when(
                $date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date),
                fn ($query) => $query->whereDate('reservation_date', $date)
            )
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('reservation_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.reservations.index', compact(
            'reservations',
            'status',
            'sportType',
            'date',
            'search',
        ));
    }

    public function show(Reservation $reservation, ReservationService $reservationService): View
    {
        $reservationService->expireOverdueReservations(
            $reservation->field_id,
            $reservation->reservation_date->toDateString()
        );

        $reservation->load(['user', 'field.operationalSchedule', 'payment']);

        return view('admin.reservations.show', compact('reservation'));
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        $cancelled = DB::transaction(function () use ($reservation): bool {
            $locked = Reservation::whereKey($reservation->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, [
                Reservation::STATUS_PENDING_PAYMENT,
                Reservation::STATUS_CONFIRMED,
            ], true)) {
                return false;
            }

            $locked->update([
                'status' => Reservation::STATUS_CANCELLED,
            ]);

            if ($locked->payment && $locked->payment->status === Payment::STATUS_UNPAID) {
                $locked->payment->update([
                    'status' => Payment::STATUS_FAILED,
                ]);
            }

            return true;
        });

        if (! $cancelled) {
            return back()->with('error', 'Reservasi tidak dapat dibatalkan karena statusnya sudah '.$reservation->statusLabel().'.');
        }

        return redirect()
            ->route('admin.reservations.show', $reservation)
            ->with('success', 'Reservasi berhasil dibatalkan oleh admin dan slot jadwal telah dilepaskan.');
    }
}
