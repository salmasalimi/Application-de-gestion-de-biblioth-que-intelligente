@extends('layouts.app')

@section('title', 'Liste des Avis')

@section('contents')
<h1>Liste des Avis</h1>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Utilisateur</th>
            <th>Livre</th>
            <th>Note</th>
            <th>Commentaire</th>
            <th>Date de Publication</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($avis as $avi)
        <tr>
            <td>{{ $avi->id }}</td>
            <td>{{ $avi->user->name ?? 'Utilisateur inconnu' }}</td>
            <td>{{ $avi->livre->titre ?? 'Livre inconnu' }}</td>
            <td>{{ $avi->note }}</td>
            <td>{{ $avi->commentaire }}</td>
            <td>{{ $avi->date_publication }}</td>
            <td>
                <a href="{{ route('avis.edit', $avi->id) }}" class="btn btn-warning btn-sm">Edit</a>
            </td>
            <td>
                <form action="{{ route('avis.destroy', $avi->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet avis ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection