<!DOCTYPE html>
<html lang="fr">
<head>
    
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  
  <title>--Accueil --</title>
<link href="{{ asset('admin_assets/css/styles2.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display&display=swap"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Font Awesome pour les icônes */-->
  <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" /> <!-- AOS pour les animations au défilement -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
</head>
<body>
    <body>
        <!-- Section combinée : Header + Hero -->
        <section class="hero-section" >
          <!-- En-tête (Header) avec Navigation -->
          <header class="header" >
            <div class="container">
              <div class="logo">
                <a href="{{ route('home') }}"  class="logo-link">
                <i class="fas fa-book-open" style="color: #e91e63; margin-right: 10px;"></i>
                <h1>Alixandrie</h1></a>
              </div>
              <nav class="nav">
                <ul class="nav-list">
                  <li><a href="/login" class="nav-link"><i class="fas fa-sign-in-alt"></i> Login</a></li> <!-- Ajout avec icône -->
                </ul>
                <button class="menu-toggle" aria-label="Ouvrir le menu">☰</button>
              </nav>
            </div>
          </header>
      
          <!-- Contenu principal du Hero -->
          <div class="hero-content" data-aos="fade-up">
            <div class="container">
              <div class="hero-text">
                <h1>Découvrez Votre Bibliothèque Intelligente</h1>
                <p>Explorez, empruntez et gérez vos livres préférés en un clic. Trouvez des milliers de titres pour tous les goûts.</p>
                <div class="search-bar">
                  <input type="text" id="search-input" placeholder="Rechercher un livre par titre, auteur..." aria-label="Rechercher un livre">
                  <button type="submit" class="search-btn" aria-label="Lancer la recherche">🔍</button>
                </div>
                <a href="/catalogue" class="explore-btn">Explorer la Bibliothèque</a>
              </div>
            </div>
          </div>
        </section>
      
        <!-- Section des compteurs -->
        <section class="stats-section" data-aos="zoom-in">
          <div class="container">
            <div class="stats-grid">
              <div class="stat-item">
                <span class="stat-icon">📚</span>
                <h3 class="stat-number" data-target="90">0</h3>
                <p>Total des livres</p>
              </div>
              <div class="stat-item">
                <span class="stat-icon">📖</span>
                <h3 class="stat-number" data-target="45">0</h3>
                <p>Livres empruntés</p>
              </div>
              <div class="stat-item">
                <span class="stat-icon">👥</span>
                <h3 class="stat-number" data-target="80">0</h3>
                <p>Membres actifs</p>
              </div>
              <div class="stat-item">
                <span class="stat-icon">🆕</span>
                <h3 class="stat-number" data-target="10">0</h3>
                <p>Nouveautés ajoutées</p>
              </div>
            </div>
          </div>
        </section>
      
        <!-- Ajoutez des animations similaires pour les autres sections -->
      
  <!-- Section À propos de nous -->
<section class="about-section" data-aos="fade-up">
    <div class="container">
      <div class="about-content">
        <div class="about-text">
          <h2>À propos de nous</h2>
          <p>
            Bienvenue chez <strong>Alixandrie</strong>, votre bibliothèque intelligente conçue pour rendre la lecture plus accessible et agréable. 
            Notre mission est de connecter les amoureux des livres à un vaste catalogue de titres, allant des classiques intemporels aux nouveautés captivantes.
          </p>
          <p>
            Grâce à notre plateforme intuitive, vous pouvez explorer, emprunter et gérer vos livres préférés en un clic. 
            Nous croyons que la lecture doit être une expérience simple et enrichissante, et nous travaillons chaque jour pour vous offrir le meilleur service possible.
          </p>
          <a href="/about" class="about-btn">contactez-nous</a>
        </div>
        <div class="about-image">
          <img src="{{ asset('admin_assets/img/about_us.jpg')}}" alt="À propos de nous" class="about-img">
        </div>
      </div>
    </div>
  </section>

   <!-- Section Pourquoi choisir Alixandrie ? -->
