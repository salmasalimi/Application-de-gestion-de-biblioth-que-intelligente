<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\Request;

class RechercheLivre extends Controller
{
    public function rechercher()
    {
        if (!auth()->check() || auth()->user()->type !== 'etudiant') {
            abort(403, 'Accès refusé. Réservé aux étudiants.');
        }

        $livres = Livre::all(); 
        return view('etudiant.rechercher', compact('livres'));
    }
}

