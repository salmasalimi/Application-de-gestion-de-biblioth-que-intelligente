@extends('layouts.app')

@section('title', 'Edit Emprunt')

@section('contents')
<h1 class="mb-0">Edit Emprunt</h1>
<hr />

<form action="{{ route('emprunts.update', $emprunt->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <div class="col">
            <label for="user_id" class="form-label">Utilisateur</label>
            <select class="form-control" id="user_id" name="user_id" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $emprunt->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col">
            <label for="livre_id" class="form-label">Livre</label>
            <select class="form-control" id="livre_id" name="livre_id" required>
                @foreach($livres as $livre)
                    <option value="{{ $livre->id }}" {{ $emprunt->livre_id == $livre->id ? 'selected' : '' }}>
                        {{ $livre->titre }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col">
            <label for="date_emprunt" class="form-label">Date d'emprunt</label>
            <input type="date" class="form-control" id="date_emprunt" name="date_emprunt" value="{{ $emprunt->date_emprunt }}" required>
        </div>

        <div class="col">
            <label for="date_retour_prevue" class="form-label">Date retour prévue</label>
            <input type="date" class="form-control" id="date_retour_prevue" name="date_retour_prevue" value="{{ $emprunt->date_retour_prevue }}" required>
        </div>

        <div class="col">
            <label for="date_retour_effective" class="form-label">Date retour effective</label>
            <input type="date" class="form-control" id="date_retour_effective" name="date_retour_effective" value="{{ $emprunt->date_retour_effective }}">
        </div>

        <div class="col">
            <label for="penalite" class="form-label">Pénalité</label>
            <input type="number" class="form-control" id="penalite" name="penalite" value="{{ $emprunt->penalite }}" min="0" required>
        </div>
    </div>

    <div class="row">
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </div>
</form>
@endsection