<section class="features-section" data-aos="fade-up">
    <div class="container">
      <h2>Pourquoi choisir Alixandrie ?</h2>
      <div class="features-grid">
        <div class="feature-item">
          <span class="feature-icon">📚</span>
          <h3>Vaste catalogue</h3>
          <p>Accédez à des milliers de livres, des classiques aux nouveautés, pour tous les goûts et tous les âges.</p>
        </div>
        <div class="feature-item">
          <span class="feature-icon">⚡</span>
          <h3>Emprunts faciles</h3>
          <p>Empruntez et gérez vos livres en quelques clics grâce à notre interface intuitive.</p>
        </div>
        <div class="feature-item">
          <span class="feature-icon">🤝</span>
          <h3>Communauté active</h3>
          <p>Rejoignez une communauté de lecteurs passionnés et partagez vos recommandations.</p>
        </div>
        <div class="feature-item">
          <span class="feature-icon">⭐</span>
          <h3>Recommandations personnalisées</h3>
          <p>Recevez des suggestions adaptées à vos goûts grâce à notre algorithme intelligent.</p>
        </div>
      </div>
    </div>
  </section>
    
    <!-- Section des livres en vedette -->
 <section class="featured-books" data-aos="fade-up">
  <div class="carousel-dots"></div>
  <div class="container">
    <div class="section-header">
      <h2>Livres en Vedette</h2>
      <div class="carousel-controls">
        <button class="carousel-prev" aria-label="Précédent">←</button>
        <button class="carousel-next" aria-label="Suivant">→</button>
      </div>
    </div>
    <div class="books-grid">
      <div class="book-card">
        <span class="book-tag">Nouveau</span>
        <img src="{{ asset('admin_assets/img/book19.png')}}" alt="Couverture du livre 1" class="book-img" data-aos="featured-books">
        <h3>Le Petit Prince</h3>
        <p>Un conte poétique et philosophique...</p>
        <p class="book-price">Disponible</p>
       
      </div>
      <div class="book-card">
        <span class="book-tag">Nouveau</span>
        <img src="{{ asset('admin_assets/img/1984.png')}}" alt="Couverture du livre 2" class="book-img">
        <h3>1984</h3>
        <p>Un roman dystopique classique...</p>
        <p class="book-price">Disponible</p>
        
      </div>
      <div class="book-card">
        <span class="book-tag">Nouveau</span>
        <img src="{{ asset('admin_assets/img/book20.png')}}" alt="Couverture du livre 3" class="book-img">
        <h3>Fearless</h3>
        <p>La trilogie et la préquelle des Impuissants de Lauren Roberts..</p>
        <p class="book-price">Disponible</p>
       
      </div>
      <div class="book-card">
        <span class="book-tag">Nouveau</span>
        <img src="{{ asset('admin_assets/img/1984.png')}}" alt="Couverture du livre 4" class="book-img">
        <h3>Harry Potter</h3>
        <p>Une aventure magique...</p>
        <p class="book-price">Disponible</p>
       
      </div>
      <div class="book-card">
        <span class="book-tag">Nouveau</span>
        <img src="{{ asset('admin_assets/img/BOOK 4.PNG')}}" alt="Couverture du livre 4" class="book-img">
        <h3>Harry Potter</h3>
        <p>Une aventure magique...</p>
        <p class="book-price">Disponible</p>
       
      </div>
      <div class="book-card">
        <span class="book-tag">Nouveau</span>
        <img src="{{ asset('admin_assets/img/BOOK 1.PNG')}}" alt="Couverture du livre 4" class="book-img">
        <h3>Harry Potter</h3>
        <p>Une aventure magique...</p>
        <p class="book-price">Disponible</p>
        
      </div>
      <div class="book-card">
        <span class="book-tag">Nouveau</span>
        <img src="{{ asset('admin_assets/img/BOOK 2.PNG')}}" alt="Couverture du livre 4" class="book-img">
        <h3>Harry Potter</h3>
        <p>Une aventure magique...</p>
        <p class="book-price">Disponible</p>
        
      </div>
      <div class="book-card">
        <span class="book-tag">Nouveau</span>
        <img src="{{ asset('admin_assets/img/BOOK 3.PNG')}}" alt="Couverture du livre 4" class="book-img">
        <h3>Harry Potter</h3>
        <p>Une aventure magique...</p>
        <p class="book-price">Disponible</p>
        
      </div>
    </div>
  </div>
  </section>
      <!-- Section Témoignages -->
