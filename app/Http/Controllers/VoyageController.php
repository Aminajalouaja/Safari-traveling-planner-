<?php

namespace App\Http\Controllers;

use App\Models\Voyage;
use App\Models\Lieu;
use App\Models\Activite;
use Illuminate\Http\Request;

class VoyageController extends Controller
{
    
    public function create()
    {
        return view('voyage.create');
    }

    // Save the voyage and redirect to suggestions
    public function store(Request $request)
{
    $validated = $request->validate([
        'destination'  => 'required|string|min:2|max:100',
        'budget'       => 'required|numeric|min:1',
        'nombre_jours' => 'required|integer|min:1|max:30',
        'type_voyage'  => 'nullable|string|in:loisir,aventure,culturel,detente',
        'date_debut'   => 'required|date|after_or_equal:today',
    ]);

    $validated['user_id']    = auth()->id();
    $validated['type_voyage'] = $validated['type_voyage'] ?? 'loisir';
    // calculate the end date based on start date
    // carbon bibloi permet de gerer les date   
    $validated['date_fin']   = \Carbon\Carbon::parse($validated['date_debut'])
                                    ->addDays($validated['nombre_jours'] - 1)
                                    ->format('Y-m-d');

    $voyage = Voyage::create($validated);

    return redirect()->route('voyage.show', $voyage);
}
    // Show the full voyage detail (itinerary if generated, else selection form)
    public function show(Voyage $voyage)
    {
        abort_if($voyage->user_id !== auth()->id(), 403);


        // Load programme with all days and places
        $programme = $voyage->programmeVisite()
        ->with('jours.lieux')
        ->first();

        // Always load places for the selection tab
        $lieux = Lieu::actif()
            ->destination($voyage->destination)
            ->budget($voyage->budget)
            ->orderBy('categorie')
            ->get();


            //suggest activities based on destination and budget 
        $activites = \App\Models\Activite::where('destination', $voyage->destination)
    ->where('prix', '<=', $voyage->budget)
    ->get();
        return view('voyage.show', compact('voyage', 'programme', 'lieux', 'activites'));
    }

    // List all voyages for the logged-in user
    public function index()
    {
        $voyages = auth()->user()->voyages()->latest()->get();
        return view('voyage.index', compact('voyages'));
    }

    // Delete a voyage
    public function destroy(Voyage $voyage)
    {
        abort_if($voyage->user_id !== auth()->id(), 403);
        $voyage->delete();
        return redirect()->route('voyage.index')
                         ->with('success', 'Voyage supprimé avec succès.');
    }
}