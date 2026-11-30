<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(ReservationService $reservationService): View
    {
        $reservationService->expireOverdueReservations();

        $totalFields = Field::count();
        $activeFields = Field::active()->count();
        $totalReservations = Reservation::count();
        $pendingReservations = Reservation::where('status', Reservation::STATUS_PENDING_PAYMENT)->count();
        $confirmedReservations = Reservation::where('status', Reservation::STATUS_CONFIRMED)->count();
        $cancelledOrExpiredReservations = Reservation::whereIn('status', [
            Reservation::STATUS_CANCELLED,
            Reservation::STATUS_EXPIRED,
        ])->count();

        $totalSimulatedRevenue = (int) Payment::where('status', Payment::STATUS_PAID)->sum('amount');

        $recentReservations = Reservation::with(['user', 'field', 'payment'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalFields',
            'activeFields',
            'totalReservations',
            'pendingReservations',
            'confirmedReservations',
            'cancelledOrExpiredReservations',
            'totalSimulatedRevenue',
            'recentReservations',
        ));
    }
}
