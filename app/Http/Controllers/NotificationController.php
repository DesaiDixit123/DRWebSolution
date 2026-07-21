<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->guard('admin')->user()->notifications()->paginate(20);
        return view('Admin.Pages.Notifications.index', compact('notifications'));
    }

    public function markAsRead($id)
    {
        // Find notification on the user (admin)
        $notification = auth()->guard('admin')->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        return back()->with('success', 'Notification marked as read');
    }

    public function markAllAsRead()
    {
        auth()->guard('admin')->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'All notifications marked as read');
    }

    public function destroy($id)
    {
        $notification = auth()->guard('admin')->user()->notifications()->findOrFail($id);
        $notification->delete();
        return back()->with('success', 'Notification deleted');
    }
}
