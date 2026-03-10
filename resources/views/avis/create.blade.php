@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Ajouter un avis</h2>

    {{-- Affichage des erreurs globales --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('avis.store') }}">
        @csrf

        <div class="form-group mb-3">
            <label>Utilisateur</label>
            <select name="id_utilisateur" class="form-control">
                <option value="">-- Sélectionner un utilisateur --</option>
                @foreach($utilisateurs as $u)
                    <option value="{{ $u->id }}" {{ old('id_utilisateur') == $u->id ? 'selected' : '' }}>
                        {{ $u->name }}
                    </option>
                @endforeach
            </select>
            @error('id_utilisateur')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label>Livre</label>
            <select name="id_livre" class="form-control">
                <option value="">-- Sélectionner un livre --</option>
                @foreach($livres as $l)
                    <option value="{{ $l->id }}" {{ old('id_livre') == $l->id ? 'selected' : '' }}>
                        {{ $l->titre }}
                    </option>
                @endforeach
            </select>
            @error('id_livre')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label>Note (1 à 5)</label>
            <input type="number" name="note" value="{{ old('note') }}" min="1" max="5" class="form-control">
            @error('note')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label>Commentaire</label>
            <textarea name="commentaire" class="form-control" rows="4">{{ old('commentaire') }}</textarea>
            @error('commentaire')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label>Date de publication</label>
            <input type="date" name="date_publication" value="{{ old('date_publication') }}" class="form-control">
            @error('date_publication')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('avis.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection