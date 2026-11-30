<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Field;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FieldController extends Controller
{
    public function index(Request $request): View
    {
        $sportType = $request->query('sport_type');

        $fields = Field::with('operationalSchedule')
            ->withCount('reservations')
            ->when(
                $sportType && array_key_exists($sportType, Field::SPORT_TYPES),
                fn ($query) => $query->where('sport_type', $sportType)
            )
            ->orderBy('sport_type')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.fields.index', compact('fields', 'sportType'));
    }

    public function create(): View
    {
        return view('admin.fields.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateField($request);

        Field::create($validated);

        return redirect()
            ->route('admin.fields.index')
            ->with('success', 'Data lapangan berhasil ditambahkan. Jangan lupa atur jadwal operasionalnya jika belum ada.');
    }

    public function edit(Field $field): View
    {
        return view('admin.fields.edit', compact('field'));
    }

    public function update(Request $request, Field $field): RedirectResponse
    {
        $validated = $this->validateField($request);

        $field->update($validated);

        return redirect()
            ->route('admin.fields.index')
            ->with('success', 'Data lapangan berhasil diperbarui.');
    }

    public function destroy(Field $field): RedirectResponse
    {
        if ($field->reservations()->exists()) {
            return redirect()
                ->route('admin.fields.index')
                ->with('error', 'Lapangan tidak dapat dihapus karena sudah memiliki data reservasi. Ubah status menjadi Tidak Aktif sebagai gantinya.');
        }

        $field->delete();

        return redirect()
            ->route('admin.fields.index')
            ->with('success', 'Data lapangan berhasil dihapus.');
    }

    /**
     * Validate create/update field payloads consistently.
     *
     * @return array<string, mixed>
     */
    private function validateField(Request $request): array
    {
        return $request->validate([
            'sport_type' => ['required', 'in:'.implode(',', array_keys(Field::SPORT_TYPES))],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price_per_hour' => ['required', 'integer', 'min:1000', 'max:50000000'],
            'status' => ['required', 'in:'.Field::STATUS_ACTIVE.','.Field::STATUS_INACTIVE],
        ], [
            'sport_type.required' => 'Jenis olahraga wajib dipilih.',
            'sport_type.in' => 'Jenis olahraga tidak valid.',
            'name.required' => 'Nama lapangan wajib diisi.',
            'price_per_hour.required' => 'Harga per jam wajib diisi.',
            'price_per_hour.integer' => 'Harga per jam harus berupa angka bulat.',
            'price_per_hour.min' => 'Harga per jam minimal Rp 1.000.',
            'status.required' => 'Status lapangan wajib dipilih.',
        ]);
    }
}
