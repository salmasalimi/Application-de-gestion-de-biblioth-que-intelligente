<?php

namespace App\Http\Controllers;

use App\Models\User; // Assurez-vous d'importer le modèle User
use Illuminate\Http\Request;

class userController extends Controller
{
    /**
     * Affiche la liste des utilisateurs.
     */


     
    public function index()
    {
        $users = User::all(); // Récupérer tous les utilisateurs
        return view('users.index', compact('users')); // Retourner la vue avec les utilisateurs
    }
   
   
public function create()
{
    return view('users.create');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8',
        'type' => 'required|in:admin,etudiant', // Validation pour le type
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'type' => $request->type, // au lieu de 'role'
 // Enregistrement du type dans la colonne "role"
    ]);

    return redirect()->route('users')->with('success', 'Utilisateur ajouté avec succès.');
}


public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users,email,' . $id,
        'password' => 'nullable|string|min:8',
        'type' => 'required|in:admin,etudiant',
    ]);

    $user = User::findOrFail($id);
    $user->name = $request->name;
    $user->email = $request->email;

    if ($request->filled('password')) {
        $user->password = bcrypt($request->password);
    }

    $user->type = $request->type; // au lieu de $user->role

    $user->save();

    return redirect()->route('users')->with('success', 'Utilisateur mis à jour avec succès.');
}


public function destroy($id)
{
    $user = User::findOrFail($id); // Trouver l'utilisateur par son ID
    $user->delete(); // Supprimer l'utilisateur

    return redirect()->route('users')->with('success', 'Utilisateur supprimé avec succès.');
}
}