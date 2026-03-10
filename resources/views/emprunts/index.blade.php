
@extends('layouts.app')

@section('title', 'Liste des emprunts')

@section('contents')
<h1 class="mb-4">Liste des emprunts</h1>
<a href="{{ route('emprunts.create') }}" class="btn btn-primary mb-3">Ajouter un emprunt</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Utilisateur</th>
            <th>Livre</th>
            <th>Date d'emprunt</th>
            <th>Date de retour prévue</th>
            <th>Date de retour effective</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($emprunts as $emprunt)
        <tr>
            <td>{{ $emprunt->user->name }}</td>
            <td>{{ $emprunt->livre->titre }}</td>
            <td>{{ $emprunt->date_emprunt }}</td>
            <td>{{ $emprunt->date_retour_prevue ?? 'Non défini' }}</td>
            <td>{{ $emprunt->date_retour_effective ?? 'Non retourné' }}</td>
            <td>
                
                                    <a href="{{ route('emprunts.edit', $emprunt->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                

                <form action="{{ route('emprunts.destroy', $emprunt->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection