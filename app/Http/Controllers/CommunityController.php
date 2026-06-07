<?php

namespace App\Http\Controllers;

use App\Models\Voyage;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
  // affticher les voyage partager dans la communite 
    public function index()
    {
        $plans = Voyage::partage()
            ->latest('shared_at')
            ->paginate(12);

        return view('community.index', compact('plans'));
    }


    // 
    public function share(Voyage $voyage)
    {
        // if the user not the owner of the viyage the abort with 403 forbidden 
        abort_if($voyage->user_id !== auth()->id(), 403);

    //update the voyage ti be shared with the community 
        $shareText = request('share_note', '');
        $voyage->update([
            'is_shared'  => true,
            'shared_at'  => now(),
            'share_note' => $shareText,
        ]);

        return back()->with('success', ' Votre voyage est maintenant partagé avec la communauté !');
    }

    // detaille de voyaege partger 
    public function show(Voyage $voyage)
    {
        // protection we allow only if voyage is shared or the yser is the owner 
        abort_if(!$voyage->is_shared && $voyage->user_id !== auth()->id(), 403);
// bring the whole structure of the progeramme 
        $programme = $voyage->programmeVisite?->load('jours.lieux');

        return view('community.show', compact('voyage', 'programme'));
    }
}
