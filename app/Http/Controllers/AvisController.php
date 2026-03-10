<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use App\Models\Avis;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function store(Request $request, $livreId)
    {
        $request->validate([
            'commentaire' => 'required|string|max:500',
            'note' => 'required|integer|between:1,5',
        ]);

        $livre = Livre::findOrFail($livreId);
        
        $livre->avis()->create([
            'user_id' => auth()->id(), // Assuming authentication
            'livre_id' => $livre->id,
            'note' => $request->note,
            'commentaire' => $request->commentaire,
            'date_avis' => now(),
        ]);

        return redirect()->back()->with('success', 'Avis ajouté avec succès!');
    }
}