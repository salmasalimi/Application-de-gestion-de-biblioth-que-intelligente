<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;   // Import Auth facade
use App\Models\Livre;                  // Import Livre model
use App\Models\Emprunt;                // Import Emprunt model

class EtudiantController extends Controller
{
    public function index()
    {
        if (!Auth::check() || Auth::user()->type !== 'etudiant') {
            abort(403, 'Accès refusé.');
        }

        return view('etudiant.panel');
    }
   
  
public function dashboard()
{
    $user = Auth::user();
    if (!$user) {
        abort(403, 'Accès refusé. Veuillez vous connecter.');
    }

    $totalLivres = Livre::count();
    $mesEmprunts = Emprunt::where('user_id', $user->id)->count();
    $empruntsActifs = Emprunt::where('user_id', $user->id)
                             ->whereNull('date_retour_prevue')
                             ->count();
    $dernierEmprunt = Emprunt::where('user_id', $user->id)
                              ->latest()
                              ->first();

    return view('etudiant.panel', compact('totalLivres', 'mesEmprunts', 'empruntsActifs', 'dernierEmprunt'));
}

// Ajout de la méthode recommendation
public function recommendation()
{
    $livres = Livre::take(5)->get();
    return view('etudiant.recommendation', compact('livres'));
}
}
