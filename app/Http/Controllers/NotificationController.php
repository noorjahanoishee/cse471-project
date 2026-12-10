<?php

namespace App\Http\Controllers;

use App\Models\SystemNotification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markRead(Request $request, int $notification): \Illuminate\Http\RedirectResponse
    {
        $item = $request->user()->systemNotifications()->visible()->findOrFail($notification);
        if (!$item->is_read) {
            $item->update(['is_read' => true, 'read_at' => now()]);
        }

        return back();
    }

    public function markAllRead(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->user()->systemNotifications()->visible()->where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back();
    }

    public function clear(Request $request, int $notification): \Illuminate\Http\RedirectResponse
    {
        $item = $request->user()->systemNotifications()->visible()->findOrFail($notification);
        abort_if($item->is_important && !$item->is_read, 409, 'Acknowledge this important notification before clearing it.');

        $item->update(['cleared_at' => now()]);

        return back();
    }

    public function clearAll(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->user()->systemNotifications()->visible()
            ->where(fn ($query) => $query->where('is_important', false)->orWhere('is_read', true))
            ->update(['cleared_at' => now()]);

        return back();
    }

    public function pruneExpired(): int
    {
        return SystemNotification::query()
            ->where(fn ($query) => $query->whereNotNull('cleared_at')->orWhere(fn ($expired) => $expired->whereNotNull('expires_at')->where('expires_at', '<=', now())))
            ->delete();
    }
}