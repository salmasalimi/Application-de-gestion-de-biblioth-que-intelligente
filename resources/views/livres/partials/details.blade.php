
<div class="card mb-4 shadow" style="max-width: 600px; margin: 0 auto;">
    <div class="row g-0">
        <div class="col-md-4 d-flex align-items-center justify-content-center">
            <img src="{{ asset('storage/' . $livre->photo) }}" alt="Couverture de {{ $livre->titre }}" class="img-fluid rounded-start" style="max-height: 200px;">
        </div>
        <div class="col-md-8">
            <div class="card-body">
                <h3 class="card-title">{{ $livre->titre }}</h3>
                <p class="card-text"><strong>Auteur :</strong> {{ $livre->auteur }}</p>
                <p class="card-text"><strong>Quantité disponible :</strong> {{ $livre->quantite }}</p>
                <p class="card-text"><strong>Description :</strong> {{ $livre->description }}</p>
                <form action="{{ route('livres.emprunter', $livre->id) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-primary">Confirmer l'emprunt</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Section des avis -->
<div class="card mt-4">
    <div class="card-header">
        <i class="fas fa-comment-alt"></i> Les avis étudiants
    </div>
    <div class="card-body">
        @forelse($livre->avis as $avis)
            <div class="mb-3 border-bottom pb-2">
                <div>
                    <strong>{{ optional($avis->etudiant)->name ?? 'Étudiant inconnu' }}</strong>
                    <span class="text-warning">
                        @for($i = 0; $i < $avis->note; $i++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </span>
                </div>
                <div>
                    <p class="mb-1">"{{ $avis->commentaire }}"</p>
                    <small class="text-muted">{{ $avis->created_at->format('d/m/Y') }}</small>
                </div>
            </div>
        @empty
            <div class="text-center text-muted">
                <i class="far fa-comment-dots"></i>
                <p>Soyez le premier à donner votre avis</p>
            </div>
        @endforelse
    </div>
</div>