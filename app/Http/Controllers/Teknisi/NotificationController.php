<?php

namespace App\Http\Controllers\Teknisi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Mark all notifications as read
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markAllAsRead()
    {
        $technician = Auth::guard('technician')->user();
        $technician->unreadNotifications->markAsRead();
        
        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca');
    }

    /**
     * Mark a specific notification as read
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function markAsRead(Request $request)
    {
        $technician = Auth::guard('technician')->user();
        
        if ($request->has('notification_id')) {
            $notification = $technician->notifications()->where('id', $request->notification_id)->first();
            
            if ($notification) {
                $notification->markAsRead();
            }
        }
        
        return redirect()->back();
    }
}