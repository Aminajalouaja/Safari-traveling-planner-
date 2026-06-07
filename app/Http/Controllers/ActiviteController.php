<?php

namespace App\Http\Controllers;

use App\Models\Activite;
use Illuminate\Http\Request;

class ActiviteController extends Controller
{
    public function index(Request $request)
    {
        $activites = Activite::actif()
            ->when($request->destination, fn($q) => $q->destination($request->destination))
            ->when($request->type,        fn($q) => $q->type($request->type))
            ->when($request->budget,      fn($q) => $q->budget($request->budget))
            ->orderBy('nom')
            ->paginate(12);

        return view('activites.index', compact('activites'));
    }

    public function show(Activite $activite)
    {
        abort_if(!$activite->est_actif, 404);
        return view('activites.show', compact('activite'));
    }
}