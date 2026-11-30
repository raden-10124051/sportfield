<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use App\Models\OperationalSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperationalScheduleController extends Controller
{
    public function index(): View
    {
        $schedules = OperationalSchedule::with('field')
            ->orderBy('field_id')
            ->paginate(12);

        $fieldsWithoutScheduleCount = Field::doesntHave('operationalSchedule')->count();

        return view('admin.schedules.index', compact('schedules', 'fieldsWithoutScheduleCount'));
    }

    public function create(): View
    {
        $fields = Field::doesntHave('operationalSchedule')
            ->orderBy('sport_type')
            ->orderBy('name')
            ->get();

        $openHours = $this->hourOptions(0, 23);
        $closeHours = $this->hourOptions(1, 24);

        return view('admin.schedules.create', compact('fields', 'openHours', 'closeHours'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'field_id' => ['required', 'exists:fields,id', 'unique:operational_schedules,field_id'],
            'open_time' => ['required', 'regex:/^(?:[01]\d|2[0-3]):00$/'],
            'close_time' => ['required', 'regex:/^(?:0[1-9]|1\d|2[0-4]):00$/'],
            'is_active' => ['required', 'boolean'],
        ], [
            'field_id.required' => 'Lapangan wajib dipilih.',
            'field_id.unique' => 'Lapangan ini sudah memiliki jadwal operasional.',
            'open_time.required' => 'Jam buka wajib dipilih.',
            'close_time.required' => 'Jam tutup wajib dipilih.',
        ]);

        if ((int) substr($validated['close_time'], 0, 2) <= (int) substr($validated['open_time'], 0, 2)) {
            return back()
                ->withErrors(['close_time' => 'Jam tutup harus lebih besar daripada jam buka.'])
                ->withInput();
        }

        OperationalSchedule::create($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal operasional berhasil ditambahkan.');
    }

    public function edit(OperationalSchedule $schedule): View
    {
        $schedule->load('field');
        $openHours = $this->hourOptions(0, 23);
        $closeHours = $this->hourOptions(1, 24);

        return view('admin.schedules.edit', compact('schedule', 'openHours', 'closeHours'));
    }

    public function update(Request $request, OperationalSchedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'open_time' => ['required', 'regex:/^(?:[01]\d|2[0-3]):00$/'],
            'close_time' => ['required', 'regex:/^(?:0[1-9]|1\d|2[0-4]):00$/'],
            'is_active' => ['required', 'boolean'],
        ], [
            'open_time.required' => 'Jam buka wajib dipilih.',
            'close_time.required' => 'Jam tutup wajib dipilih.',
        ]);

        if ((int) substr($validated['close_time'], 0, 2) <= (int) substr($validated['open_time'], 0, 2)) {
            return back()
                ->withErrors(['close_time' => 'Jam tutup harus lebih besar daripada jam buka.'])
                ->withInput();
        }

        $schedule->update($validated);

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal operasional berhasil diperbarui.');
    }

    public function destroy(OperationalSchedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()
            ->route('admin.schedules.index')
            ->with('success', 'Jadwal operasional berhasil dihapus.');
    }

    /**
     * @return array<int, string>
     */
    private function hourOptions(int $start, int $end): array
    {
        $hours = [];
        for ($h = $start; $h <= $end; $h++) {
            $hours[] = sprintf('%02d:00', $h);
        }

        return $hours;
    }
}
