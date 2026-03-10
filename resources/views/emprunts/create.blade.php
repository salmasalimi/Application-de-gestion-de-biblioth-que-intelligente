
@extends('layouts.app')

@section('title', 'Ajouter un emprunt')

@section('contents')
<h1 class="mb-4">Ajouter un emprunt</h1>

<form action="{{ route('emprunts.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="user_id" class="form-label">Utilisateur</label>
        <select name="user_id" id="user_id" class="form-control" required>
            <option value="">Sélectionnez un utilisateur</option>
            @foreach ($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="livre_id" class="form-label">Livre</label>
        <select name="livre_id" id="livre_id" class="form-control" required>
            <option value="">Sélectionnez un livre</option>
            @foreach ($livres as $livre)
            <option value="{{ $livre->id }}">{{ $livre->titre }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="date_emprunt" class="form-label">Date d'emprunt</label>
        <input type="date" name="date_emprunt" id="date_emprunt" class="form-control" required>
    </div>
    
    <div class="mb-3">
        <label for="date_retour_prevue" class="form-label">Date de retour prévue</label>
        <input type="date" name="date_retour_prevue" id="date_retour_prevue" class="form-control">
    </div>

    <div class="mb-3">
        <label for="date_retour_effective" class="form-label">Date de retour effective</label>
        <input type="date" name="date_retour_effective" id="date_retour_effective" class="form-control"> 
    </div>

    <button type="submit" class="btn btn-primary">Ajouter</button>
</form>
@endsection