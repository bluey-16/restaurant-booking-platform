<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function check(Request $request)
    {
        $lastId = $request->input('last_id', 0);

        $unreadCount = Notification::where('is_read', false)->count();

        $newNotifications = Notification::with('booking')
            ->where('id', '>', $lastId)
            ->where('is_read', false)
            ->orderBy('id', 'asc')
            ->get();

        // We also want a dropdown list of recent notifications (read or unread) 
        // to populate the bell menu on initial load or check.
        $recentNotifications = Notification::with('booking')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return response()->json([
            'unread_count' => $unreadCount,
            'new_notifications' => $newNotifications,
            'recent_notifications' => $recentNotifications,
            'latest_id' => Notification::max('id') ?? 0,
        ]);
    }

    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }

    public function markAllAsRead()
    {
        Notification::where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    }
}
