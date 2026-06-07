<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    // user dashboard  that contain the user info 
    public function index()
    {
        $user    = auth()->user();
        $voyages = $user->voyages()->latest()->with('programmeVisite')->get();
        
        // Fetch recent activities (trips created lately)
        $recentActivities = $user->voyages()
            ->latest()
            ->limit(5)
            ->get()
            ->map(function($voyage) {
                return [
                    'type' => 'trip_created',
                    'title' => 'Nouveau voyage à ' . $voyage->destination,
                    'date' => $voyage->created_at,
                    'icon' => '✈'
                ];
            });

        // bring the voyage that user shared 
        $sharedActivities = $user->voyages()
            ->where('is_shared', true)
            ->latest()
            ->limit(3)
            ->get()
            ->map(function($voyage) {
                return [
                    'type' => 'trip_shared',
                    'title' => 'Vous avez partagé votre voyage à ' . $voyage->destination,
                    'date' => $voyage->updated_at,
                    'icon' => '🌍'
                ];
            });
// concat with two tables voyage created and voyage shared 
        $activities = $recentActivities
        ->concat($sharedActivities)
        ->sortByDesc('date')
        ->take(5);


        // count for the statics of the user dahsboard 
        $stats = [
            'total_trips'       => $voyages->count(),
            'total_days'        => $voyages->sum('nombre_jours'),
            'destinations'      => $voyages->pluck('destination')->unique()->count(),
            'shared_trips'      => $voyages->where('is_shared', true)->count(),
        ];

        $latestNotifications = $user->notifications_custom()->latest()->limit(3)->get();

        return view('user-dashboard', compact('voyages', 'stats', 'activities', 'latestNotifications'));
    }
}
