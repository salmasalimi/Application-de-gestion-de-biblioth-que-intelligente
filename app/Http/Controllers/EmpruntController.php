<?php

namespace App\Http\Controllers;

use App\Models\Emprunt;
use App\Models\User;
use App\Models\Livre;
use Illuminate\Http\Request;

class EmpruntController extends Controller
{

public function index()
{
    // Récupère tous les emprunts avec les infos utilisateur et livre
    $emprunts = Emprunt::with(['livre', 'user'])->get();

    return view('emprunts.index', compact('emprunts'));
}

// ...existing code...

public function mesEmprunts()
{
    $user = auth()->user();

    // Récupère tous les emprunts de l'utilisateur connecté avec les infos du livre
    $emprunts = Emprunt::with('livre')
        ->where('user_id', $user->id)
        ->get()
        ->map(function($emprunt) {
            // On ajoute les infos du livre directement pour la vue
            $livre = $emprunt->livre;
            $livre->pivot = (object)[
                'date_emprunt' => $emprunt->date_emprunt,
                'date_retour_prevue' => $emprunt->date_retour_prevue,
                'date_retour_effective' => $emprunt->date_retour_effective,
                'penalite' => $emprunt->penalite,
            ];
            return $livre;
        });

    return view('etudiant.emprunts', compact('emprunts'));
}

    public function emprunter(Request $request)
{
    $livreId = $request->input('livre_id');
    $livre = Livre::findOrFail($livreId);

    // Vérifier disponibilité
    if ($livre->quantite < 1) {
        return back()->with('error', 'Ce livre n\'est plus disponible');
    }

    // Créer l'emprunt
    Emprunt::create([
        'user_id' => auth()->id(),
        'livre_id' => $livre->id,
        'date_emprunt' => now(),
        'date_retour_prevue' => now()->addWeeks(2),
    ]);

    $livre->decrement('quantite');

    return back()->with('success', 'Livre emprunté avec succès!');
}
  public function store(Request $request)
{
    $validated = $request->validate([
        'titre' => 'required|string|max:255',
        'auteur' => 'required|string|max:255',
        'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        'quantite' => 'required|integer|min:1',
        'description' => 'required|string|max:1000',
    ]);

    $photoPath = $request->file('photo')->store('livres', 'public');

    Livre::create([
        'titre' => $validated['titre'],
        'auteur' => $validated['auteur'],
        'photo' => $photoPath,
        'quantite' => $validated['quantite'],
        'description' => $validated['description'],
        'disponible' => $validated['quantite'] > 0 ? 1 : 0,
    ]);

    return redirect()->route('etudiant.emprunts')->with('success', 'Livre ajouté avec succès !');
}
public function update(Request $request, $id)
{
    $request->validate([
        'user_id' => 'required|exists:users,id',
        'livre_id' => 'required|exists:livres,id',
        'date_emprunt' => 'required|date',
        'date_retour_prevue' => 'required|date',
        'date_retour_effective' => 'nullable|date',
        'penalite' => 'required|integer|min:0',
    ]);

    $emprunt = Emprunt::findOrFail($id);

    $emprunt->user_id = $request->user_id;
    $emprunt->livre_id = $request->livre_id;
    $emprunt->date_emprunt = $request->date_emprunt;
    $emprunt->date_retour_prevue = $request->date_retour_prevue;
    $emprunt->date_retour_effective = $request->date_retour_effective;
    $emprunt->penalite = $request->penalite;

    $emprunt->save();

    return redirect()->route('emprunts.index')->with('success', 'Emprunt mis à jour avec succès !');
}

public function edit($id)
{
    $emprunt = Emprunt::findOrFail($id);
    $users = User::all();
    $livres = Livre::all();
    return view('emprunts.edit', compact('emprunt', 'users', 'livres'));
}
}