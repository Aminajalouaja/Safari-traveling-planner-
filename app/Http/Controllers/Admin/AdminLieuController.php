<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lieu;
use App\Models\NotificationCustom;
use App\Models\User;
use Illuminate\Http\Request;

//les element de crud pour les lieux dans le panneau admin 

class AdminLieuController extends Controller
{
    public function index()
    {
        $lieux = Lieu::orderBy('destination')->orderBy('nom')->paginate(15);
        return view('admin.lieux.index', compact('lieux'));
    }

    public function create()
    {
        return view('admin.lieux.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nom'               => 'required|string|max:100',
            'categorie'         => 'required|in:touristique,restaurant,musee,loisir',
            'description'       => 'nullable|string',
            'prix'              => 'required|numeric|min:0',
            'latitude'          => 'required|numeric',
            'longitude'         => 'required|numeric',
            'horaire_ouverture' => 'nullable|string',
            'horaire_fermeture' => 'nullable|string',
            'destination'       => 'required|string|max:100',
            'est_actif'         => 'boolean',
        ]);

        Lieu::create($validated);

        return redirect()->route('admin.lieux.index')
                         ->with('success', 'Lieu ajouté avec succès.');
    }

    public function edit(Lieu $lieu)
    {
        return view('admin.lieux.edit', compact('lieu'));
    }

    public function update(Request $request, Lieu $lieu)
    {
        $validated = $request->validate([
            'nom'               => 'required|string|max:100',
            'categorie'         => 'required|in:touristique,restaurant,musee,loisir',
            'description'       => 'nullable|string',
            'prix'              => 'required|numeric|min:0',
            'latitude'          => 'required|numeric',
            'longitude'         => 'required|numeric',
            'horaire_ouverture' => 'nullable|string',
            'horaire_fermeture' => 'nullable|string',
            'destination'       => 'required|string|max:100',
        ]);

        $lieu->update($validated);

        return redirect()->route('admin.lieux.index')
                         ->with('success', 'Lieu modifié avec succès.');
    }

    public function destroy(Lieu $lieu)
    {
        // Notify all users who have this lieu in their programme
        $this->notifierUtilisateurs($lieu);
        $lieu->delete();

        return redirect()->route('admin.lieux.index')
                         ->with('success', 'Lieu supprimé et utilisateurs notifiés.');
    }

    // toggle lieu actif ou inactif 
    public function toggle(Lieu $lieu)
    {
        $lieu->update(['est_actif' => !$lieu->est_actif]);
        $status = $lieu->est_actif ? 'activé' : 'désactivé';

        return back()->with('success', "Lieu {$status} avec succès.");
    }


    // cette fonction est pour notifer les users qui ont lieu dans leur planning 
    private function notifierUtilisateurs(Lieu $lieu): void
    {
    
        $userIds = $lieu->jours()
            ->with('programmeVisite.voyage.user')
            ->get()
            ->map(fn($jour) => $jour->programmeVisite->voyage->user_id)
            ->unique();

        foreach ($userIds as $userId) {
            NotificationCustom::envoyerA(
                $userId,
                "Le lieu \"{$lieu->nom}\" a été supprimé de la plateforme et retiré de votre programme de visite."
            );
        }
    }
}