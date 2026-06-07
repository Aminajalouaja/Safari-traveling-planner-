<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // contain the principal pages 
    public function home()
    {
        return view('landing-page');
    }

    public function blog()
    {
        return view('pages.blog');
    }

    public function contact()
    {
        return view('pages.contact');
    }








    

    public function contactSend(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|min:10|max:2000',
        ]);

        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            \App\Models\NotificationCustom::envoyerA(
                $admin->id,
                "Nouveau message de contact de {$request->name} ({$request->email})."
            );
        }

        //
        return back()->with('success', '✅ Merci ' . $request->name . ' ! Votre message a bien été envoyé. Nous vous répondrons sous 24h.');
    }
}
