<?php
define('APP_INIT', true);
require_once __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css">
<link rel="stylesheet" href="<?= $basePath ?>assets/css/main.css">
<section class="hero">
  <div class="container hero-inner">
    <div>
      <h1>Construisons votre maison, sereinement</h1>
      <p>De l'esquisse à la remise des clés, SAMI Constructions vous accompagne avec exigence et transparence.</p>
      <div class="stack-24">
        <a class="btn btn-primary" href="/pages/contact.php">Demander un devis</a>
        <p class="muted">Interventions à Nîmes et alentours</p>
      </div>
    </div>
    <div class="hero-visual" role="img" aria-label="Maison moderne en construction"></div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2>Nos engagements</h2>
    <p class="lead">Qualité, délais tenus et suivi personnalisé par un interlocuteur unique.</p>
    <div class="cards">
      <article class="card">
        <h3>Qualité artisanale</h3>
        <p>Matériaux sélectionnés et mise en œuvre irréprochable.</p>
      </article>
      <article class="card">
        <h3>Maîtrise des coûts</h3>
        <p>Devis clairs et budgétisation sans surprise.</p>
      </article>
      <article class="card">
        <h3>Accompagnement complet</h3>
        <p>Conception, permis, chantier et livraison clé en main.</p>
      </article>
    </div>
  </div>
</section>

<section class="hero-section homepage-hero">
  <div class="hero-video-wrapper">
    <video autoplay muted loop playsinline class="hero-video">
      <source src="https://player.vimeo.com/external/371433846.sd.mp4?s=236da2f3c0fd273d2c6d9a064f3ae35579b2bbdf&profile_id=139&oauth2_token_id=57447761" type="video/mp4">
      Votre navigateur ne supporte pas la vidéo.
    </video>
    <div class="hero-overlay"></div>
  </div>
  <div class="container hero-content">
    <h1>Construisons Vos <span class="text-accent">Rêves</span> Ensemble</h1>
    <p>Artisanat traditionnel et innovation contemporaine pour créer des espaces où les familles construisent leurs plus précieux souvenirs</p>
    <div class="hero-cta">
      <a href="<?= $basePath ?>pages/our-projects.php" class="btn btn-accent">Découvrir Nos Projets</a>
      <a href="<?= $basePath ?>pages/contact.php" class="btn btn-outline">Consultation Gratuite</a>
    </div>
    <div class="trust-indicators">
      <div class="indicator">
        <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
        </svg>
        <span>Certifié RGE</span>
      </div>
      <div class="indicator">
        <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
          <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span>Garantie 10 ans</span>
      </div>
      <div class="indicator">
        <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
        </svg>
        <span>15+ Ans d'Expérience</span>
      </div>
    </div>
  </div>
  <div class="scroll-indicator">
    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
    </svg>
  </div>
</section>

<!-- Featured Projects -->
<section class="section featured-projects">
  <div class="container">
    <div class="section-header text-center">
      <h2>Nos Réalisations Exceptionnelles</h2>
      <p>Découvrez quelques-unes de nos créations les plus remarquables, témoignages de notre savoir-faire et de notre engagement envers l'excellence</p>
    </div>
    <div class="projects-grid">
      <!-- Project 1 -->
      <div class="project-card" onclick="window.location.href='<?= $basePath ?>pages/our-projects.php'">
        <div class="card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1721989521837-bcb417611b7c" alt="Villa contemporaine avec piscine">
            <span class="tag">Villa Moderne</span>
          </div>
          <h3>Villa Contemporaine Luxueuse</h3>
          <p>Construction d'une villa de 280m² avec piscine, terrasses et finitions haut de gamme</p>
          <div class="project-meta">
            <span class="location">280m² • 2024</span>
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </div>
        </div>
      </div>
      <!-- Project 2 -->
      <div class="project-card" onclick="window.location.href='<?= $basePath ?>pages/our-projects.php'">
        <div class="card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1572534382964-664044795b84" alt="Rénovation complète">
            <span class="tag">Rénovation</span>
          </div>
          <h3>Rénovation Traditionnelle</h3>
          <p>Rénovation complète avec extension moderne, alliant charme ancien et confort contemporain</p>
          <div class="project-meta">
            <span class="location">180m² • 2024</span>
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </div>
        </div>
      </div>
      <!-- Project 3 -->
      <div class="project-card" onclick="window.location.href='<?= $basePath ?>pages/our-projects.php'">
        <div class="card">
          <div class="project-image">
            <img src="https://images.unsplash.com/photo-1695395894170-ff75a98f176c" alt="Maison écologique">
            <span class="tag">Éco-Construction</span>
          </div>
          <h3>Maison Écologique</h3>
          <p>Construction durable avec matériaux écologiques et technologies énergétiques avancées</p>
          <div class="project-meta">
            <span class="location">220m² • 2024</span>
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
            </svg>
          </div>
        </div>
      </div>
    </div>
    <div class="text-center mt-8">
      <a href="<?= $basePath ?>pages/our-projects.php" class="btn btn-primary">Voir Tous Nos Projets</a>
    </div>
  </div>
