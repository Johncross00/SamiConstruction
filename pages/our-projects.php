<?php
define('APP_INIT', true);
require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="<?= $basePath ?>assets/css/our-projects.css">
<link rel="stylesheet" href="<?= $basePath ?>assets/css/main.css">

<!-- Hero Section -->
<section class="hero-section projects-hero">
  <div class="container">
    <div class="hero-content text-center">
      <h1>Nos <span class="text-accent">Réalisations</span> Exceptionnelles</h1>
      <p>Découvrez notre portfolio de projets uniques, chacun racontant l'histoire d'une famille et de son rêve devenu réalité</p>
      <!-- Quick Stats -->
      <div class="hero-stats">
        <div class="stat-item">
          <div class="stat-number">150+</div>
          <div class="stat-label">Projets Réalisés</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">15</div>
          <div class="stat-label">Années d'Expérience</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">98%</div>
          <div class="stat-label">Clients Satisfaits</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">€45M</div>
          <div class="stat-label">Valeur Construite</div>
        </div>
      </div>
      <!-- Search Bar -->
      <div class="search-bar">
        <input type="text" placeholder="Rechercher un projet..." class="search-input">
        <button class="btn btn-accent">Rechercher</button>
      </div>
    </div>
  </div>
</section>

<!-- Filter Section -->
<section class="section filter-section">
  <div class="container">
    <div class="filter-controls">
      <!-- Filter Buttons -->
      <div class="filter-buttons">
        <button class="filter-btn active" data-filter="all">Tous les Projets</button>
        <button class="filter-btn" data-filter="construction">Construction Neuve</button>
        <button class="filter-btn" data-filter="renovation">Rénovation</button>
        <button class="filter-btn" data-filter="extension">Extension</button>
        <button class="filter-btn" data-filter="eco">Éco-Construction</button>
      </div>
      <!-- Sort & View -->
      <div class="sort-view">
        <select class="sort-select">
          <option>Trier par Date</option>
          <option>Trier par Taille</option>
          <option>Trier par Budget</option>
        </select>
        <div class="view-toggle">
          <button class="view-btn active" data-view="grid">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
              <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
          </button>
          <button class="view-btn" data-view="list">
            <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Featured Project -->
<section class="section featured-project">
  <div class="container">
    <div class="section-header text-center">
      <h2>Projet à la Une</h2>
      <p>Notre dernière réalisation exceptionnelle qui illustre parfaitement notre savoir-faire</p>
    </div>
    <div class="featured-grid">
      <div class="featured-images">
        <div class="main-image" onclick="openLightbox(0)">
          <img src="https://images.unsplash.com/photo-1617052167777-f0f26b5c54f4" alt="Villa contemporaine luxueuse">
          <div class="overlay">
            <span>Cliquer pour agrandir</span>
          </div>
        </div>
        <div class="thumbnail-grid">
          <div class="thumb" onclick="openLightbox(1)"><img src="https://images.unsplash.com/photo-1628166486901-6da5a8e97ada" alt="Intérieur moderne"></div>
          <div class="thumb" onclick="openLightbox(2)"><img src="https://images.unsplash.com/photo-1726490510336-8735962e385a" alt="Salon spacieux"></div>
          <div class="thumb" onclick="openLightbox(3)"><img src="https://images.unsplash.com/photo-1572534382964-664044795b84" alt="Chambre principale"></div>
        </div>
      </div>
      <div class="featured-details">
        <div class="project-meta">
          <span class="tag">Villa Contemporaine</span>
          <span>Achevé en 2024</span>
        </div>
        <h3>Villa Moderne Luxueuse - Lyon</h3>
        <p>Cette magnifique villa de 280m² représente l'excellence de notre savoir-faire en construction contemporaine...</p>
        <!-- Specs -->
        <div class="specs-grid">
          <div class="spec-item">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
            <span><strong>Surface:</strong> 280m²</span>
          </div>
          <div class="spec-item">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10v11M20 10v11"></path>
            </svg>
            <span><strong>Chambres:</strong> 5</span>
          </div>
          <div class="spec-item">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span><strong>Durée:</strong> 14 mois</span>
          </div>
          <div class="spec-item">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
            </svg>
            <span><strong>Énergie:</strong> RT2020</span>
          </div>
        </div>
        <!-- Testimonial -->
        <div class="testimonial-card">
          <blockquote>"Sami Constructions a dépassé toutes nos attentes. Leur professionnalisme, leur attention aux détails et leur respect des délais ont fait de ce projet une expérience exceptionnelle."</blockquote>
          <div class="client-info">
            <img src="https://images.unsplash.com/photo-1622015663528-06d2339877ac" alt="Marc & Sophie Dubois">
            <div>
              <p class="client-name">Marc & Sophie Dubois</p>
              <p class="client-role">Propriétaires</p>
            </div>
          </div>
        </div>
        <!-- Actions -->
        <div class="featured-actions">
          <a href="<?= $basePath ?>pages/contact.php" class="btn btn-primary">Projet Similaire</a>
          <button class="btn btn-accent" onclick="shareProject()">Partager ce Projet</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Projects Gallery -->
