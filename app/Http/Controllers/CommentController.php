<?php

namespace App\Http\Controllers;

use App\Models\Voyage;
use App\Models\Comment;
use Illuminate\Http\Request;


// controller pour cree les commente et replays 
class CommentController extends Controller


{
    public function store(Request $request, Voyage $voyage)
    {
        $request->validate([
            'content'   => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:comments,id'
        ]);

        Comment::create([
            'user_id'   => auth()->id(),// id de user connecté 
            'voyage_id' => $voyage->id,// id de viyage 
            'content'   => $request->content,
            'parent_id' => $request->parent_id,
        ]);

        return back()->with('success', 'Votre message a été envoyé.');
    }
}
