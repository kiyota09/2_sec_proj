<?php
// app/Http/Controllers/Applicant/Notifications/NotificationsController.php

namespace App\Http\Controllers\Applicant\Notifications;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    /**
     * Display the notifications index page.
     */
    public function index()
    {
        $user = auth('applicant')->user();
        
        if (!$user) {
            return redirect()->route('applicant.login');
        }

        try {
            $notifications = $user->notifications()->paginate(20);
            $unreadCount = $user->unreadNotifications()->count();
        } catch (\Exception $e) {
            // If table doesn't exist, return empty data
            $notifications = collect([]);
            $unreadCount = 0;
        }

        return Inertia::render('Dashboard/APPLICANTS/Notifications/index', [
            'notifications' => $notifications->items() ?? [],
            'pagination' => isset($notifications) && method_exists($notifications, 'currentPage') ? [
                'current_page' => $notifications->currentPage(),
                'last_page' => $notifications->lastPage(),
                'per_page' => $notifications->perPage(),
                'total' => $notifications->total(),
            ] : [],
            'unreadCount' => $unreadCount ?? 0,
        ]);
    }

    /**
     * Get all notifications (API).
     */
    public function all()
    {
        $user = auth('applicant')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $notifications = $user->notifications()->paginate(20);
            return response()->json([
                'data' => $notifications->items(),
                'pagination' => [
                    'current_page' => $notifications->currentPage(),
                    'last_page' => $notifications->lastPage(),
                    'per_page' => $notifications->perPage(),
                    'total' => $notifications->total(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'data' => [],
                'pagination' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 20,
                    'total' => 0,
                ]
            ]);
        }
    }

    /**
     * Get unread notifications.
     */
    public function unread()
    {
        $user = auth('applicant')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $notifications = $user->unreadNotifications()->paginate(20);
            return response()->json([
                'data' => $notifications->items(),
                'pagination' => [
                    'current_page' => $notifications->currentPage(),
                    'last_page' => $notifications->lastPage(),
                    'per_page' => $notifications->perPage(),
                    'total' => $notifications->total(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'data' => [],
                'pagination' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 20,
                    'total' => 0,
                ]
            ]);
        }
    }

    /**
     * Get read notifications.
     */
    public function read()
    {
        $user = auth('applicant')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $notifications = $user->readNotifications()->paginate(20);
            return response()->json([
                'data' => $notifications->items(),
                'pagination' => [
                    'current_page' => $notifications->currentPage(),
                    'last_page' => $notifications->lastPage(),
                    'per_page' => $notifications->perPage(),
                    'total' => $notifications->total(),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'data' => [],
                'pagination' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => 20,
                    'total' => 0,
                ]
            ]);
        }
    }

    /**
     * Get notification count.
     */
    public function count()
    {
        $user = auth('applicant')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $count = $user->unreadNotifications()->count();
            return response()->json(['count' => $count]);
        } catch (\Exception $e) {
            return response()->json(['count' => 0]);
        }
    }

    /**
     * Show a single notification.
     */
    public function show($id)
    {
        $user = auth('applicant')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $notification = $user->notifications()->findOrFail($id);
            return response()->json($notification);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Notification not found'], 404);
        }
    }

    /**
     * Get notification details.
     */
    public function details($id)
    {
        return $this->show($id);
    }

    /**
     * Mark a notification as read.
     */
    public function markAsRead($id)
    {
        $user = auth('applicant')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $notification = $user->notifications()->findOrFail($id);
            $notification->markAsRead();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Notification not found'], 404);
        }
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead()
    {
        $user = auth('applicant')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $user->unreadNotifications()->update(['read_at' => now()]);
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to mark all as read'], 500);
        }
    }

    /**
     * Delete a notification.
     */
    public function destroy($id)
    {
        $user = auth('applicant')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $notification = $user->notifications()->findOrFail($id);
            $notification->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Notification not found'], 404);
        }
    }

    /**
     * Delete all notifications.
     */
    public function deleteAll()
    {
        $user = auth('applicant')->user();
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        try {
            $user->notifications()->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to delete all notifications'], 500);
        }
    }
}