<!-- Projects Gallery -->
<section class="section projects-gallery">
  <div class="container">
    <div class="section-header text-center">
      <h2>Portfolio Complet</h2>
      <p>Explorez l'ensemble de nos réalisations et laissez-vous inspirer par la diversité de nos projets</p>
    </div>
    <div id="projects-grid" class="projects-grid">
      <!-- Project Card 1 -->
      <div class="project-card" data-category="construction" onclick="openProjectModal('villa-moderne')">
        <div class="card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1557653429-86aedd87d8ac" alt="Villa contemporaine">
            <span class="tag">Construction Neuve</span>
            <div class="zoom-icon">
              <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
          </div>
          <h3>Villa Moderne Luxueuse</h3>
          <p>Construction d'une villa contemporaine de 280m² avec piscine, terrasses et finitions haut de gamme</p>
          <div class="project-meta">
            <span class="location">280m² • Lyon</span>
            <span class="year">2024</span>
          </div>
          <div class="project-details">
            <span>5 chambres • 14 mois</span>
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Project Card 2 -->
      <div class="project-card" data-category="renovation" onclick="openProjectModal('renovation-traditionnelle')">
        <div class="card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1640792087548-1af5386e6e9f" alt="Rénovation complète">
            <span class="tag" style="background: var(--color-secondary); color: white;">Rénovation</span>
            <div class="zoom-icon">
              <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
          </div>
          <h3>Rénovation Traditionnelle</h3>
          <p>Rénovation complète avec extension moderne, alliant charme ancien et confort contemporain</p>
          <div class="project-meta">
            <span class="location">180m² • Marseille</span>
            <span class="year">2024</span>
          </div>
          <div class="project-details">
            <span>4 chambres • 10 mois</span>
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Project Card 3 -->
      <div class="project-card" data-category="eco" onclick="openProjectModal('maison-ecologique')">
        <div class="card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1718687141626-8c5bcc1f2189" alt="Maison écologique">
            <span class="tag" style="background: var(--color-success); color: white;">Éco-Construction</span>
            <div class="zoom-icon">
              <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
          </div>
          <h3>Maison Écologique</h3>
          <p>Construction durable avec matériaux écologiques et technologies énergétiques avancées</p>
          <div class="project-meta">
            <span class="location">220m² • Toulouse</span>
            <span class="year">2024</span>
          </div>
          <div class="project-details">
            <span>4 chambres • 12 mois</span>
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Project Card 4 -->
      <div class="project-card" data-category="extension" onclick="openProjectModal('extension-moderne')">
        <div class="card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1721739227786-760a50d1eb36" alt="Extension moderne">
            <span class="tag" style="background: var(--color-warning); color: white;">Extension</span>
            <div class="zoom-icon">
              <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
          </div>
          <h3>Extension Moderne</h3>
          <p>Extension contemporaine avec verrière, créant un lien harmonieux entre intérieur et extérieur</p>
          <div class="project-meta">
            <span class="location">80m² • Nice</span>
            <span class="year">2023</span>
          </div>
          <div class="project-details">
            <span>2 pièces • 6 mois</span>
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Project Card 5 -->
      <div class="project-card" data-category="renovation" onclick="openProjectModal('loft-industriel')">
        <div class="card">
          <div class="project-image">
            <img src="https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg" alt="Loft industriel">
            <span class="tag" style="background: var(--color-secondary); color: white;">Rénovation</span>
            <div class="zoom-icon">
              <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
          </div>
          <h3>Loft Industriel</h3>
          <p>Transformation d'un ancien entrepôt en loft moderne avec mezzanine et espaces ouverts</p>
          <div class="project-meta">
            <span class="location">150m² • Bordeaux</span>
            <span class="year">2023</span>
          </div>
          <div class="project-details">
            <span>3 chambres • 8 mois</span>
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </div>
        </div>
      </div>

      <!-- Project Card 6 -->
      <div class="project-card" data-category="construction" onclick="openProjectModal('maison-familiale')">
        <div class="card">
          <div class="project-image">
            <img src="https://images.pixabay.com/photo/2016/11/18/17/46/house-1836070_1280.jpg" alt="Maison familiale">
            <span class="tag">Construction Neuve</span>
            <div class="zoom-icon">
              <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
              </svg>
            </div>
          </div>
          <h3>Maison Familiale</h3>
          <p>Construction traditionnelle optimisée pour une famille avec jardin et espaces de vie généreux</p>
          <div class="project-meta">
            <span class="location">200m² • Nantes</span>
            <span class="year">2023</span>
          </div>
          <div class="project-details">
            <span>4 chambres • 11 mois</span>
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </div>
        </div>
      </div>
    </div>
    <div class="text-center mt-8">
      <button id="load-more-btn" class="btn btn-primary">Charger Plus de Projets</button>
    </div>
  </div>
