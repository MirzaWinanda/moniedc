<?php

namespace App\Http\Controllers\Merchant;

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
        $merchant = Auth::guard('merchant')->user();
        $merchant->unreadNotifications->markAsRead();
        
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
        $merchant = Auth::guard('merchant')->user();
        
        if ($request->has('notification_id')) {
            $notification = $merchant->notifications()->where('id', $request->notification_id)->first();
            
            if ($notification) {
                $notification->markAsRead();
            }
        }
        
        return redirect()->back();
    }
}