<?php

namespace Tests\Feature;

use App\Models\Field;
use App\Models\OperationalSchedule;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    private function createActiveField(array $fieldOverrides = [], array $scheduleOverrides = []): Field
    {
        $field = Field::create(array_merge([
            'sport_type' => Field::SPORT_FUTSAL,
            'name' => 'Lapangan Futsal Utama',
            'description' => 'Lapangan indoor',
            'price_per_hour' => 150000,
            'status' => Field::STATUS_ACTIVE,
        ], $fieldOverrides));

        OperationalSchedule::create(array_merge([
            'field_id' => $field->id,
            'open_time' => '07:00',
            'close_time' => '24:00',
            'is_active' => true,
        ], $scheduleOverrides));

        return $field;
    }

    public function test_player_can_create_reservation_with_backend_price_calculation_and_succeed_mock_payment(): void
    {
        $player = User::factory()->create();
        $field = $this->createActiveField(['price_per_hour' => 150000]);
        $date = now()->addDay()->toDateString();

        // Tampered total_price in request must be ignored; backend calculates 3 * 150000 = 450000
        $response = $this->actingAs($player)->post(route('reservations.store', $field), [
            'reservation_date' => $date,
            'start_time' => '09:00',
            'duration_hours' => 3,
            'total_price' => 1,
        ]);

        $reservation = Reservation::firstOrFail();
        $response->assertRedirect(route('reservations.payment', $reservation));

        $this->assertSame('09:00', $reservation->start_time);
        $this->assertSame('12:00', $reservation->end_time);
        $this->assertSame(450000, $reservation->total_price);
        $this->assertSame(Reservation::STATUS_PENDING_PAYMENT, $reservation->status);

        // Process mock payment success via QRIS
        $this->actingAs($player)
            ->post(route('reservations.payment.process', $reservation), [
                'method' => Payment::METHOD_QRIS,
                'outcome' => 'success',
            ])
            ->assertRedirect(route('reservations.show', $reservation));

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => Reservation::STATUS_CONFIRMED,
        ]);

        $this->assertDatabaseHas('payments', [
            'reservation_id' => $reservation->id,
            'method' => Payment::METHOD_QRIS,
            'amount' => 450000,
            'status' => Payment::STATUS_PAID,
        ]);

        // Re-processing an already paid reservation must fail
        $this->actingAs($player)
            ->post(route('reservations.payment.process', $reservation), [
                'method' => Payment::METHOD_VIRTUAL_ACCOUNT,
                'outcome' => 'failed',
            ])
            ->assertSessionHasErrors('payment');

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => Reservation::STATUS_CONFIRMED,
        ]);
    }

    public function test_overlapping_and_invalid_operational_hours_are_rejected_and_other_fields_remain_available(): void
    {
        $player1 = User::factory()->create();
        $player2 = User::factory()->create();
        $fieldA = $this->createActiveField(['name' => 'Futsal A']);
        $fieldB = $this->createActiveField(['name' => 'Futsal B']);
        $date = now()->addDay()->toDateString();

        // Reject outside operational hours (06:00 when open is 07:00)
        $this->actingAs($player1)->post(route('reservations.store', $fieldA), [
            'reservation_date' => $date,
            'start_time' => '06:00',
            'duration_hours' => 1,
        ])->assertSessionHasErrors('start_time');

        // Reject exceeding close time (23:00 for 2 hours -> 25:00 > 24:00)
        $this->actingAs($player1)->post(route('reservations.store', $fieldA), [
            'reservation_date' => $date,
            'start_time' => '23:00',
            'duration_hours' => 2,
        ])->assertSessionHasErrors('duration_hours');

        // Player 1 books 09:00-12:00 on Field A
        $this->actingAs($player1)->post(route('reservations.store', $fieldA), [
            'reservation_date' => $date,
            'start_time' => '09:00',
            'duration_hours' => 3,
        ])->assertRedirect();

        // Player 2 tries overlapping 10:00-11:00 on Field A while Player 1 is pending_payment -> blocked!
        $this->actingAs($player2)->post(route('reservations.store', $fieldA), [
            'reservation_date' => $date,
            'start_time' => '10:00',
            'duration_hours' => 1,
        ])->assertSessionHasErrors('start_time');

        // Player 2 books adjacent 12:00-14:00 on Field A -> allowed!
        $this->actingAs($player2)->post(route('reservations.store', $fieldA), [
            'reservation_date' => $date,
            'start_time' => '12:00',
            'duration_hours' => 2,
        ])->assertRedirect();

        // Player 2 books 09:00-12:00 on Field B -> allowed!
        $this->actingAs($player2)->post(route('reservations.store', $fieldB), [
            'reservation_date' => $date,
            'start_time' => '09:00',
            'duration_hours' => 3,
        ])->assertRedirect();
    }

    public function test_failed_mock_payment_cancels_reservation_and_releases_slot(): void
    {
        $player1 = User::factory()->create();
        $player2 = User::factory()->create();
        $field = $this->createActiveField();
        $date = now()->addDay()->toDateString();

        $this->actingAs($player1)->post(route('reservations.store', $field), [
            'reservation_date' => $date,
            'start_time' => '15:00',
            'duration_hours' => 2,
        ]);

        $reservation = Reservation::firstOrFail();

        // Simulate payment failure
        $this->actingAs($player1)
            ->post(route('reservations.payment.process', $reservation), [
                'method' => Payment::METHOD_VIRTUAL_ACCOUNT,
                'outcome' => 'failed',
            ])
            ->assertRedirect(route('reservations.show', $reservation));

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => Reservation::STATUS_CANCELLED,
        ]);

        $this->assertDatabaseHas('payments', [
            'reservation_id' => $reservation->id,
            'status' => Payment::STATUS_FAILED,
        ]);

        // Slot 15:00-17:00 is now free for Player 2
        $this->actingAs($player2)->post(route('reservations.store', $field), [
            'reservation_date' => $date,
            'start_time' => '15:00',
            'duration_hours' => 2,
        ])->assertRedirect();

        $this->assertSame(2, Reservation::count());
    }

    public function test_unpaid_reservation_expires_after_five_minutes_and_confirmed_is_never_expired(): void
    {
        $player1 = User::factory()->create();
        $player2 = User::factory()->create();
        $field = $this->createActiveField();
        $date = now()->addDays(2)->toDateString();

        // Create a confirmed reservation at 08:00-09:00
        $this->actingAs($player1)->post(route('reservations.store', $field), [
            'reservation_date' => $date,
            'start_time' => '08:00',
            'duration_hours' => 1,
        ]);
        $confirmedReservation = Reservation::firstOrFail();
        $this->actingAs($player1)->post(route('reservations.payment.process', $confirmedReservation), [
            'method' => Payment::METHOD_QRIS,
            'outcome' => 'success',
        ]);

        // Create an unpaid reservation at 10:00-11:00
        $this->actingAs($player1)->post(route('reservations.store', $field), [
            'reservation_date' => $date,
            'start_time' => '10:00',
            'duration_hours' => 1,
        ]);
        $pendingReservation = Reservation::where('start_time', '10:00')->firstOrFail();

        // Fast-forward 6 minutes past the 5-minute window
        $this->travel(6)->minutes();

        // Run artisan expiration command
        $this->artisan('reservations:expire')->assertExitCode(0);

        $this->assertDatabaseHas('reservations', [
            'id' => $confirmedReservation->id,
            'status' => Reservation::STATUS_CONFIRMED,
        ]);

        $this->assertDatabaseHas('reservations', [
            'id' => $pendingReservation->id,
            'status' => Reservation::STATUS_EXPIRED,
        ]);

        $this->assertDatabaseHas('payments', [
            'reservation_id' => $pendingReservation->id,
            'status' => Payment::STATUS_EXPIRED,
        ]);

        // Another player can now book 10:00-11:00
        $this->actingAs($player2)->post(route('reservations.store', $field), [
            'reservation_date' => $date,
            'start_time' => '10:00',
            'duration_hours' => 1,
        ])->assertRedirect();
    }

    public function test_player_cannot_view_or_pay_another_players_reservation(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();
        $field = $this->createActiveField();
        $date = now()->addDay()->toDateString();

        $this->actingAs($owner)->post(route('reservations.store', $field), [
            'reservation_date' => $date,
            'start_time' => '18:00',
            'duration_hours' => 1,
        ]);

        $reservation = Reservation::firstOrFail();

        $this->actingAs($intruder)->get(route('reservations.show', $reservation))->assertForbidden();
        $this->actingAs($intruder)->get(route('reservations.payment', $reservation))->assertForbidden();
        $this->actingAs($intruder)->post(route('reservations.payment.process', $reservation), [
            'method' => Payment::METHOD_QRIS,
            'outcome' => 'success',
        ])->assertForbidden();
    }
}
