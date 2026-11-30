<?php

namespace Tests\Feature;

use App\Models\Field;
use App\Models\OperationalSchedule;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_fields_and_cannot_delete_field_with_reservations(): void
    {
        $admin = User::factory()->admin()->create();
        $player = User::factory()->create();

        // Create
        $this->actingAs($admin)
            ->post(route('admin.fields.store'), [
                'sport_type' => Field::SPORT_FUTSAL,
                'name' => 'Lapangan Futsal Test',
                'description' => 'Rumput sintetis baru',
                'price_per_hour' => 160000,
                'status' => Field::STATUS_ACTIVE,
            ])
            ->assertRedirect(route('admin.fields.index'));

        $field = Field::where('name', 'Lapangan Futsal Test')->firstOrFail();

        // Update
        $this->actingAs($admin)
            ->put(route('admin.fields.update', $field), [
                'sport_type' => Field::SPORT_FUTSAL,
                'name' => 'Lapangan Futsal Updated',
                'description' => 'Updated desc',
                'price_per_hour' => 180000,
                'status' => Field::STATUS_INACTIVE,
            ])
            ->assertRedirect(route('admin.fields.index'));

        $this->assertDatabaseHas('fields', [
            'id' => $field->id,
            'name' => 'Lapangan Futsal Updated',
            'status' => Field::STATUS_INACTIVE,
        ]);

        // Delete succeeds when no reservations exist
        $this->actingAs($admin)
            ->delete(route('admin.fields.destroy', $field))
            ->assertRedirect(route('admin.fields.index'));

        $this->assertDatabaseMissing('fields', ['id' => $field->id]);

        // Delete blocked when reservations exist
        $protectedField = Field::create([
            'sport_type' => Field::SPORT_BADMINTON,
            'name' => 'Court Protected',
            'price_per_hour' => 70000,
            'status' => Field::STATUS_ACTIVE,
        ]);

        Reservation::create([
            'reservation_code' => 'SF-TEST-001',
            'user_id' => $player->id,
            'field_id' => $protectedField->id,
            'reservation_date' => now()->addDay()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'duration_hours' => 1,
            'total_price' => 70000,
            'status' => Reservation::STATUS_CONFIRMED,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.fields.destroy', $protectedField))
            ->assertRedirect(route('admin.fields.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('fields', ['id' => $protectedField->id]);
    }

    public function test_admin_can_crud_operational_schedules_with_validation(): void
    {
        $admin = User::factory()->admin()->create();
        $field = Field::create([
            'sport_type' => Field::SPORT_BASKETBALL,
            'name' => 'Basket Court 1',
            'price_per_hour' => 150000,
            'status' => Field::STATUS_ACTIVE,
        ]);

        // Invalid close_time <= open_time
        $this->actingAs($admin)
            ->post(route('admin.schedules.store'), [
                'field_id' => $field->id,
                'open_time' => '10:00',
                'close_time' => '09:00',
                'is_active' => 1,
            ])
            ->assertSessionHasErrors('close_time');

        // Valid create
        $this->actingAs($admin)
            ->post(route('admin.schedules.store'), [
                'field_id' => $field->id,
                'open_time' => '07:00',
                'close_time' => '23:00',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.schedules.index'));

        $schedule = OperationalSchedule::where('field_id', $field->id)->firstOrFail();

        // Update
        $this->actingAs($admin)
            ->put(route('admin.schedules.update', $schedule), [
                'open_time' => '08:00',
                'close_time' => '24:00',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.schedules.index'));

        $this->assertDatabaseHas('operational_schedules', [
            'id' => $schedule->id,
            'open_time' => '08:00',
            'close_time' => '24:00',
        ]);

        // Delete
        $this->actingAs($admin)
            ->delete(route('admin.schedules.destroy', $schedule))
            ->assertRedirect(route('admin.schedules.index'));

        $this->assertDatabaseMissing('operational_schedules', ['id' => $schedule->id]);
    }

    public function test_admin_dashboard_and_reservation_cancellation(): void
    {
        $admin = User::factory()->admin()->create();
        $player = User::factory()->create();
        $field = Field::create([
            'sport_type' => Field::SPORT_FUTSAL,
            'name' => 'Futsal Dashboard Test',
            'price_per_hour' => 150000,
            'status' => Field::STATUS_ACTIVE,
        ]);

        $reservation = Reservation::create([
            'reservation_code' => 'SF-ADM-001',
            'user_id' => $player->id,
            'field_id' => $field->id,
            'reservation_date' => now()->addDay()->toDateString(),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'duration_hours' => 2,
            'total_price' => 300000,
            'status' => Reservation::STATUS_PENDING_PAYMENT,
            'expires_at' => now()->addMinutes(5),
        ]);

        Payment::create([
            'reservation_id' => $reservation->id,
            'payment_code' => 'PAY-ADM-001',
            'amount' => 300000,
            'status' => Payment::STATUS_UNPAID,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('SF-ADM-001');

        $this->actingAs($admin)
            ->patch(route('admin.reservations.cancel', $reservation))
            ->assertRedirect(route('admin.reservations.show', $reservation));

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'status' => Reservation::STATUS_CANCELLED,
        ]);
    }
}
