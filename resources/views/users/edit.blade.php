
@extends('layouts.app')

@section('title', 'Modifier un Utilisateur')

@section('contents')
<div class="container">
    <h1>Modifier un Utilisateur</h1>
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Mot de passe</label>
            <input type="password" class="form-control" id="password" name="password">
            <small>Laissez vide pour ne pas modifier le mot de passe.</small>
        </div>
        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <select class="form-control" id="type" name="type" required>
                <option value="admin" {{ $user->type === 'admin' ? 'selected' : '' }}>Administrateur</option>
                <option value="etudiant" {{ $user->type === 'etudiant' ? 'selected' : '' }}>Étudiant</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Modifier</button>
    </form>
</div>
@endsection