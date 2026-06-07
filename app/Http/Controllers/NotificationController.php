<?php

namespace App\Http\Controllers;

use App\Models\NotificationCustom;

class NotificationController extends Controller
{
    // afficher les notification de user connected 
    public function index()
    {
        $notifications = auth()->user()
            ->notifications_custom()
            ->latest()
            ->get();

        return view('notifications.index', compact('notifications'));
    }


// marqye read notifcation 
    public function marquerLue(int $id)
    {// check if the notifcaion belong to the user and exist 
        $notification = NotificationCustom::where('user_id', auth()->id())
            ->findOrFail($id);

        $notification->update(['est_lue' => true]);

        return back()->with('success', 'Notification marquée comme lue.');
    }
}