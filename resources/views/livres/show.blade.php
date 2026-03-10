@extends('layouts.etudiant')

@section('contents')
    <div class="container livre-detail-container">
        <div class="book-header">
            <div class="book-image-section">
                <div class="book-image-wrapper">
                    <img src="{{ asset('storage/' . $livre->photo) }}" alt="Couverture de {{ $livre->titre }}" class="book-cover">
                </div>
            </div>
            <div class="book-details-section">
                <h2 class="book-title">{{ $livre->titre }}</h2>
                <div class="book-meta">
                    <p class="book-author"><i class="fas fa-user-edit"></i> <strong>Auteur :</strong> {{ $livre->auteur }}</p>
                    <p class="book-availability">
                        <span class="availability-tag">
                            <i class="fas fa-check-circle"></i> {{ $livre->quantite }} disponible(s)
                        </span>
                    </p>
                </div>
                <div class="book-description-frame">
                    <div class="description-header">
                        <i class="fas fa-book-open"></i>
                        <h5>Description</h5>
                    </div>
                    <div class="description-content">
                        <p>{{ $livre->description }}</p>
                    </div>
                </div>
               
<form action="{{ route('etudiant.emprunts', $livre->id) }}" method="POST">
    @csrf
    <button type="submit" class="borrow-button">Emprunter ce livre</button>
