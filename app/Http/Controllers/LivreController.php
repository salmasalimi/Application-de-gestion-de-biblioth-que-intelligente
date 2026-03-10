<?php

namespace App\Http\Controllers;

use App\Models\Livre;
use Illuminate\Http\Request;

class LivreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $livres = Livre::with(['emprunts', 'avis'])->latest()->get();
    
    // Ajoutez ceci temporairement pour le débogage
    \Log::info('Livres récupérés:', $livres->toArray());
    
    return view('livres.index', compact('livres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('livres.create');
    }

    /**
     * Store a newly created resource in storage.
     */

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

    return redirect()->route('livres.index')->with('success', 'Livre ajouté avec succès !');
}

    /**
     * Display the specified resource.
     */
 
public function show($id)
{
    $livre = Livre::with('avis.etudiant')->findOrFail($id);
    return view('livres.partials.details', compact('livre'));
}
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $livre = Livre::findOrFail($id); // Récupérer le livre par son ID
        return view('livres.edit', compact('livre'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'quantite' => 'required|integer|min:1',
        ]);
    
        $livre = Livre::findOrFail($id);
    
        // Mettre à jour les champs
        $livre->titre = $request->titre;
        $livre->auteur = $request->auteur;
        $livre->quantite = $request->quantite;
    
        if ($request->hasFile('photo')) {
            if ($livre->photo && \Storage::exists($livre->photo)) {
                \Storage::delete($livre->photo);
            }
            $photoPath = $request->file('photo')->store('livres', 'public');
            $livre->photo = $photoPath;
        }
    
        $livre->save();
    
        return redirect()->route('livres.index')->with('success', 'Livre mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $livre = Livre::findOrFail($id);
        if ($livre->photo && \Storage::exists($livre->photo)) {
            \Storage::delete($livre->photo);
        }
        $livre->delete();
        return redirect()->route('livres.index')->with('success', 'Livre supprimé avec succès !');
    }
public function search(Request $request)
{
    $query = $request->input('query');

    $livres = Livre::when($query, function($q) use ($query) {
                return $q->where('titre', 'like', "%$query%")
                         ->orWhere('auteur', 'like', "%$query%")
                         ->orWhere('description', 'like', "%$query%");
            })
            ->orderBy('titre')
            ->paginate(10);

    return view('etudiant.rechercher', compact('livres', 'query'));
}
    
}