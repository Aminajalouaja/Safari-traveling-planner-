<?php

namespace App\Http\Controllers;

use App\Models\Voyage;
use App\Models\Lieu;
use App\Models\ProgrammeVisite;
use App\Models\Jour;
use App\Models\NotificationCustom;
use App\Mail\PlanningReadyMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    // redirect to voage show page 
    public function show(Voyage $voyage)
    {
        return redirect()->route('voyage.show', $voyage);
    }

    // this  fuction do auto laning system 
    public function generer(Request $request, Voyage $voyage)
    {
        // only the owner of voyage can generate the porgramme 
        abort_if($voyage->user_id !== auth()->id(), 403);

        $lieuxIds = $request->validate([
            'lieux_ids'   => 'required|array|min:1',
            'lieux_ids.*' => 'exists:lieux,id',// each id have to be in db 
        ])['lieux_ids'];

        // Delete old programme
        $voyage->programmeVisite()->delete();

        // Create new programme
        $programme = ProgrammeVisite::create(['voyage_id' => $voyage->id]);

        // selecter les lieux 
        $lieux = Lieu::whereIn('id', $lieuxIds)->get();

        // Distribute all selected lieux across days evenly
        $nombreJours = $voyage->nombre_jours;
        // deviser les leux par nomber des jours 
        $lieuxParJour = ceil($lieux->count() / $nombreJours) ?: 1;
        // deviser les leux par les groupes chuck mean deviser par groupe 
        $chunkedLieux = $lieux->chunk($lieuxParJour);

        // loop avec nb jour et id programme 
        for ($day = 1; $day <= $nombreJours; $day++) {
            $jour = Jour::create([
                'programme_visite_id' => $programme->id,
                'numero_jour'         => $day,
            ]);

            $ordre = 1;
            // get the leux for theis day chunked 
            $lieuxPourCeJour = $chunkedLieux->get($day - 1, collect());

            // devise le temps 
            foreach ($lieuxPourCeJour as $lieu) {
                $creneau = match($ordre) {
                    1 => 'matin',
                    2 => 'midi',
                    default => 'apres-midi'
                };
// connect the leux with jour with table pivot et ajouter order to canoux 
                $jour->lieux()->attach($lieu->id, [
                    'ordre'   => $ordre++,
                    'creneau' => $creneau,
                ]);
            }
        }

        // Send Planning Ready Notification 
        try {
            $voyage->load('user');
            NotificationCustom::envoyerA($voyage->user_id, "Votre programme pour le voyage à " . $voyage->destination . " est prêt ! 🗺️");

        } catch (\Exception $e) {
            Log::error("Failed to send planning ready notification: " . $e->getMessage());
        }

        return redirect()->route('programme.show', $voyage)
                         ->with('success', 'Programme généré !');
    }




    public function supprimerLieu(Request $request)
    {
        $validated = $request->validate([
            'lieu_id' => 'required|exists:lieux,id',
            'jour_id' => 'required|exists:jours,id',
        ]);
// bring the lieu and jour 
        $lieu = Lieu::findOrFail($validated['lieu_id']);
        $jour = Jour::findOrFail($validated['jour_id']);
        $this->checkJourOwnership($jour);// just the user can mofidier the rpogramme 

        $jour->removeLieu($lieu);// delet the relation between liec and jour 
        $jour->programmeVisite->update(['est_modifie' => true]);

        return response()->json(['success' => true]);
    }




    public function togglePublic(Request $request, Voyage $voyage)
    {
        abort_if($voyage->user_id !== auth()->id(), 403);
        $voyage->update(['is_shared' => !$voyage->is_shared]);
        return back()->with('success', $voyage->is_shared ? 'Voyage partagé !' : 'Voyage rendu privé.');
    }


    public function ajouterLieu(Request $request)
    {
        $validated = $request->validate([
            'lieu_id' => 'required|exists:lieux,id',
            'jour_id' => 'required|exists:jours,id',
        ]);

        $lieu = Lieu::findOrFail($validated['lieu_id']);
        $jour = Jour::findOrFail($validated['jour_id']);
        $this->checkJourOwnership($jour);

        $jour->addLieu($lieu);
        $jour->programmeVisite->update(['est_modifie' => true]);

        return response()->json(['success' => true]);
    }

    // public function modifierLieu(Request $request)
    // {
    //     $validated = $request->validate([
    //         'old_lieu_id' => 'required|exists:lieux,id',
    //         'new_lieu_id' => 'required|exists:lieux,id',
    //         'jour_id'     => 'required|exists:jours,id',
    //     ]);

    //     $jour = Jour::findOrFail($validated['jour_id']);
    //     $this->checkJourOwnership($jour);

    //     // Replace old lieu with new lieu
    //     $jour->lieux()->detach($validated['old_lieu_id']);
    //     $jour->addLieu(Lieu::find($validated['new_lieu_id']));
        
    //     $jour->programmeVisite->update(['est_modifie' => true]);

    //     return response()->json(['success' => true]);
    // }


// Simulated weather for each day gives fake data 
    private function getMeteoData(Voyage $voyage): array
    {
        
        $conditions = [
            ['label' => 'Ensoleillé',   'icon' => '☀️',  'temp_min' => 20, 'temp_max' => 28],
            ['label' => 'Nuageux',      'icon' => '⛅',  'temp_min' => 15, 'temp_max' => 22],
            ['label' => 'Légère pluie', 'icon' => '🌦️', 'temp_min' => 12, 'temp_max' => 18],
            ['label' => 'Ciel clair',   'icon' => '🌤️', 'temp_min' => 18, 'temp_max' => 25],
        ];

        $meteo = [];
        for ($i = 1; $i <= $voyage->nombre_jours; $i++) {
            // assign weather condition 
            $meteo[$i] = $conditions[($i - 1) % count($conditions)];
        }
        return $meteo;
    }

    private function checkJourOwnership(Jour $jour): void
    {
        // only the owner can modifer and delete the porgramme 
        abort_if($jour->programmeVisite->voyage->user_id !== auth()->id(), 403);
    }
}