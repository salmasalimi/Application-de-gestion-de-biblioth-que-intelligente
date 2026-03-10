@extends('layouts.app')

@section('title', 'Edit Livre')

@section('contents')
<h1 class="mb-0">Edit Livre</h1>
<hr />

<form action="{{ route('livres.update', $livre->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-4">
        <div class="col">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" class="form-control" id="titre" name="titre" placeholder="Titre du livre" value="{{ $livre->titre }}" required>
        </div>

        <div class="col">
            <label for="auteur" class="form-label">Auteur</label>
            <input type="text" class="form-control" id="auteur" name="auteur" placeholder="Auteur du livre" value="{{ $livre->auteur }}" required>
        </div>

        <div class="col">
            <label for="photo" class="form-label">Photo</label>
            <input type="file" class="form-control" id="photo" name="photo">
            @if ($livre->photo)
                <img src="{{ Storage::url($livre->photo) }}" alt="Photo actuelle" width="100">
            @endif
        </div>

        <div class="col">
            <label for="quantite" class="form-label">Quantité</label>
            <input type="number" class="form-control" id="quantite" name="quantite" placeholder="Quantité en stock" value="{{ $livre->quantite }}" required>
        </div>
    </div>

    <div class="row">
        <div class="d-grid">
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </div>
</form>
@endsection