<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FieldController extends Controller
{
    public function index(Request $request, ReservationService $reservationService): View
    {
        $reservationService->expireOverdueReservations();

        $sportType = $request->query('sport_type');
        $search = trim((string) $request->query('search', ''));

        $fields = Field::active()
            ->with('operationalSchedule')
            ->when(
                $sportType && array_key_exists($sportType, Field::SPORT_TYPES),
                fn ($query) => $query->where('sport_type', $sportType)
            )
            ->when(
                $search !== '',
                fn ($query) => $query->where('name', 'like', "%{$search}%")
            )
            ->orderBy('sport_type')
            ->orderBy('name')
            ->get();

        return view('fields.index', compact('fields', 'sportType', 'search'));
    }

    public function show(Request $request, Field $field, ReservationService $reservationService): View
    {
        $requestedDate = (string) $request->query('date', now()->toDateString());
        $date = preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)
            ? $requestedDate
            : now()->toDateString();

        $field->load('operationalSchedule');
        $scheduleData = $reservationService->getScheduleForField($field, $date);

        return view('fields.show', [
            'field' => $field,
            'selectedDate' => $date,
            'scheduleData' => $scheduleData,
        ]);
    }
}
