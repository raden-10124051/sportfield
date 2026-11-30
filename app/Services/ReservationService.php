<?php

namespace App\Services;

use App\Models\Field;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    /**
     * Expire pending reservations whose 5-minute payment window has elapsed.
     * Confirmed/paid reservations are never affected.
     */
    public function expireOverdueReservations(?int $fieldId = null, ?string $date = null): int
    {
        return DB::transaction(function () use ($fieldId, $date): int {
            $query = Reservation::query()
                ->where('status', Reservation::STATUS_PENDING_PAYMENT)
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now());

            if ($fieldId !== null) {
                $query->where('field_id', $fieldId);
            }

            if ($date !== null) {
                $query->whereDate('reservation_date', $date);
            }

            $expiredIds = $query->pluck('id');

            if ($expiredIds->isEmpty()) {
                return 0;
            }

            Reservation::whereIn('id', $expiredIds)
                ->where('status', Reservation::STATUS_PENDING_PAYMENT)
                ->update([
                    'status' => Reservation::STATUS_EXPIRED,
                    'updated_at' => now(),
                ]);

            Payment::whereIn('reservation_id', $expiredIds)
                ->where('status', Payment::STATUS_UNPAID)
                ->update([
                    'status' => Payment::STATUS_EXPIRED,
                    'updated_at' => now(),
                ]);

            return $expiredIds->count();
        });
    }

    /**
     * Build hourly availability slots and grouped active bookings for a field on a given date.
     *
     * @return array{
     *     is_bookable: bool,
     *     reason: ?string,
     *     open_time: ?string,
     *     close_time: ?string,
     *     slots: array<int, array<string, mixed>>,
     *     active_bookings: \Illuminate\Support\Collection<int, Reservation>
     * }
     */
    public function getScheduleForField(Field $field, string $date): array
    {
        $this->expireOverdueReservations($field->id, $date);

        $field->loadMissing('operationalSchedule');
        $schedule = $field->operationalSchedule;

        if (! $field->isActive()) {
            return [
                'is_bookable' => false,
                'reason' => 'Lapangan sedang tidak aktif dan tidak dapat dipesan.',
                'open_time' => $schedule?->open_time,
                'close_time' => $schedule?->close_time,
                'slots' => [],
                'active_bookings' => collect(),
            ];
        }

        if (! $schedule || ! $schedule->is_active) {
            return [
                'is_bookable' => false,
                'reason' => 'Jadwal operasional lapangan belum diatur atau sedang ditutup oleh admin.',
                'open_time' => null,
                'close_time' => null,
                'slots' => [],
                'active_bookings' => collect(),
            ];
        }

        $activeBookings = Reservation::query()
            ->where('field_id', $field->id)
            ->whereDate('reservation_date', $date)
            ->activeSlotHolders()
            ->orderBy('start_time')
            ->get();

        $openHour = $schedule->openHour();
        $closeHour = $schedule->closeHour();
        $isToday = $date === now()->toDateString();
        $isPastDate = $date < now()->toDateString();
        $currentHour = (int) now()->format('G');

        $slots = [];

        for ($hour = $openHour; $hour < $closeHour; $hour++) {
            $startTime = sprintf('%02d:00', $hour);
            $endTime = sprintf('%02d:00', $hour + 1);

            $matchingBooking = $activeBookings->first(
                fn (Reservation $booking): bool => $booking->startHour() <= $hour && $hour < $booking->endHour()
            );

            $isPastHour = $isPastDate || ($isToday && $hour <= $currentHour);

            if ($matchingBooking) {
                $slotState = 'booked';
                $label = $matchingBooking->status === Reservation::STATUS_CONFIRMED
                    ? 'Terisi ('.$matchingBooking->start_time.'–'.$matchingBooking->end_time.')'
                    : 'Menunggu Bayar ('.$matchingBooking->start_time.'–'.$matchingBooking->end_time.')';
            } elseif ($isPastHour) {
                $slotState = 'past';
                $label = 'Waktu Terlewat';
            } else {
                $slotState = 'available';
                $label = 'Tersedia';
            }

            $slots[] = [
                'hour' => $hour,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'state' => $slotState,
                'label' => $label,
                'max_duration' => 0,
            ];
        }

        // Compute consecutive available hours starting from each available slot
        $totalSlots = count($slots);
        for ($i = 0; $i < $totalSlots; $i++) {
            if ($slots[$i]['state'] !== 'available') {
                continue;
            }

            $consecutive = 0;
            for ($j = $i; $j < $totalSlots; $j++) {
                if ($slots[$j]['state'] !== 'available') {
                    break;
                }
                $consecutive++;
            }
            $slots[$i]['max_duration'] = $consecutive;
        }

        return [
            'is_bookable' => ! $isPastDate,
            'reason' => $isPastDate ? 'Tidak dapat memesan untuk tanggal yang sudah lewat.' : null,
            'open_time' => $schedule->open_time,
            'close_time' => $schedule->close_time,
            'slots' => $slots,
            'active_bookings' => $activeBookings,
        ];
    }

    /**
     * Create a pending reservation and unpaid mock payment atomically using row locking.
     *
     * @throws ValidationException
     */
    public function createReservation(
        User $user,
        int $fieldId,
        string $date,
        string $startTime,
        int $durationHours
    ): Reservation {
        return DB::transaction(function () use ($user, $fieldId, $date, $startTime, $durationHours): Reservation {
            // Lock parent field row to serialize concurrent reservation attempts for the same field.
            $field = Field::with('operationalSchedule')
                ->whereKey($fieldId)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $field->isActive()) {
                throw ValidationException::withMessages([
                    'field_id' => 'Lapangan sedang tidak aktif dan tidak dapat dipesan.',
                ]);
            }

            $schedule = $field->operationalSchedule;
            if (! $schedule || ! $schedule->is_active) {
                throw ValidationException::withMessages([
                    'field_id' => 'Jadwal operasional lapangan belum tersedia atau sedang tutup.',
                ]);
            }

            $today = now()->toDateString();
            if ($date < $today) {
                throw ValidationException::withMessages([
                    'reservation_date' => 'Tanggal reservasi tidak boleh di masa lalu.',
                ]);
            }

            if (! preg_match('/^(?:[01]\d|2[0-3]):00$/', $startTime)) {
                throw ValidationException::withMessages([
                    'start_time' => 'Format jam mulai harus kelipatan satu jam (contoh: 09:00).',
                ]);
            }

            if ($durationHours < 1) {
                throw ValidationException::withMessages([
                    'duration_hours' => 'Durasi bermain minimal 1 jam.',
                ]);
            }

            $startHour = (int) substr($startTime, 0, 2);
            $endHour = $startHour + $durationHours;
            $openHour = $schedule->openHour();
            $closeHour = $schedule->closeHour();

            if ($startHour < $openHour || $startHour >= $closeHour) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jam mulai berada di luar jam operasional lapangan ('.$schedule->open_time.'–'.$schedule->close_time.').',
                ]);
            }

            if ($endHour > $closeHour) {
                throw ValidationException::withMessages([
                    'duration_hours' => 'Jam selesai melebihi jam tutup lapangan ('.$schedule->close_time.').',
                ]);
            }

            if ($date === $today && $startHour <= (int) now()->format('G')) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jam mulai yang dipilih untuk hari ini sudah terlewat.',
                ]);
            }

            $this->expireOverdueReservations($field->id, $date);

            $endTime = sprintf('%02d:00', $endHour);

            $hasOverlap = Reservation::query()
                ->where('field_id', $field->id)
                ->whereDate('reservation_date', $date)
                ->activeSlotHolders()
                ->where('start_time', '<', $endTime)
                ->where('end_time', '>', $startTime)
                ->exists();

            if ($hasOverlap) {
                throw ValidationException::withMessages([
                    'start_time' => 'Jadwal yang dipilih bentrok dengan reservasi lain. Silakan pilih jam atau durasi lain.',
                ]);
            }

            $totalPrice = $durationHours * (int) $field->price_per_hour;

            $reservation = Reservation::create([
                'reservation_code' => $this->generateUniqueCode('SF'),
                'user_id' => $user->id,
                'field_id' => $field->id,
                'reservation_date' => $date,
                'start_time' => $startTime,
                'end_time' => $endTime,
                'duration_hours' => $durationHours,
                'total_price' => $totalPrice,
                'status' => Reservation::STATUS_PENDING_PAYMENT,
                'expires_at' => now()->addMinutes(5),
            ]);

            Payment::create([
                'reservation_id' => $reservation->id,
                'payment_code' => $this->generateUniqueCode('PAY'),
                'method' => null,
                'amount' => $totalPrice,
                'status' => Payment::STATUS_UNPAID,
                'paid_at' => null,
            ]);

            return $reservation->load(['field', 'payment']);
        });
    }

    /**
     * Process simulated payment outcome (success or failed) safely with row locking.
     */
    public function processMockPayment(Reservation $reservation, string $method, string $outcome): Reservation
    {
        return DB::transaction(function () use ($reservation, $method, $outcome): Reservation {
            $lockedReservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = Payment::where('reservation_id', $lockedReservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedReservation->status !== Reservation::STATUS_PENDING_PAYMENT
                || $payment->status !== Payment::STATUS_UNPAID
            ) {
                throw ValidationException::withMessages([
                    'payment' => 'Pembayaran untuk reservasi ini sudah diproses sebelumnya dan tidak dapat diubah.',
                ]);
            }

            if ($lockedReservation->isExpiredByTime()) {
                $lockedReservation->update([
                    'status' => Reservation::STATUS_EXPIRED,
                ]);
                $payment->update([
                    'status' => Payment::STATUS_EXPIRED,
                ]);

                return $lockedReservation->fresh(['field', 'payment', 'user']);
            }

            if ($outcome === 'success') {
                $payment->update([
                    'method' => $method,
                    'status' => Payment::STATUS_PAID,
                    'paid_at' => now(),
                ]);

                $lockedReservation->update([
                    'status' => Reservation::STATUS_CONFIRMED,
                ]);
            } else {
                $payment->update([
                    'method' => $method,
                    'status' => Payment::STATUS_FAILED,
                ]);

                $lockedReservation->update([
                    'status' => Reservation::STATUS_CANCELLED,
                ]);
            }

            return $lockedReservation->fresh(['field', 'payment', 'user']);
        });
    }

    /**
     * Local-testing helper: immediately expire a pending reservation to test the 5-minute timeout.
     */
    public function simulateExpirationForTesting(Reservation $reservation): Reservation
    {
        return DB::transaction(function () use ($reservation): Reservation {
            $lockedReservation = Reservation::whereKey($reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $payment = Payment::where('reservation_id', $lockedReservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReservation->status === Reservation::STATUS_PENDING_PAYMENT) {
                $lockedReservation->update([
                    'expires_at' => now()->subSecond(),
                    'status' => Reservation::STATUS_EXPIRED,
                ]);

                if ($payment->status === Payment::STATUS_UNPAID) {
                    $payment->update([
                        'status' => Payment::STATUS_EXPIRED,
                    ]);
                }
            }

            return $lockedReservation->fresh(['field', 'payment', 'user']);
        });
    }

    private function generateUniqueCode(string $prefix): string
    {
        return $prefix.'-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
    }
}
