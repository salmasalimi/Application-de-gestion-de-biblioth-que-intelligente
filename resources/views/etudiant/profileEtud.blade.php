@extends('layouts.etudiant')

@section('contents')
<div class="container ">
    <h1 class="mb-4">Mon Profile</h1> <!-- Titre centré -->

    <div class="card shadow-sm">
        <div class="card-body text-center">
            <!-- Photo centrée en haut -->
            @if(auth()->user()->photo)
                <img src="{{ asset('storage/' . auth()->user()->photo) }}" 
                     alt="Photo de profil" 
                     class="img-thumbnail rounded-circle mb-3"
                     style="width: 150px; height: 150px; object-fit: cover;">
            @else
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 150px; height: 150px;">
                    <i class="fas fa-user fa-3x text-secondary"></i>
                </div>
            @endif

            <!-- Nom de l'étudiant sous la photo -->
            <h2 class="mb-4">{{ auth()->user()->name }}</h2>

            <div class="row justify-content-center">
                <div class="col-md-5">
                    <!-- Informations personnelles -->
                    <div class="mb-4 text-start">
                        <h3 class="h5 text-primary mb-3">Informations personnelles</h3>
                        <p><strong>Email :</strong> {{ auth()->user()->email }}</p>
                        <p><strong>Inscrit depuis :</strong> {{ auth()->user()->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>

                <div class="col-md-5">
                    <!-- Informations académiques -->
                    <div class="mb-4 text-start">
                        <h3 class="h5 text-primary mb-3">Informations académiques</h3>
                        <p><strong>Niveau :</strong> {{ auth()->user()->niveau ?? 'Non renseigné' }}</p>
                        <p><strong>Site :</strong> {{ auth()->user()->site ?? 'Non renseigné' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer bg-light text-center">
            <small class="text-muted">
                Dernière mise à jour : {{ auth()->user()->updated_at->format('d/m/Y à H:i') }}
            </small>
        </div>
    </div>
</div>
@endsection