<section class="testimonials-section" >
  <div class="container">
    <h2>Ce que nos utilisateurs pensent</h2>
    <div class="testimonials-grid">
      <div class="testimonial-item">
        <div class="testimonial-text">
          <p>"Alixandrie m’a permis de trouver tous les livres dont j’ai besoin pour mes études en quelques clics. Une plateforme intuitive et indispensable !"</p>
        </div>
        <div class="testimonial-author">
          <img src="{{ asset('admin_assets/img/user1.jpg')}}" alt="Utilisateur 1" class="author-img">
          <div class="author-info">
            <h4>Yasmine K.</h4>
            <p>Étudiante en 3ème année, IGA</p>
          </div>
        </div>
      </div>
      <div class="testimonial-item">
        <div class="testimonial-text">
          <p>"J’adore la fonctionnalité de recommandations personnalisées. Grâce à Alixandrie, j’ai découvert de nouveaux livres passionnants."</p>
        </div>
        <div class="testimonial-author">
          <img src="{{ asset('admin_assets/img/user2.jpg')}}"  alt="Utilisateur 2" class="author-img">
          <div class="author-info">
            <h4>Karim M.</h4>
            <p>Étudiant en 2ème année, IGA</p>
          </div>
        </div>
      </div>
      <div class="testimonial-item">
        <div class="testimonial-text">
          <p>"La gestion des emprunts est tellement simple avec Alixandrie. Je peux suivre mes livres et renouveler mes emprunts facilement."</p>
        </div>
        <div class="testimonial-author">
          <img src="{{ asset('admin_assets/img/user3.jpg')}}" alt="Utilisateur 3" class="author-img">
          <div class="author-info">
            <h4>Fatima Z.</h4>
            <p>Professeure, IGA</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer bg-dark py-5" >
  <div class="container">
    <!-- Section supérieure : Logo -->
    <div class="footer-logo text-center mb-4">
      <div class="logo">
        <i class="fas fa-book-open"></i>
        <h3>Alixandrie</h3>
      </div>
      <hr class="footer-divider">
    </div>

    <!-- Section centrale : Grille -->
    <div class="row mb-4">
      <!-- Colonne 1 : Liens de navigation -->
      <div class="col-md-4 col-sm-6 text-center text-md-start mb-4 mb-md-0">
        <h5 class="text-white mb-3">Navigation</h5>
        <ul class="list-unstyled">
          <li><a href="pg_acceuil2.html" class="text-white d-block mb-2">Accueil</a></li>
          <li><a href="/livres" class="text-white d-block mb-2">Livres</a></li>
          <li><a href="/emprunts" class="text-white d-block mb-2">Mes Emprunts</a></li>
          <li><a href="/contact" class="text-white d-block mb-2">Contact</a></li>
        </ul>
      </div>

      <!-- Colonne 2 : Informations de contact -->
      <div class="col-md-4 col-sm-6 text-center mb-4 mb-md-0">
        <h5 class="text-white mb-3">Contactez-nous</h5>
        <ul class="list-unstyled">
          <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i>Basé à Casablanca, Maroc</li>
          <li class="mb-2"><i class="fas fa-envelope me-2"></i><a href="mailto:contact@alixandrie.com" class="text-white">contact@alixandrie.com</a></li>
          <li class="mb-2"><i class="fas fa-phone me-2"></i>+212 522 123 456</li>
        </ul>
      </div>

      <!-- Colonne 3 : Liens utiles et réseaux sociaux -->
      <div class="col-md-4 col-sm-12 text-center text-md-end">
        <h5 class="text-white mb-3">Liens utiles</h5>
        <ul class="list-unstyled mb-3">
          <li><a href="faq.html" class="text-white d-block mb-2">FAQ</a></li>
          <li><a href="terms.html" class="text-white d-block mb-2">Conditions d'utilisation</a></li>
          <li><a href="privacy.html" class="text-white d-block mb-2">Politique de confidentialité</a></li>
        </ul>
        <div class="social-links">
          <a href="https://web.facebook.com/login.php/?_rdc=1&_rdr#" class="text-white me-3" target="_blank"><i class="fab fa-facebook-f"></i></a>
          <a href="https://x.com/" class="text-white me-3" target="_blank"><i class="fab fa-twitter"></i></a>
          <a href="https://www.instagram.com/" class="text-white" target="_blank"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
    </div>

    <!-- Section inférieure : Copyright et bouton -->
    <div class="footer-bottom text-center">
      <p class="text-light small mb-2">© 2025 Institut des Hautes Études IGA. Tous droits réservés.</p>
      <button class="back-to-top" aria-label="Retour en haut">↑</button>
    </div>
  </div>
</footer>
    <!-- Scripts JS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
  <script src="{{ asset('admin_assets/js/script2.js')}}"></script>
  
</body>
</html>