</section>

<!-- Instant Quote -->
<section class="section quote-section">
  <div class="container">
    <div class="section-header text-center">
      <h2>Calculateur de Devis Instantané</h2>
      <p>Obtenez une estimation rapide pour votre projet de construction ou rénovation</p>
    </div>
    <div class="quote-form-wrapper">
      <form id="quote-calculator" class="quote-form">
        <div class="form-grid">
          <div class="form-group">
            <label>Type de Projet</label>
            <select name="project-type">
              <option value="">Sélectionnez un type</option>
              <option value="construction">Construction Neuve</option>
              <option value="renovation">Rénovation</option>
              <option value="extension">Extension</option>
            </select>
          </div>
          <div class="form-group">
            <label>Surface (m²)</label>
            <input type="number" name="surface" placeholder="Ex: 150">
          </div>
          <div class="form-group">
            <label>Budget Estimé</label>
            <select name="budget">
              <option value="">Sélectionnez une fourchette</option>
              <option value="100-200">100 000€ - 200 000€</option>
              <option value="200-350">200 000€ - 350 000€</option>
              <option value="350-500">350 000€ - 500 000€</option>
              <option value="500+">500 000€+</option>
            </select>
          </div>
          <div class="form-group">
            <label>Délai Souhaité</label>
            <select name="timeline">
              <option value="">Sélectionnez un délai</option>
              <option value="urgent">Moins de 6 mois</option>
              <option value="normal">6-12 mois</option>
              <option value="flexible">Plus de 12 mois</option>
            </select>
          </div>
        </div>
        <div class="form-contact">
          <div class="form-grid">
            <div class="form-group">
              <label>Nom Complet</label>
              <input type="text" name="name" placeholder="Votre nom">
            </div>
            <div class="form-group">
              <label>Email</label>
              <input type="email" name="email" placeholder="votre@email.com">
            </div>
          </div>
        </div>
        <button type="submit" class="btn btn-accent">Calculer Mon Devis</button>
        <p class="form-note">Estimation gratuite et sans engagement • Réponse sous 24h</p>
      </form>
    </div>
  </div>
</section>