</form>
            </div>
        </div>

        <!-- Reviews and Review Form -->
        <div class="reviews-section">
            <!-- Cadre des avis -->
            <div class="reviews-frame">
                <div class="frame-header">
                    <i class="fas fa-comment-alt"></i>
                    <h4>Les avis étudiants</h4>
                </div>
                <div class="frame-body">
                    @forelse($livre->avis as $avis)
                        <div class="review-frame-item">
                            <div class="review-frame-header">
                                <div class="reviewer-info">
                                    <i class="fas fa-user-circle"></i>
                                 <strong>{{ optional($avis->etudiant)->name ?? 'Étudiant inconnu' }}</strong>


                                </div>
                                <div class="review-stars">
                                    @for($i = 0; $i < $avis->note; $i++)
                                        <i class="fas fa-star"></i>
                                    @endfor
                                </div>
                            </div>
                            <div class="review-frame-content">
                                <p>"{{ $avis->commentaire }}"</p>
                            </div>
                            <div class="review-frame-date">
                                <small>{{ $avis->created_at->format('d/m/Y') }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="no-reviews-frame">
                            <i class="far fa-comment-dots"></i>
                            <p>Soyez le premier à donner votre avis</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Formulaire d'avis -->
            <div class="review-form-frame mt-4">
                <div class="form-frame-header">
                    <i class="fas fa-pen-fancy"></i>
                    <h4>Donnez votre avis</h4>
                </div>
                <div class="form-frame-body">
                    <form action="{{ route('avis.store', $livre->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <textarea name="commentaire" class="form-control" rows="4" placeholder="Votre commentaire..." required></textarea>
                        </div>
                        <div class="form-group rating-frame-group">
                            <label>Note :</label>
                            <div class="interactive-stars">
                                @for($i = 5; $i >= 1; $i--)
                                    <input type="radio" id="star{{$i}}" name="note" value="{{$i}}" {{ $i == 5 ? 'checked' : '' }}>
                                    <label for="star{{$i}}"><i class="fas fa-star"></i></label>
                                @endfor
                            </div>
                        </div>
                        <button type="submit" class="btn submit-review-btn">
                            <i class="fas fa-paper-plane"></i> Publier votre avis
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <a href="{{ route('livres.index') }}" class="btn back-to-list-btn">
            <i class="fas fa-arrow-left"></i> Retour aux livres
        </a>
    </div>

    <style>
        /* Style général avec palette bibliothèque */
        :root {
            --wood-dark: #A7896B; /* Softer brown */
            --wood-light: #E0CDA1; /* Lighter tan */
            --leather: #8A6D62; /* Muted leather tone */
            --paper: #FAF7F2; /* Off-white for a parchment feel */
            --ink: #4A4A4A; /* Darker gray for text */
            --accent: #7B5E57; /* Subtle accent color */
            --gold: #D4A017; /* Warm gold */
        }

        .livre-detail-container {
            max-width: 1100px; /* Slightly wider for balance */
            margin: 1.5rem auto;
            padding: 1.5rem;
            background-color: var(--paper);
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        /* Book Header (Image + Details) */
        .book-header {
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .book-image-section {
            flex: 0 0 220px; /* Smaller image width */
        }

        .book-image-wrapper {
            border-radius: 6px;
            overflow: hidden;
            border: 2px solid var(--wood-light);
            transition: transform 0.3s ease;
        }

        .book-cover {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.4s ease;
        }

        .book-image-wrapper:hover .book-cover {
            transform: scale(1.05);
        }

        .book-details-section {
            flex: 1;
        }

        .book-title {
            color: var(--leather);
            font-family: 'Arial', sans-serif; /* Changed to a cleaner font */
            font-size: 1.8rem; /* Slightly reduced */
            font-weight: 600;
            margin-bottom: 0.8rem;
            line-height: 1.3;
            display: flex;
            align-items: center;
        }

        .book-meta {
            margin-bottom: 1rem;
        }

        .book-author {
            color: var(--ink);
            font-size: 0.95rem; /* Smaller text */
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .book-availability {
            margin-top: 0.3rem;
        }

        .availability-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: var(--accent);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 16px;
            font-size: 0.85rem;
        }

        .book-description-frame {
            background: white;
            border-radius: 6px;
            border: 1px solid var(--wood-light);
            margin-bottom: 1rem;
        }

        .description-header {
            background: var(--wood-light);
            padding: 0.6rem 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--ink);
        }

        .description-header h5 {
            margin: 0;
            font-size: 1rem;
            font-weight: 500;
        }

        .description-content {
            padding: 3rem;
            color: var(--ink);
            line-height: 1.5;
            font-size: 0.9rem; /* Smaller text */
        }

        .borrow-btn {
            background: linear-gradient(135deg, #A2A66A, #6F7250); /* Lighter gradient */
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-size: 0.9rem; /* Smaller button text */
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .borrow-btn:hover {
            background: linear-gradient(135deg, #B0B47A, #7C805A);
            transform: translateY(-2px);
        }

        /* Reviews Section */
        .reviews-section {
            margin-top: 1.5rem;
        }

        .reviews-frame {
            background: white;
            border-radius: 6px;
            border: 1px solid var(--wood-light);
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
        }

        .frame-header {
            background: var(--leather);
            color: white;
            padding: 0.8rem;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Arial', sans-serif;
        }

        .frame-header h4 {
            margin: 0;
            font-size: 1.1rem;
        }

        .frame-body {
            padding: 1rem;
            background-color: var(--paper);
        }

        .review-frame-item {
            background: white;
            border-radius: 4px;
            padding: 0.8rem;
            margin-bottom: 0.8rem;
            border-left: 3px solid var(--accent);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02);
        }

        .review-frame-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.3rem;
        }

        .reviewer-info {
            display: flex;
            align-items: center;
            gap: 6px;
            color: var(--ink);
            font-size: 0.9rem;
            font-weight: 500;
        }

        .review-stars {
            color: var(--gold);
        }

        .review-frame-content p {
            margin: 0.3rem 0;
            color: var(--ink);
            font-style: italic;
            line-height: 1.4;
            font-size: 0.85rem;
        }

        .review-frame-date small {
            color: #7a7a7a;
            font-size: 0.7rem;
        }

        .no-reviews-frame {
            text-align: center;
            padding: 1.5rem;
            color: #a0aec0;
        }

        .no-reviews-frame i {
            font-size: 1.8rem;
            margin-bottom: 0.8rem;
            color: var(--wood-light);
        }

        /* Review Form */
        .review-form-frame {
            background: white;
            border-radius: 6px;
            border: 1px solid var(--wood-light);
            box-shadow: 0 1px 6px rgba(0, 0, 0, 0.05);
        }

        .form-frame-header {
            background: var(--leather);
            color: white;
            padding: 0.8rem;
            display: flex;
            align-items: center;
            gap: 8px;
            font-family: 'Arial', sans-serif;
        }

        .form-frame-header h4 {
            margin: 0;
            font-size: 1.1rem;
        }

        .form-frame-body {
            padding: 1rem;
        }

        .form-group {
            margin-bottom: 0.8rem;
        }

        .form-control {
            border-radius: 4px;
            border: 1px solid var(--wood-light);
            padding: 0.6rem;
            background-color: var(--paper);
            font-size: 0.9rem;
            resize: vertical;
        }

        .rating-frame-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .rating-frame-group label {
            margin: 0;
            font-size: 0.9rem;
            color: var(--ink);
        }

        .interactive-stars {
            display: flex;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .interactive-stars input {
            display: none;
        }

        .interactive-stars label {
            color: var(--wood-light);
            font-size: 1.2rem; /* Smaller stars */
            cursor: pointer;
            transition: color 0.2s;
            margin-right: 4px;
        }

        .interactive-stars input:checked ~ label,
        .interactive-stars label:hover,
        .interactive-stars label:hover ~ label {
            color: var(--gold);
        }

        .submit-review-btn {
            background: var(--leather);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            font-size: 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .submit-review-btn:hover {
            background: var(--accent);
            transform: translateY(-2px);
        }

        /* Back Button */
        .back-to-list-btn {
            background: var(--wood-light);
            color: var(--ink);
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 6px;
            margin-top: 1.5rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.9rem;
            transition: background 0.3s ease, transform 0.3s ease;
        }

        .back-to-list-btn:hover {
            background: var(--accent);
            color: white;
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .book-header {
                flex-direction: column;
                gap: 1rem;
            }

            .book-image-section {
                flex: 0 0 auto;
                width: 180px;
                margin: 0 auto;
            }

            .book-details-section {
                text-align: center;
            }

            .borrow-btn {
                margin: 0 auto;
                width: 100%;
            }

            .book-title {
                font-size: 1.4rem;
            }

            .frame-body {
                max-height: 250px;
            }
        }
    </style>
@endsection