</section>

<!-- Before/After -->
<section class="section before-after">
  <div class="container">
    <div class="section-header text-center">
      <h2>Transformations Spectaculaires</h2>
      <p>Découvrez l'impact de nos interventions à travers ces comparaisons avant/après</p>
    </div>
    <div class="comparisons">
      <!-- Comparison 1 -->
      <div class="comparison">
        <div class="before-after-item">
          <h4>Avant</h4>
          <img src="https://images.unsplash.com/photo-1572534382964-664044795b84" alt="Cuisine avant rénovation">
          <p>Cuisine ancienne avec équipements datés</p>
        </div>
        <div class="before-after-item">
          <h4>Après</h4>
          <img src="https://images.unsplash.com/photo-1640792087548-1af5386e6e9f" alt="Cuisine après rénovation">
          <p>Cuisine moderne avec îlot central</p>
        </div>
      </div>
      <!-- Comparison 2 -->
      <div class="comparison">
        <div class="before-after-item">
          <h4>Avant</h4>
          <img src="https://images.unsplash.com/photo-1654684785286-eb0b064dd819" alt="Salon avant rénovation">
          <p>Salon traditionnel avec éclairage insuffisant</p>
        </div>
        <div class="before-after-item">
          <h4>Après</h4>
          <img src="https://images.unsplash.com/photo-1718687141626-8c5bcc1f2189" alt="Salon après rénovation">
          <p>Salon moderne avec éclairage optimisé</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<!-- Testimonials -->
<section class="section testimonials">
  <div class="container">
    <div class="section-header text-center">
      <h2>Témoignages Clients</h2>
      <p>Découvrez ce que nos clients disent de leur expérience avec Sami Constructions</p>
    </div>
    <div class="testimonials-grid">
      <!-- Testimonial 1 -->
      <div class="testimonial-card">
        <div class="client-header">
          <img src="https://images.unsplash.com/photo-1658451313790-8b23c40a029e" alt="Marc Dubois">
          <div>
            <h4>Marc Dubois</h4>
            <p>Construction Neuve • Lyon</p>
          </div>
        </div>
        <blockquote>« Service exceptionnel pour notre construction neuve. L'équipe a respecté tous les délais et notre budget. La qualité des finitions est remarquable. »</blockquote>
        <div class="rating">
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
        </div>
        <div class="testimonial-tag">Villa 280m² • Délai respecté</div>
      </div>

      <!-- Testimonial 2 -->
      <div class="testimonial-card">
        <div class="client-header">
          <img src="https://images.unsplash.com/photo-1634033682496-94b2659f35bd" alt="Sophie Martin">
          <div>
            <h4>Sophie Martin</h4>
            <p>Rénovation • Marseille</p>
          </div>
        </div>
        <blockquote>« Rénovation complète parfaitement réalisée. L'accompagnement pour les aides MaPrimeRénov' a été précieux. Notre maison est transformée ! »</blockquote>
        <div class="rating">
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
        </div>
        <div class="testimonial-tag">Rénovation 180m² • -60% factures</div>
      </div>

      <!-- Testimonial 3 -->
      <div class="testimonial-card">
        <div class="client-header">
          <img src="https://images.pixabay.com/photo/2016/11/21/12/42/beard-1845166_1280.jpg" alt="Pierre Leroy">
          <div>
            <h4>Pierre Leroy</h4>
            <p>Extension • Toulouse</p>
          </div>
        </div>
        <blockquote>« Extension parfaitement intégrée à notre maison existante. L'équipe a su préserver le charme ancien tout en apportant la modernité souhaitée. »</blockquote>
        <div class="rating">
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
        </div>
        <div class="testimonial-tag">Extension 45m² • Intégration parfaite</div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section cta-section">
  <div class="container text-center">
    <h2>Inspiré par Nos Réalisations ?</h2>
    <p>Contactez-nous dès aujourd'hui pour discuter de votre projet et découvrir comment nous pouvons donner vie à vos rêves</p>
    <div class="cta-buttons">
      <a href="<?= $basePath ?>pages/contact.php" class="btn btn-primary">Démarrer Mon Projet</a>
      <a href="<?= $basePath ?>pages/our-process.php" class="btn btn-outline">Découvrir Notre Processus</a>
    </div>
  </div>
</section>
<script src="<?= $basePath ?>assets/js/our-projects.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>