<!-- Testimonials -->
<section class="section testimonials">
  <div class="container">
    <div class="section-header text-center">
      <h2>Ce Que Disent Nos Clients</h2>
      <p>Découvrez les témoignages de familles qui ont fait confiance à Sami Constructions pour réaliser leurs rêves</p>
    </div>
    <div class="testimonials-grid">
      <!-- Testimonial 1 -->
      <div class="testimonial-card">
        <img src="https://images.unsplash.com/photo-1536414738753-12daa82a6c6e" alt="Marc Dubois">
        <div class="rating">
          <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
        </div>
        <blockquote>"Sami Constructions a transformé notre vision en réalité. Leur attention aux détails et leur professionnalisme sont exceptionnels."</blockquote>
        <p class="client-name">Marc Dubois</p>
        <p class="client-detail">Villa Contemporaine • Lyon</p>
      </div>
      <!-- Testimonial 2 -->
      <div class="testimonial-card">
        <img src="https://images.unsplash.com/photo-1508356730910-16e7e7f024f1" alt="Sophie Martin">
        <div class="rating">
          <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
        </div>
        <blockquote>"La rénovation de notre maison familiale s'est déroulée parfaitement. L'équipe a respecté les délais et le budget."</blockquote>
        <p class="client-name">Sophie Martin</p>
        <p class="client-detail">Rénovation Complète • Marseille</p>
      </div>
      <!-- Testimonial 3 -->
      <div class="testimonial-card">
        <img src="https://images.pixabay.com/photo/2016/11/21/12/42/beard-1845166_1280.jpg" alt="Pierre Leroy">
        <div class="rating">
          <span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
        </div>
        <blockquote>"Nous recommandons vivement Sami Constructions. Leur approche écologique a créé notre maison idéale."</blockquote>
        <p class="client-name">Pierre Leroy</p>
        <p class="client-detail">Maison Écologique • Toulouse</p>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section class="section services-overview">
  <div class="container">
    <div class="section-header text-center">
      <h2>Nos Services d'Excellence</h2>
      <p>De la conception à la réalisation, nous vous accompagnons dans tous vos projets de construction et rénovation</p>
    </div>
    <div class="services-grid">
      <div class="service-card" onclick="window.location.href='<?= $basePath ?>pages/services.php'">
        <div class="service-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
          </svg>
        </div>
        <h3>Construction Neuve</h3>
        <p>Maisons personnalisées conçues selon vos besoins et votre style de vie</p>
      </div>
      <div class="service-card" onclick="window.location.href='<?= $basePath ?>pages/services.php'">
        <div class="service-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
          </svg>
        </div>
        <h3>Rénovation</h3>
        <p>Transformation complète de votre habitat existant avec des finitions modernes</p>
      </div>
      <div class="service-card" onclick="window.location.href='<?= $basePath ?>pages/services.php'">
        <div class="service-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"></path>
          </svg>
        </div>
        <h3>Extensions</h3>
        <p>Agrandissement harmonieux de votre espace de vie existant</p>
      </div>
      <div class="service-card" onclick="window.location.href='<?= $basePath ?>pages/services.php'">
        <div class="service-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
          </svg>
        </div>
        <h3>Éco-Construction</h3>
        <p>Solutions durables et écologiques pour un habitat respectueux de l'environnement</p>
      </div>
    </div>
    <div class="text-center mt-8">
      <a href="<?= $basePath ?>pages/services.php" class="btn btn-primary">Découvrir Tous Nos Services</a>
    </div>
  </div>
</section>

<!-- Trust & Certifications -->
<section class="section trust-section">
  <div class="container">
    <div class="section-header text-center">
      <h2>Votre Confiance, Notre Engagement</h2>
      <p>Certifications, garanties et reconnaissance professionnelle pour votre tranquillité d'esprit</p>
    </div>
    <div class="certifications-grid">
      <div class="cert-item">
        <div class="cert-icon">
          <svg fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
          </svg>
        </div>
        <h3>RGE Qualibat</h3>
        <p>Certification officielle</p>
      </div>
      <div class="cert-item">
        <div class="cert-icon">
          <svg fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h3>Garantie 10 ans</h3>
        <p>Assurance décennale</p>
      </div>
      <div class="cert-item">
        <div class="cert-icon">
          <svg fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
          </svg>
        </div>
        <h3>15+ Ans</h3>
        <p>D'expérience</p>
      </div>
      <div class="cert-item">
        <div class="cert-icon">
          <svg fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
          </svg>
        </div>
        <h3>100+ Projets</h3>
        <p>Réalisés avec succès</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section cta-section">
  <div class="container text-center">
    <h2>Prêt à Concrétiser Votre Projet ?</h2>
    <p>Contactez-nous dès aujourd'hui pour une consultation gratuite et découvrez comment nous pouvons transformer vos rêves en réalité</p>
    <div class="cta-buttons">
      <a href="<?= $basePath ?>pages/contact.php" class="btn btn-primary">Consultation Gratuite</a>
      <a href="<?= $basePath ?>pages/our-projects.php" class="btn btn-outline">Voir Nos Réalisations</a>
    </div>
  </div>
</section>
<script src="<?= $basePath ?>assets/js/main.js"></script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>