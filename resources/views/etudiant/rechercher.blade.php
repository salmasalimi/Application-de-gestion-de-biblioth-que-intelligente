@extends('layouts.etudiant')

@section('contents')
    <div class="container">
        <h2 class="book-title">📚 Liste des livres</h2>

        <div class="book-grid">
            @foreach($livres as $livre)
                <div class="book-item" onclick="showBookDetails({{ json_encode($livre) }})">
                    <div class="book-image-container">
                        <img src="{{ asset('storage/'.$livre->photo) }}" alt="Couverture de {{ $livre->titre }}" class="book-image">
                        <span class="badge">{{ $livre->quantite }} disponible(s)</span>
                    </div>
                    <div class="book-info">
                        <h3>{{ $livre->titre }}</h3>
                        <p class="author">Par {{ $livre->auteur }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Modal for book details -->
        <div id="bookModal" class="modal">
            <div class="modal-content">
                <span class="close" onclick="closeModal()">&times;</span>
                <div class="modal-book-details">
                    <img id="modalBookImage" src="" alt="Book cover" class="modal-book-image">
                    <div class="modal-book-info">
                        <h2 id="modalBookTitle"></h2>
                        <p><strong>Auteur:</strong> <span id="modalBookAuthor"></span></p>
                        <p><strong>Description:</strong> <span id="modalBookDescription"></span></p>
                        <p><strong>Quantité disponible:</strong> <span id="modalBookQuantity"></span></p>
                        <form action="{{ route('etudiant.emprunts') }}" method="POST">
                            @csrf
                            <input type="hidden" name="livre_id" id="modalBookId" value="">
                            <button type="submit" class="borrow-button">Emprunter ce livre</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border-radius: 8px;
            width: 60%;
            max-width: 700px;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }

        .modal-book-details {
            display: flex;
            gap: 20px;
        }

        .modal-book-image {
            width: 200px;
            height: auto;
            border-radius: 4px;
        }

        .modal-book-info {
            flex: 1;
        }

        /* Existing styles */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
            padding: 20px 0;
        }

        .book-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s;
            cursor: pointer;
        }

        .book-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .book-image-container {
            position: relative;
        }

        .book-image {
    width: 100%;
    height: 250px;
    object-fit: contain; /* Affiche l'image entière sans la couper */
    background: #f8f8f8;
    display: block;
    margin: 0 auto;
}

        .badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 10px;
            border-radius: 12px;
            font-size: 12px;
        }

        .book-info {
            padding: 15px;
        }

        .book-info h3 {
            margin: 0 0 5px 0;
            font-size: 16px;
        }

        .author {
            margin: 0;
            color: #666;
            font-size: 14px;
        }

        .borrow-button {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 8px 16px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            margin: 10px 0 0 0;
            cursor: pointer;
            border-radius: 4px;
            width: 100%;
        }

        .borrow-button:hover {
            background-color: #45a049;
        }
    </style>

    <script>
        function showBookDetails(book) {
            document.getElementById('modalBookImage').src = '/storage/' + book.photo;
            document.getElementById('modalBookTitle').textContent = book.titre;
            document.getElementById('modalBookAuthor').textContent = book.auteur;
            document.getElementById('modalBookDescription').textContent = book.description || 'Pas de description disponible';
            document.getElementById('modalBookQuantity').textContent = book.quantite;
            document.getElementById('modalBookId').value = book.id;
            
            document.getElementById('bookModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('bookModal').style.display = 'none';
        }

        // Close modal when clicking outside of it
        window.onclick = function(event) {
            const modal = document.getElementById('bookModal');
            if (event.target === modal) {
                closeModal();
            }
        }
    </script>
@endsection