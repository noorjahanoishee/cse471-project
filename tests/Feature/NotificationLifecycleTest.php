<?php

namespace Tests\Feature;

use App\Http\Controllers\NotificationController;
use App\Models\SystemNotification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_notification_creation_is_idempotent_and_expires_by_importance(): void
    {
        $user = $this->makeUser();
        $first = SystemNotification::notifyOnce($user->id, 'Booking accepted', 'Accepted.', 'booking_accepted', 'booking-status:1:confirmed');
        $duplicate = SystemNotification::notifyOnce($user->id, 'Booking accepted', 'Accepted.', 'booking_accepted', 'booking-status:1:confirmed');
        $important = SystemNotification::notifyOnce($user->id, 'Ride cancelled by driver', 'Cancelled.', 'ride_cancelled', 'ride-cancelled:1:user:' . $user->id, 'danger', true);

        $this->assertSame($first->id, $duplicate->id);
        $this->assertEquals(now()->addDays(7)->format('Y-m-d'), $first->expires_at->format('Y-m-d'));
        $this->assertEquals(now()->addDays(30)->format('Y-m-d'), $important->expires_at->format('Y-m-d'));
        $this->assertTrue($important->is_important);
    }

    public function test_users_can_only_read_or_clear_their_own_notifications(): void
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $notification = SystemNotification::notifyOnce($owner->id, 'Update', 'Message.', 'ride_changed', 'owner-only-event');

        $this->actingAs($other)->post(route('notifications.mark-read', $notification))->assertNotFound();
        $this->actingAs($other)->post(route('notifications.clear', $notification))->assertNotFound();
        $this->assertFalse($notification->fresh()->is_read);
        $this->assertNull($notification->fresh()->cleared_at);
    }

    public function test_important_unread_cancellations_must_be_acknowledged_before_clearing(): void
    {
        $user = $this->makeUser();
        $important = SystemNotification::notifyOnce($user->id, 'Ride cancelled by driver', 'Cancelled.', 'ride_cancelled', 'cancel-important', 'danger', true);

        $this->actingAs($user)->post(route('notifications.clear', $important))->assertStatus(409);
        $this->assertNull($important->fresh()->cleared_at);

        $this->actingAs($user)->post(route('notifications.mark-read', $important))->assertRedirect();
        $this->assertTrue($important->fresh()->is_read);
        $this->assertNotNull($important->fresh()->read_at);
        $this->actingAs($user)->post(route('notifications.clear', $important))->assertRedirect();
        $this->assertNotNull($important->fresh()->cleared_at);
    }

    public function test_clear_all_keeps_important_unread_notifications_until_acknowledged(): void
    {
        $user = $this->makeUser();
        $regular = SystemNotification::notifyOnce($user->id, 'Booking accepted', 'Accepted.', 'booking_accepted', 'regular-clear-all');
        $important = SystemNotification::notifyOnce($user->id, 'Ride cancelled by driver', 'Cancelled.', 'ride_cancelled', 'important-clear-all', 'danger', true);

        $this->actingAs($user)->post(route('notifications.clear-all'))->assertRedirect();

        $this->assertNotNull($regular->fresh()->cleared_at);
        $this->assertNull($important->fresh()->cleared_at);
    }

    public function test_mark_all_read_only_updates_the_authenticated_users_visible_notifications(): void
    {
        $user = $this->makeUser();
        $other = $this->makeUser();
        $owned = SystemNotification::notifyOnce($user->id, 'Booking accepted', 'Accepted.', 'booking_confirmed', 'mark-all-owned');
        $private = SystemNotification::notifyOnce($other->id, 'Booking accepted', 'Accepted.', 'booking_confirmed', 'mark-all-private');

        $this->actingAs($user)->post(route('notifications.read'))->assertRedirect();

        $this->assertTrue($owned->fresh()->is_read);
        $this->assertNotNull($owned->fresh()->read_at);
        $this->assertFalse($private->fresh()->is_read);
    }

    public function test_expired_notifications_are_hidden_and_pruned(): void
    {
        $user = $this->makeUser();
        $expired = SystemNotification::notifyOnce($user->id, 'Old notice', 'Expired.', 'booking_accepted', 'expired-notice');
        $expired->update(['expires_at' => now()->subSecond()]);

        $this->assertSame(0, $user->systemNotifications()->visible()->count());
        $this->assertSame(1, app(NotificationController::class)->pruneExpired());
        $this->assertDatabaseMissing('system_notifications', ['id' => $expired->id]);
    }

    private function makeUser(): User
    {
        static $counter = 0;
        $counter++;

        return User::create([
            'name' => 'Notification User',
            'email' => "notice-{$counter}-" . uniqid() . '@example.test',
            'student_id' => "NOTICE-{$counter}-" . uniqid(),
            'phone' => '01700000000',
            'gender' => 'other',
            'role' => 'rider',
            'password' => 'password123',
        ]);
    }
}