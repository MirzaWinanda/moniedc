<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use App\Models\Report;

class AdminNotificationController extends Controller
{
    /**
     * Check for new notifications (AJAX endpoint)
     */
    public function checkNewNotifications(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        // Get unread notifications count
        $unreadCount = $admin->unreadNotifications->count();
        
        // Check if there are new notifications (created in last 30 seconds)
        $recentNotifications = $admin->notifications()
            ->where('created_at', '>=', now()->subSeconds(30))
            ->where('read_at', null)
            ->get();

        $hasNewNotifications = $recentNotifications->count() > 0;
        
        $latestNotification = null;
        if ($hasNewNotifications) {
            $latest = $recentNotifications->first();
            $latestNotification = [
                'message' => $latest->data['message'] ?? 'Laporan baru telah diterima',
                'time' => $latest->created_at->diffForHumans(),
                'url' => $latest->data['url'] ?? '#'
            ];
        }

        return response()->json([
            'hasNewNotifications' => $hasNewNotifications,
            'unreadCount' => $unreadCount,
            'latestNotification' => $latestNotification
        ]);
    }


}