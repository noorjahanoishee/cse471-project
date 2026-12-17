<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\FareLedger;
use App\Models\PickupPoint;
use App\Models\Ride;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\FareLedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FareLedgerTest extends TestCase
{
    use RefreshDatabase;

    public function test_completing_a_ride_creates_one_ledger_entry_per_confirmed_rider(): void
    {
        [$driver, $rider, $ride, $booking] = $this->makeCompletedRideData();

        $this->actingAs($driver)->post(route('rides.complete', $ride))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'completed']);
        $this->assertDatabaseHas('fare_ledgers', [
            'booking_id' => $booking->id,
            'ride_id' => $ride->id,
            'driver_id' => $driver->id,
            'rider_id' => $rider->id,
            'total_fare' => 120,
            'individual_amount' => 120,
            'owed_by_user_id' => $rider->id,
            'owed_to_user_id' => $driver->id,
            'payment_status' => 'pending',
        ]);

        $ledger = FareLedger::firstOrFail();
        $service = app(FareLedgerService::class);
        $this->assertSame(0, $service->recordCompletedRide($ride->fresh()));
        $this->assertSame(1, FareLedger::where('booking_id', $booking->id)->count());
    }

    public function test_only_ride_participants_can_mark_a_ledger_entry_settled(): void
    {
        [, $rider, , $booking] = $this->makeCompletedRideData();
        $ledger = app(FareLedgerService::class);
        $ride = $booking->ride;
        $booking->update(['status' => 'completed']);
        $ride->update(['status' => 'completed']);
        $ledger->recordCompletedRide($ride->fresh());
        $entry = FareLedger::firstOrFail();
        $otherUser = $this->makeUser('rider');

        $this->actingAs($otherUser)->patch(route('fare-ledger.settle', $entry), ['payment_method' => 'cash'])
            ->assertForbidden();

        $this->actingAs($rider)->patch(route('fare-ledger.settle', $entry), ['payment_method' => 'bkash'])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('fare_ledgers', [
            'id' => $entry->id,
            'payment_status' => 'settled',
            'payment_method' => 'bkash',
            'settled_by_user_id' => $rider->id,
        ]);
        $this->assertNotNull($entry->fresh()->settled_at);
    }

    private function makeCompletedRideData(): array
    {
        $driver = $this->makeUser('driver');
        $rider = $this->makeUser('rider');
        $vehicle = Vehicle::create([
            'user_id' => $driver->id,
            'type' => 'Sedan',
            'plate_number' => 'LEDGER-' . $driver->id,
            'seat_capacity' => 4,
            'color' => 'Blue',
            'fuel_type' => 'octane',
            'fuel_efficiency_km_per_unit' => 12,
            'fuel_price_per_unit' => 135,
        ]);
        $origin = PickupPoint::create(['name' => 'Ledger origin', 'area' => 'North']);
        $campus = PickupPoint::create(['name' => 'Ledger gate', 'area' => 'Campus', 'is_campus_gate' => true]);
        $ride = Ride::create([
            'driver_id' => $driver->id,
            'vehicle_id' => $vehicle->id,
            'origin_point_id' => $origin->id,
            'destination_point_id' => $campus->id,
            'departure_time' => now()->subHour(),
            'total_seats' => 4,
            'available_seats' => 3,
            'distance_km' => 10,
            'fuel_efficiency_snapshot' => 12,
            'fuel_price_snapshot' => 135,
            'estimated_fuel_cost' => 120,
            'toll_cost' => 0,
            'total_non_profit_cost' => 120,
            'vehicle_summary' => 'Blue Sedan',
            'fare_method' => 'equal_split',
            'status' => 'open',
        ]);
        $booking = Booking::create([
            'ride_id' => $ride->id,
            'rider_id' => $rider->id,
            'pickup_point_id' => $origin->id,
            'seats_booked' => 1,
            'distance_km' => 10,
            'calculated_fare_share' => 120,
            'status' => 'confirmed',
        ]);

        return [$driver, $rider, $ride, $booking];
    }

    private function makeUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role . '-' . uniqid() . '@g.bracu.ac.bd',
            'student_id' => strtoupper($role) . '-' . uniqid(),
            'phone' => '01700000000',
            'gender' => 'other',
            'role' => $role,
            'driver_status' => $role === 'driver' ? 'approved' : 'not_applicable',
            'email_verified_at' => now(),
            'password' => 'password123',
        ]);
    }
}