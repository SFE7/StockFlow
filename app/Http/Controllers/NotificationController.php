<?php

namespace App\Http\Controllers;

use App\Models\SystemNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function markAsRead(Request $request, SystemNotification $notification): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless((int) $notification->user_id === (int) $user->id, 404);

        if ($notification->read_at === null) {
            $notification->update(['read_at' => now()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'unread_count' => $user->systemNotifications()->whereNull('read_at')->count(),
            ]);
        }

        return back()->with('success', __('app.notifications.marked_read'));
    }

    public function markAllAsRead(Request $request): RedirectResponse|JsonResponse
    {
        $request->user()->systemNotifications()->whereNull('read_at')->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'unread_count' => 0,
            ]);
        }

        return back()->with('success', __('app.notifications.all_marked_read'));
    }
}
