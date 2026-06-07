<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activite;
use Illuminate\Http\Request;

//les element de crud pour les activités dans le panneau admin 

class AdminActiviteController extends Controller
{
    public function index()
    {
        $activites = Activite::orderBy('destination')->orderBy('nom')->paginate(15);
        return view('admin.activites.index', compact('activites'));
    }

    public function create()
    {
        return view('admin.activites.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'         => 'required|string|max:100',
            'type'        => 'required|in:culturel,sport,detente',
            'prix'        => 'required|numeric|min:0',
            'horaire'     => 'nullable|string',
            'description' => 'nullable|string',
            'destination' => 'required|string|max:100',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'est_actif'   => 'boolean',
        ]);

        Activite::create($validated);

        return redirect()->route('admin.activites.index')
                         ->with('success', 'Activité ajoutée avec succès.');
    }

    public function edit(Activite $activite)
    {
        return view('admin.activites.edit', compact('activite'));
    }

    public function update(Request $request, Activite $activite)
    {
        $validated = $request->validate([
            'nom'         => 'required|string|max:100',
            'type'        => 'required|in:culturel,sport,detente',
            'prix'        => 'required|numeric|min:0',
            'horaire'     => 'nullable|string',
            'description' => 'nullable|string',
            'destination' => 'required|string|max:100',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
            'est_actif'   => 'boolean',
        ]);

        $activite->update($validated);

        return redirect()->route('admin.activites.index')
                         ->with('success', 'Activité modifiée avec succès.');
    }

    public function destroy(Activite $activite)
    {
        $activite->delete();
        return redirect()->route('admin.activites.index')
                         ->with('success', 'Activité supprimée avec succès.');
    }

    
}