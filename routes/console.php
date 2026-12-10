<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;
use App\Http\Controllers\NotificationController;
use App\Models\Ride;
use App\Models\SystemNotification;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('rides:send-departure-reminders', function (): void {
    $start = now();
    $end = $start->copy()->addMinutes(config('rides.departure_reminder_minutes', 60));
    $processed = 0;

    Ride::query()
        ->whereNull('reminder_sent_at')
        ->whereBetween('departure_time', [$start, $end])
        ->whereIn('status', ['open', 'full'])
        ->orderBy('departure_time')
        ->get()
        ->each(function (Ride $ride) use (&$processed): void {
            DB::transaction(function () use ($ride, &$processed): void {
                $currentRide = Ride::query()->findOrFail($ride->id);
                if ($currentRide->reminder_sent_at || !in_array($currentRide->status, ['open', 'full'], true)) {
                    return;
                }

                $recipients = $currentRide->bookings()
                    ->where('status', 'confirmed')
                    ->pluck('rider_id')
                    ->push($currentRide->driver_id)
                    ->unique();

                foreach ($recipients as $recipientId) {
                    SystemNotification::notifyOnce(
                        (int) $recipientId,
                        'Ride departure reminder',
                        "Ride #{$currentRide->id} departs at {$currentRide->departure_time->format('d M Y, h:i A')}.",
                        'departure_reminder',
                        'departure-reminder:' . $currentRide->id . ':at:' . $currentRide->departure_time->format('YmdHis') . ':user:' . $recipientId,
                        'info'
                    );
                }

                $currentRide->update(['reminder_sent_at' => now()]);
                $processed++;
            });
        });

    $this->info("Processed {$processed} departure reminder ride(s).");
})->purpose('Notify ride participants once before departure');

Artisan::command('notifications:prune-expired', function (): void {
    $deleted = app(NotificationController::class)->pruneExpired();
    $this->info("Removed {$deleted} cleared or expired notification(s).");
})->purpose('Remove cleared and expired notifications');

Schedule::command('rides:send-departure-reminders')->everyMinute()->withoutOverlapping();
Schedule::command('notifications:prune-expired')->daily()->withoutOverlapping();
