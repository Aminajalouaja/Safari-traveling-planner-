<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Lieu;
use App\Models\Activite;
use App\Models\Voyage;

class AdminController extends Controller

// controller pour le count les users et activies .. aussi afficher les 5 derniers users et voyages dans le dashboard admin 
{
    public function dashboard()
    {
        $stats = [
            'total_users'     => User::where('role', 'user')->count(),
            'total_lieux'     => Lieu::count(),
            'total_activites' => Activite::count(),
            'total_voyages'   => Voyage::count(),
            'lieux_inactifs'  => Lieu::where('est_actif', false)->count(),
        ];

        $recentUsers = User::where('role', 'user')->latest()->limit(5)->get();
        $recentVoyages = Voyage::with('user')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentVoyages'));
    }
}