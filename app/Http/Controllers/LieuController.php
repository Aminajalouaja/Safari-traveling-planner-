<?php

namespace App\Http\Controllers;

use App\Models\Lieu;
use Illuminate\Http\Request;

class LieuController extends Controller
{
    // afficher la list des lieux actif 
    public function index(Request $request){
    
    $lieux = Lieu::actif()
        ->orderBy('nom')
        ->paginate(12);

    return view('lieux.index', compact('lieux'));
}
    

    public function show(Lieu $lieu)
    {
        abort_if(!$lieu->est_actif, 404);
        return view('lieux.show', compact('lieu'));
    }
}