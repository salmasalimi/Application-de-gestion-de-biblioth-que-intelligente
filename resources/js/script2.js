// script2.js
AOS.init({
    
        duration: 1200, // Durée des animations en millisecondes
        once: false,    // Les animations se répètent à chaque défilement
        easing: 'ease-in-out', // Type d'animation
         // Animation uniquement lors du premier défilement
  }); // initialize AOS
// Toggle menu mobile
const menuToggle = document.querySelector('.menu-toggle');
const navList = document.querySelector('.nav-list');

menuToggle.addEventListener('click', () => {
  navList.classList.toggle('active');
});

// Recherche dynamique
const searchInput = document.querySelector('#search-input');
searchInput.addEventListener('input', () => {
  const query = searchInput.value.toLowerCase();
  console.log(`Recherche en cours : ${query}`);
  // À connecter avec une API pour afficher les résultats de recherche
});

// Animation des compteurs
const statsSection = document.querySelector('.stats-section');
const statNumbers = document.querySelectorAll('.stat-number');

function animateCounter(element, target, duration) {
  let start = 0;
  const stepTime = Math.round(duration / target);
  const timer = setInterval(() => {
    start += 1;
    element.textContent = start;
    if (start >= target) {
      element.textContent = target;
      clearInterval(timer);
    }
  }, stepTime);
}

const observer = new IntersectionObserver((entries, observer) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      statNumbers.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-target'));
        animateCounter(stat, target, 2000);
      });
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

observer.observe(statsSection);

// Carrousel pour la section Livres en vedette
const booksGrid = document.querySelector('.books-grid');
const carouselPrev = document.querySelector('.carousel-prev');
const carouselNext = document.querySelector('.carousel-next');
const bookCards = document.querySelectorAll('.book-card');
const cardWidth = bookCards[0]?.offsetWidth || 200;
let currentPosition = 0;

// Défilement automatique
let autoScroll = setInterval(() => {
  if (currentPosition < bookCards.length - 1) {
    currentPosition++;
  } else {
    currentPosition = 0;
  }
  booksGrid.scrollTo({ left: currentPosition * cardWidth, behavior: 'smooth' });
  updateDots();
}, 5000);

// Arrêter le défilement automatique au survol
booksGrid.addEventListener('mouseover', () => clearInterval(autoScroll));
booksGrid.addEventListener('mouseout', () => {
  autoScroll = setInterval(() => {
    if (currentPosition < bookCards.length - 1) {
      currentPosition++;
    } else {
      currentPosition = 0;
    }
    booksGrid.scrollTo({ left: currentPosition * cardWidth, behavior: 'smooth' });
    updateDots();
  }, 5000);
});

// Gestion des boutons Précédent/Suivant
carouselNext.addEventListener('click', () => {
  if (currentPosition < bookCards.length - 1) {
    currentPosition++;
    booksGrid.scrollTo({ left: currentPosition * cardWidth, behavior: 'smooth' });
    updateDots();
  }
});

carouselPrev.addEventListener('click', () => {
  if (currentPosition > 0) {
    currentPosition--;
    booksGrid.scrollTo({ left: currentPosition * cardWidth, behavior: 'smooth' });
    updateDots();
  }
});

// Gestion des points (dots)
const carouselDots = document.querySelector('.carousel-dots');
bookCards.forEach((_, index) => {
  if (index >= 4) return; // Limite la création des dots à 4
  const dot = document.createElement('span');
  dot.classList.add('dot');
  if (index === 0) dot.classList.add('active'); // Active le premier dot
  dot.addEventListener('click', () => {
    currentPosition = index;
    booksGrid.scrollTo({ left: currentPosition * cardWidth, behavior: 'smooth' });
    updateDots();
  });
  carouselDots.appendChild(dot);
});

function updateDots() {
  const dots = document.querySelectorAll('.dot');
  dots.forEach((dot, i) => {
    dot.classList.toggle('active', i === currentPosition);
  });
}

// Mettre à jour la position lors du défilement manuel
booksGrid.addEventListener('scroll', () => {
  currentPosition = Math.round(booksGrid.scrollLeft / cardWidth);
  updateDots();
});
// Gestion des boutons "Emprunter"
const addButtons = document.querySelectorAll('.add-btn');
addButtons.forEach(button => {
  button.addEventListener('click', () => {
    alert('Livre ajouté à vos emprunts !');
    // À connecter avec une API pour gérer l'emprunt
  });
});
// Fonctionnalité du bouton "Retour en haut"
const backToTop = document.querySelector('.back-to-top');
if (backToTop) {
  backToTop.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}