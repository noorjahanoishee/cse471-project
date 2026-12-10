<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\PickupPoint;
use App\Models\Ride;
use App\Models\SystemNotification;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class RideNotificationEventsTest extends TestCase
{
    use RefreshDatabase;

    public function test_booking_request_acceptance_decline_and_rider_cancellation_notify_the_other_party(): void
    {
        [$driver, $rider, $origin, $gate] = $this->makeParticipants();
        $ride = $this->makeRide($driver, $origin, $gate, now()->addHours(5));

        $this->actingAs($rider)->post(route('rides.book', $ride), ['pickup_point_id' => $origin->id])
            ->assertRedirect(route('bookings.index'));
        $booking = Booking::where('ride_id', $ride->id)->firstOrFail();
        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $driver->id,
            'event_key' => 'booking_requested',
            'dedupe_key' => 'booking-request:' . $booking->id,
        ]);

        $this->actingAs($driver)->patch(route('bookings.status', $booking), ['status' => 'confirmed']);
        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $rider->id,
            'event_key' => 'booking_confirmed',
            'dedupe_key' => 'booking-status:' . $booking->id . ':confirmed',
        ]);
        $notificationCount = SystemNotification::count();
        $this->actingAs($driver)->patch(route('bookings.status', $booking), ['status' => 'confirmed'])
            ->assertStatus(409);
        $this->assertSame($notificationCount, SystemNotification::count());

        [$declineDriver, $declinedRider, $declineOrigin, $declineGate] = $this->makeParticipants();
        $declineRide = $this->makeRide($declineDriver, $declineOrigin, $declineGate, now()->addHours(5));
        $this->actingAs($declinedRider)->post(route('rides.book', $declineRide), ['pickup_point_id' => $declineOrigin->id]);
        $declinedBooking = Booking::where('ride_id', $declineRide->id)->firstOrFail();
        $this->actingAs($declineDriver)->patch(route('bookings.status', $declinedBooking), ['status' => 'declined']);
        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $declinedRider->id,
            'event_key' => 'booking_declined',
        ]);

        [$cancelDriver, $cancellingRider, $cancelOrigin, $cancelGate] = $this->makeParticipants();
        $cancelRide = $this->makeRide($cancelDriver, $cancelOrigin, $cancelGate, now()->addHours(5));
        $this->actingAs($cancellingRider)->post(route('rides.book', $cancelRide), ['pickup_point_id' => $cancelOrigin->id]);
        $cancelledBooking = Booking::where('ride_id', $cancelRide->id)->firstOrFail();
        $this->actingAs($cancellingRider)->patch(route('bookings.status', $cancelledBooking), ['status' => 'cancelled']);
        $this->assertDatabaseHas('system_notifications', [
            'user_id' => $cancelDriver->id,
            'event_key' => 'booking_cancelled',
            'dedupe_key' => 'booking-status:' . $cancelledBooking->id . ':cancelled',
        ]);
    }

    public function test_driver_cancellation_notifies_every_confirmed_rider_once_as_important(): void
    {
        [$driver, $riderOne, $origin, $gate] = $this->makeParticipants();
        $riderTwo = $this->makeUser('rider');
        $ride = $this->makeRide($driver, $origin, $gate, now()->addHours(5));
        $this->makeBooking($ride, $riderOne, $origin, 'confirmed');
        $this->makeBooking($ride, $riderTwo, $origin, 'confirmed');

        $this->actingAs($driver)->post(route('rides.cancel', $ride))->assertSessionHas('success');

        $notifications = SystemNotification::where('event_key', 'ride_cancelled')->get();
        $this->assertCount(2, $notifications);
        $this->assertTrue($notifications->every(fn (SystemNotification $notification) => $notification->is_important));
        $this->assertEqualsCanonicalizing([$riderOne->id, $riderTwo->id], $notifications->pluck('user_id')->all());

        $this->actingAs($driver)->post(route('rides.cancel', $ride))->assertStatus(409);
        $this->assertSame(2, SystemNotification::where('event_key', 'ride_cancelled')->count());
    }

    public function test_important_ride_changes_notify_confirmed_riders_without_duplicate_retry_notices(): void
    {
        [$driver, $rider, $origin, $gate] = $this->makeParticipants();
        $ride = $this->makeRide($driver, $origin, $gate, now()->addHours(5));
        $this->makeBooking($ride, $rider, $origin, 'confirmed');
        $payload = [
            'departure_time' => now()->addHours(6)->format('Y-m-d H:i:s'),
            'toll_cost' => 12,
            'fare_method' => 'equal_split',
        ];

        $this->actingAs($driver)->patch(route('rides.update', $ride), $payload)->assertSessionHas('success');
        $notice = SystemNotification::where('event_key', 'ride_changed')->firstOrFail();
        $this->assertSame($rider->id, $notice->user_id);
        $this->assertStringContainsString('departure time', $notice->message);
        $this->assertStringContainsString('toll cost', $notice->message);

        $this->actingAs($driver)->patch(route('rides.update', $ride), $payload)->assertSessionHas('success');
        $this->assertSame(1, SystemNotification::where('event_key', 'ride_changed')->count());

        $secondChange = [
            'departure_time' => now()->addHours(7)->format('Y-m-d H:i:s'),
            'toll_cost' => 18,
            'fare_method' => 'equal_split',
        ];
        $this->actingAs($driver)->patch(route('rides.update', $ride), $secondChange)->assertSessionHas('success');
        $this->assertSame(2, SystemNotification::where('event_key', 'ride_changed')->count());
        $this->assertSame(2, SystemNotification::where('event_key', 'ride_changed')->pluck('dedupe_key')->unique()->count());

        $this->actingAs($driver)->patch(route('rides.update', $ride), $secondChange)->assertSessionHas('success');
        $this->assertSame(2, SystemNotification::where('event_key', 'ride_changed')->count());
    }

    public function test_departure_reminder_notifies_driver_and_confirmed_riders_only_once(): void
    {
        [$driver, $rider, $origin, $gate] = $this->makeParticipants();
        $ride = $this->makeRide($driver, $origin, $gate, now()->addMinutes(30));
        $this->makeBooking($ride, $rider, $origin, 'confirmed');

        $this->artisan('rides:send-departure-reminders')->assertExitCode(0);
        $this->artisan('rides:send-departure-reminders')->assertExitCode(0);

        $reminders = SystemNotification::where('event_key', 'departure_reminder')->get();
        $this->assertCount(2, $reminders);
        $this->assertEqualsCanonicalizing([$driver->id, $rider->id], $reminders->pluck('user_id')->all());
        $this->assertNotNull($ride->fresh()->reminder_sent_at);
    }

    public function test_changing_departure_after_a_reminder_allows_a_new_reminder(): void
    {
        $originalNow = Carbon::parse('2026-12-10 09:00:00', 'UTC');
        Carbon::setTestNow($originalNow);

        try {
            [$driver, $rider, $origin, $gate] = $this->makeParticipants();
            $ride = $this->makeRide($driver, $origin, $gate, now()->addMinutes(30));
            $this->makeBooking($ride, $rider, $origin, 'confirmed');

            $this->artisan('rides:send-departure-reminders')->assertExitCode(0);
            $this->assertSame(2, SystemNotification::where('event_key', 'departure_reminder')->count());
            $this->assertNotNull($ride->fresh()->reminder_sent_at);

            Carbon::setTestNow($originalNow->copy()->addMinutes(10));
            $newDeparture = now()->addMinutes(30);
            $this->actingAs($driver)->patch(route('rides.update', $ride), [
                'departure_time' => $newDeparture->format('Y-m-d H:i:s'),
                'toll_cost' => 0,
                'fare_method' => 'equal_split',
            ])->assertSessionHas('success');

            $this->assertNull($ride->fresh()->reminder_sent_at);
            $this->artisan('rides:send-departure-reminders')->assertExitCode(0);
            $this->assertSame(4, SystemNotification::where('event_key', 'departure_reminder')->count());
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_departure_reminder_window_uses_utc_app_and_sqlite_timestamps(): void
    {
        $testNow = Carbon::parse('2026-03-29 23:30:00', 'UTC');
        Carbon::setTestNow($testNow);

        try {
            $this->assertSame('UTC', config('app.timezone'));
            [$driver, $rider, $origin, $gate] = $this->makeParticipants();
            $insideWindow = $this->makeRide($driver, $origin, $gate, now()->addMinutes(60));
            $this->makeBooking($insideWindow, $rider, $origin, 'confirmed');
            $this->assertSame('2026-03-30 00:30:00', $insideWindow->fresh()->getRawOriginal('departure_time'));

            [$laterDriver, $laterRider, $laterOrigin, $laterGate] = $this->makeParticipants();
            $outsideWindow = $this->makeRide($laterDriver, $laterOrigin, $laterGate, now()->addMinutes(61));
            $this->makeBooking($outsideWindow, $laterRider, $laterOrigin, 'confirmed');

            $this->artisan('rides:send-departure-reminders')->assertExitCode(0);

            $this->assertSame(2, SystemNotification::where('event_key', 'departure_reminder')->count());
            $this->assertNotNull($insideWindow->fresh()->reminder_sent_at);
            $this->assertNull($outsideWindow->fresh()->reminder_sent_at);
        } finally {
            Carbon::setTestNow();
        }
    }

    private function makeParticipants(): array
    {
        $driver = $this->makeUser('driver');
        $rider = $this->makeUser('rider');
        $origin = PickupPoint::create(['name' => 'Origin ' . uniqid(), 'area' => 'North']);
        $gate = PickupPoint::create(['name' => 'Gate ' . uniqid(), 'area' => 'Campus', 'is_campus_gate' => true]);

        return [$driver, $rider, $origin, $gate];
    }

    private function makeRide(User $driver, PickupPoint $origin, PickupPoint $gate, $departure): Ride
    {
        $vehicle = Vehicle::create([
            'user_id' => $driver->id,
            'type' => 'Sedan',
            'plate_number' => 'NOTICE-' . uniqid(),
            'seat_capacity' => 4,
            'color' => 'Blue',
            'fuel_type' => 'octane',
            'fuel_efficiency_km_per_unit' => 12,
            'fuel_price_per_unit' => 135,
        ]);

        return Ride::create([
            'driver_id' => $driver->id,
            'vehicle_id' => $vehicle->id,
            'origin_point_id' => $origin->id,
            'destination_point_id' => $gate->id,
            'departure_time' => $departure,
            'total_seats' => 4,
            'available_seats' => 4,
            'distance_km' => 10,
            'fuel_efficiency_snapshot' => 12,
            'fuel_price_snapshot' => 135,
            'estimated_fuel_cost' => 112.5,
            'toll_cost' => 0,
            'total_non_profit_cost' => 112.5,
            'vehicle_summary' => 'Blue Sedan',
            'fare_method' => 'equal_split',
            'status' => 'open',
        ]);
    }

    private function makeBooking(Ride $ride, User $rider, PickupPoint $origin, string $status): Booking
    {
        return Booking::create([
            'ride_id' => $ride->id,
            'rider_id' => $rider->id,
            'pickup_point_id' => $origin->id,
            'seats_booked' => 1,
            'distance_km' => 10,
            'calculated_fare_share' => 28.13,
            'status' => $status,
        ]);
    }

    private function makeUser(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role . '-' . uniqid() . '@example.test',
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