<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    // Display all unread notifications (for the main notifications page)
    public function index()
    {
        $notifications = Auth::user()->unreadNotifications()->paginate(20);
        return view('supervisor.notifications.index', compact('notifications'));
    }

    // Return count of unread notifications (used for bell icon badge)
    public function unreadCount()
    {
        return response()->json([
            'count' => Auth::user()->unreadNotifications->count()
        ]);
    }

    // Fetch latest unread notifications (for dropdown display)
    public function latest()
    {
        $notifications = Auth::user()
            ->unreadNotifications()
            ->take(5)
            ->get()
            ->map(function ($n) {
                return [
                    'id' => $n->id,
                    'message' => $n->data['message'] ?? 'New notification',
                    'time' => $n->created_at->diffForHumans(),
                ];
            });

        return response()->json($notifications);
    }

    // Mark a specific notification as read
    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->find($id);

        if ($notification) {
            $notification->markAsRead();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'Notification not found'], 404);
    }

    // Mark all unread notifications as read
    public function markAll()
    {
        Auth::user()->unreadNotifications->markAsRead();
        return response()->json(['success' => true]);
    }
}
