<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Services\ReservationService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(ReservationService $reservationService): View
    {
        $reservationService->expireOverdueReservations();

        $sportCounts = Field::active()
            ->selectRaw('sport_type, COUNT(*) as total')
            ->groupBy('sport_type')
            ->pluck('total', 'sport_type');

        $featuredFields = Field::active()
            ->with('operationalSchedule')
            ->orderBy('sport_type')
            ->orderBy('name')
            ->take(6)
            ->get();

        return view('home', compact('sportCounts', 'featuredFields'));
    }
}
