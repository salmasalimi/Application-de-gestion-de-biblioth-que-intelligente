
@extends('layouts.app')
@section('title', '')
@section('contents')
<h1 class="mb-0">Ajouter un livre</h1>
<hr />
<form action="{{route('livres.store')}}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-4">
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" class="form-control" id="titre" name="titre" placeholder="Titre du livre" required>
            </div>
            <div class="col-md-6">
                <label for="auteur" class="form-label">Auteur</label>
                <input type="text" class="form-control" id="auteur" name="auteur" placeholder="Auteur du livre" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="photo" class="form-label">Photo</label>
                <input type="file" class="form-control" id="photo" name="photo" required>
            </div>
            <div class="col-md-6">
                <label for="quantite" class="form-label">Quantité</label>
                <input type="number" class="form-control" id="quantite" name="quantite" placeholder="Quantité en stock" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Description du livre" required></textarea>
            </div>
        </div>
        <div class="row">
            <div class="d-grid col-12">
                <button type="submit" class="btn btn-primary">Ajouter</button>
            </div>
        </div>
    </div>
</form>
@endsection