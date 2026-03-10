@extends('layouts.etudiant')

@section('contents')
<div class="container py-4">
    <h2 class="mb-4 text-center">📊 Tableau de bord étudiant</h2>

    <div class="alert alert-info text-center">
        Bienvenue, <strong>{{ auth()->user()->name }}</strong> ! Voici un aperçu de votre compte.
    </div>

<div class="row justify-content-center text-center">
    <!-- Livres disponibles -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0 bg-gradient bg-primary text-white">
            <div class="card-body">
                <h5 class="card-title">📚 Livres disponibles</h5>
                <p class="display-6 fw-bold">{{ $totalLivres }}</p>
            </div>
        </div>
    </div>

    <!-- Mes emprunts -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0 bg-success text-white">
            <div class="card-body">
                <h5 class="card-title">📖 Mes emprunts</h5>
                <p class="display-6 fw-bold">{{ $mesEmprunts }}</p>
            </div>
        </div>
    </div>

    <!-- Emprunts actifs -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card shadow-sm border-0 bg-warning text-white">
            <div class="card-body">
                <h5 class="card-title">🔄 Emprunts actifs</h5>
                <p class="display-6 fw-bold">{{ $empruntsActifs }}</p>
            </div>
        </div>
    </div>
</div>
        <!-- Dernier emprunt -->
        @if ($dernierEmprunt)
    <div class="row justify-content-center">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card shadow-sm border-0 bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">🕒 Dernier emprunt</h5>
                    <p class="fw-bold">{{ $dernierEmprunt->livre->titre }}</p>
                    <small>📅 {{ \Carbon\Carbon::parse($dernierEmprunt->date_emprunt)->format('d/m/Y') }}</small>
                </div>
            </div>
        </div>
    </div>
    @endif
   
</div>
@endsection
