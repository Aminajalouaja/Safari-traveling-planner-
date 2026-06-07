<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

// controller qui afficher les users dans le panneau admin et aussin bloquer et debloquer es users 

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role', ['user', 'blocked'])
    ->latest()
    ->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function block(User $user)
    {
        // Toggle blocked by changing role
        if ($user->role === 'blocked') {
            $user->update(['role' => 'user']);
            $message = "Compte de {$user->name} débloqué.";
        } else {
            $user->update(['role' => 'blocked']);
            $message = "Compte de {$user->name} bloqué.";
        }

        return back()->with('success', $message);
    }
}