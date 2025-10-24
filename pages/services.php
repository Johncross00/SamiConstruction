<?php
define('APP_INIT', true);
require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="<?= $basePath ?>assets/css/services.css">
<link rel="stylesheet" href="<?= $basePath ?>assets/css/main.css">
<!-- Hero Section -->
<section class="hero-section services-hero">
  <div class="container">
    <div class="hero-content text-center">
      <h1>Nos Services d'<span class="text-accent">Excellence</span></h1>
      <p>De la conception à la réalisation, nous vous accompagnons dans tous vos projets de construction et rénovation avec transparence et expertise.</p>
      <div class="service-pills">
        <button class="service-nav-btn active" data-service="construction">Construction Neuve</button>
        <button class="service-nav-btn" data-service="renovation">Rénovation</button>
        <button class="service-nav-btn" data-service="extension">Extensions</button>
        <button class="service-nav-btn" data-service="eco">Éco-Construction</button>
      </div>
      <div class="hero-stats">
        <div class="stat-item">
          <div class="stat-number">100+</div>
          <div class="stat-label">Projets Réalisés</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">15+</div>
          <div class="stat-label">Années d'Expérience</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">98%</div>
          <div class="stat-label">Clients Satisfaits</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">10</div>
          <div class="stat-label">Ans de Garantie</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Comparison Table -->
<section class="section comparison-section">
  <div class="container">
    <div class="section-header text-center">
      <h2>Comparatif de Nos Services</h2>
      <p>Trouvez le service qui correspond parfaitement à vos besoins et votre budget.</p>
    </div>
    <div class="comparison-table-wrapper">
      <table class="comparison-table">
        <thead>
          <tr>
            <th>Caractéristiques</th>
            <th>Construction Neuve</th>
            <th>Rénovation</th>
            <th>Extension</th>
            <th>Éco-Construction</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="feature">Délai Moyen</td>
            <td>8-12 mois</td>
            <td>3-6 mois</td>
            <td>4-8 mois</td>
            <td>10-14 mois</td>
          </tr>
          <tr>
            <td class="feature">Budget Indicatif</td>
            <td>1500-2500€/m²</td>
            <td>800-1800€/m²</td>
            <td>1200-2000€/m²</td>
            <td>1800-3000€/m²</td>
          </tr>
          <tr>
            <td class="feature">Permis Requis</td>
            <td><span class="icon-check"></span></td>
            <td>Variable</td>
            <td><span class="icon-check"></span></td>
            <td><span class="icon-check"></span></td>
          </tr>
          <tr>
            <td class="feature">Garantie Décennale</td>
            <td><span class="icon-check"></span></td>
            <td><span class="icon-check"></span></td>
            <td><span class="icon-check"></span></td>
            <td><span class="icon-check"></span></td>
          </tr>
          <tr>
            <td class="feature">Financement Aidé</td>
            <td>PTZ, Prêt Accession</td>
            <td>MaPrimeRénov'</td>
            <td>Éco-PTZ</td>
            <td>Toutes Aides</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Detailed Services -->
<section class="section services-detail">
  <div class="container">
    <!-- Construction Neuve -->
    <div class="service-section" id="construction-section">
      <div class="service-grid">
        <div class="service-text">
          <div class="service-header">
            <div class="service-icon">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
              </svg>
            </div>
            <h2>Construction Neuve</h2>
          </div>
          <p>Créez la maison de vos rêves avec notre expertise en construction personnalisée. De la conception architecturale à la remise des clés, nous vous accompagnons à chaque étape.</p>
          <div class="features-list">
            <div class="feature-item">
              <span class="check-icon"></span>
              <div>
                <h4>Conception Architecturale Personnalisée</h4>
                <p>Plans sur mesure adaptés à votre terrain et vos besoins</p>
              </div>
            </div>
            <div class="feature-item">
              <span class="check-icon"></span>
              <div>
                <h4>Gestion Complète des Démarches</h4>
                <p>Permis de construire, raccordements, assurances</p>
              </div>
            </div>
            <div class="feature-item">
              <span class="check-icon"></span>
              <div>
                <h4>Matériaux Premium</h4>
                <p>Sélection rigoureuse pour durabilité et esthétique</p>
              </div>
            </div>
            <div class="feature-item">
              <span class="check-icon"></span>
              <div>
                <h4>Suivi de Chantier Transparent</h4>
                <p>Rapports réguliers et accès à l'avancement en temps réel</p>
              </div>
            </div>
          </div>
          <div class="process-timeline">
            <h4>Processus de Construction</h4>
            <div class="timeline-step">
              <span class="step-number">1</span>
              <span>Étude de faisabilité et conception (2-3 mois)</span>
            </div>
            <div class="timeline-step">
              <span class="step-number">2</span>
              <span>Dépôt permis de construire (2-3 mois)</span>
            </div>
            <div class="timeline-step">
              <span class="step-number">3</span>
              <span>Préparation et terrassement (2-4 semaines)</span>
            </div>
            <div class="timeline-step">
              <span class="step-number">4</span>
              <span>Gros œuvre et charpente (3-4 mois)</span>
            </div>
            <div class="timeline-step">
              <span class="step-number">5</span>
              <span>Second œuvre et finitions (2-3 mois)</span>
            </div>
          </div>
          <div class="service-actions">
            <button class="btn btn-primary" onclick="openPriceCalculator('construction')">Calculer Mon Devis</button>
            <a href="<?= $basePath ?>pages/contact.php" class="btn btn-accent">Consultation Gratuite</a>
          </div>
        </div>
        <div class="service-images">
          <!-- 4 images en grille -->
          <img src="https://images.unsplash.com/photo-1705009448632-b4c66edb0310" alt="Villa moderne">
          <img src="https://images.unsplash.com/photo-1630699144368-c117423a5ab5" alt="Intérieur maison neuve">
          <img src="https://images.unsplash.com/photo-1695395894170-ff75a98f176c" alt="Façade contemporaine">
          <img src="https://images.unsplash.com/photo-1672137233327-37b0c1049e77" alt="Chambre principale">
          <div class="floating-stats">280m²<br><small>Surface Moyenne</small></div>
        </div>
      </div>
    </div>

    <!-- Rénovation -->
    <div class="service-section" id="renovation-section">
      <div class="service-grid reverse">
        <div class="service-text">
          <div class="service-header">
            <div class="service-icon">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
            </div>
            <h2>Rénovation Complète</h2>
          </div>
          <p>Transformez votre habitat existant en espace moderne et fonctionnel. Nous redonnons vie à votre maison tout en préservant son caractère authentique.</p>
          <div class="renovation-types">
            <div class="type-card">
              <h4>Rénovation Énergétique</h4>
              <p>Isolation, chauffage, ventilation</p>
            </div>
            <div class="type-card">
              <h4>Rénovation Esthétique</h4>
              <p>Modernisation des espaces</p>
            </div>
            <div class="type-card">
              <h4>Rénovation Fonctionnelle</h4>
              <p>Redistribution des volumes</p>
            </div>
            <div class="type-card">
              <h4>Rénovation Complète</h4>
              <p>Transformation totale</p>
            </div>
          </div>
          <div class="financing-card">
            <h4>Aides Financières Disponibles</h4>
            <div class="aid-grid">
              <div><strong>MaPrimeRénov'</strong><br>Jusqu'à 20 000€</div>
              <div><strong>Éco-PTZ</strong><br>Jusqu'à 50 000€</div>
              <div><strong>CEE</strong><br>Certificats d'Économie</div>
            </div>
          </div>
          <div class="service-actions">
            <button class="btn btn-primary" onclick="openPriceCalculator('renovation')">Estimer Ma Rénovation</button>
            <a href="<?= $basePath ?>pages/realisations.php" class="btn btn-accent">Voir Nos Rénovations</a>
          </div>
        </div>
        <div class="service-images before-after">
          <img src="https://images.unsplash.com/photo-1677098764438-97600f9d0c46" alt="Avant rénovation">
          <img src="https://images.unsplash.com/photo-1640792087548-1af5386e6e9f" alt="Après rénovation">
          <img src="https://images.unsplash.com/photo-1706629503720-13cad35ce2e5" alt="Salon rénové">
          <img src="https://images.pexels.com/photos/1571460/pexels-photo-1571460.jpeg" alt="Salle de bain">
          <div class="before-after-badge">Avant/Après</div>
        </div>
      </div>
    </div>

    <!-- Extensions -->
    <div class="service-section" id="extension-section">
      <div class="service-grid">
        <div class="service-text">
          <div class="service-header">
            <div class="service-icon">
              <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4" />
              </svg>
            </div>
            <h2>Extensions & Agrandissements</h2>
          </div>
          <p>Agrandissez votre espace de vie sans déménager. Nos extensions s'intègrent harmonieusement à votre architecture existante.</p>
          <div class="extension-types">
            <div class="type-item">
              <div class="type-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2 2v0" />
                </svg>
              </div>
              <div>
                <h4>Extension Horizontale</h4>
                <p>À partir de 1200€/m²</p>
              </div>
            </div>
            <div class="type-item">
              <div class="type-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" />
                </svg>
              </div>
              <div>
                <h4>Surélévation</h4>
                <p>À partir de 1500€/m²</p>
              </div>
            </div>
            <div class="type-item">
              <div class="type-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
              </div>
              <div>
                <h4>Aménagement Combles</h4>
                <p>À partir de 800€/m²</p>
              </div>
            </div>
            <div class="type-item">
              <div class="type-icon">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
              <div>
                <h4>Véranda & Pergola</h4>
                <p>À partir de 600€/m²</p>
              </div>
            </div>
          </div>
          <div class="regulatory-card">
            <h4>Réglementation & Démarches</h4>
            <div class="reg-grid">
              <div><strong>Déclaration Préalable</strong><br>Extension < 20m²</div>
                  <div><strong>Permis de Construire</strong><br>Extension > 20m²</div>
              </div>
            </div>
            <div class="service-actions">
              <button class="btn btn-primary" onclick="openPriceCalculator('extension')">Calculer Mon Extension</button>
              <a href="<?= $basePath ?>pages/our-process.php" class="btn btn-accent">Voir Le Processus</a>
            </div>
          </div>
          <div class="service-images">
            <img src="https://images.unsplash.com/photo-1572534382964-664044795b84" alt="Extension moderne">
            <img src="https://images.unsplash.com/photo-1669065514428-b96035a3faf2" alt="Surélévation">
            <img src="https://images.unsplash.com/photo-1623625434531-d130448273c1" alt="Véranda">
            <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7" alt="Combles aménagés">
            <div class="floating-stats">+40m²<br><small>Gain Moyen</small></div>
          </div>
        </div>
      </div>

      <!-- Éco-Construction -->
      <div class="service-section" id="eco-section">
        <div class="service-grid reverse">
          <div class="service-text">
            <div class="service-header">
              <div class="service-icon eco">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <h2>Éco-Construction</h2>
            </div>
            <p>Construisez l'avenir avec nos solutions durables et respectueuses de l'environnement. Réduisez votre empreinte carbone tout en créant un habitat sain et économe.</p>
            <div class="eco-features">
              <div class="eco-card">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
                <h4>Énergies Renouvelables</h4>
                <p>Panneaux solaires, pompes à chaleur</p>
              </div>
              <div class="eco-card">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064" />
                </svg>
                <h4>Matériaux Biosourcés</h4>
                <p>Bois, chanvre, ouate de cellulose</p>
              </div>
              <div class="eco-card">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 7.172V5L8 4z" />
                </svg>
                <h4>Gestion de l'Eau</h4>
                <p>Récupération eau de pluie</p>
              </div>
              <div class="eco-card">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <h4>Performance Énergétique</h4>
                <p>Maisons passives, BBC</p>
              </div>
            </div>
            <div class="impact-card">
              <h4>Impact Environnemental</h4>
              <div class="impact-grid">
                <div><span class="impact-value">-70%</span><br>Consommation Énergétique</div>
                <div><span class="impact-value">-50%</span><br>Émissions CO₂</div>
                <div><span class="impact-value">+30%</span><br>Valeur Immobilière</div>
              </div>
            </div>
            <div class="service-actions">
              <button class="btn btn-primary" onclick="openPriceCalculator('eco')">Devis Éco-Construction</button>
              <a href="<?= $basePath ?>pages/about.php" class="btn btn-accent">Notre Engagement</a>
            </div>
          </div>
          <div class="service-images eco">
            <img src="https://images.pixabay.com/photo/2017/04/10/22/28/residence-2219972_1280.jpg" alt="Maison écologique">
            <img src="https://images.unsplash.com/photo-1700402448790-b06a44f94763" alt="Construction en bois">
            <img src="https://images.pexels.com/photos/2121121/pexels-photo-2121121.jpeg" alt="Récupération eau pluie">
            <img src="https://images.unsplash.com/photo-1709741463156-43111433a785" alt="Intérieur éco-responsable">
            <div class="eco-badge">Éco-Responsable</div>
          </div>
        </div>
      </div>
    </div>
</section>

<!-- FAQ -->
<!-- FAQ Section -->
<section class="section faq-section">
  <div class="container">
    <div class="section-header text-center">
      <h2>Questions Fréquentes</h2>
      <p>Trouvez les réponses aux questions les plus courantes sur nos services.</p>
    </div>
    <div class="faq-container">
      <!-- FAQ Item 1 -->
      <div class="faq-item">
        <button class="faq-question">
          Combien de temps prend un projet de construction neuve ?
          <span class="faq-icon">▼</span>
        </button>
        <div class="faq-answer">
          <p>Un projet de construction neuve prend généralement entre 8 et 12 mois, incluant les démarches administratives. Ce délai comprend l'étude de faisabilité (2-3 mois), l'obtention du permis de construire (2-3 mois), et la construction proprement dite (6-8 mois). Nous vous fournissons un planning détaillé dès le début du projet.</p>
        </div>
      </div>
      <!-- FAQ Item 2 -->
      <div class="faq-item">
        <button class="faq-question">
          Quelles garanties offrez-vous sur vos constructions ?
          <span class="faq-icon">▼</span>
        </button>
        <div class="faq-answer">
          <p>Nous offrons une garantie décennale obligatoire couvrant la solidité de l'ouvrage, une garantie biennale sur les équipements, et une garantie de parfait achèvement d'un an. De plus, nous sommes assurés responsabilité civile professionnelle et dommages-ouvrage pour votre tranquillité d'esprit totale.</p>
        </div>
      </div>
      <!-- FAQ Item 3 -->
      <div class="faq-item">
        <button class="faq-question">
          Comment se déroule le suivi de chantier ?
          <span class="faq-icon">▼</span>
        </button>
        <div class="faq-answer">
          <p>Nous proposons un suivi transparent avec des rapports hebdomadaires, des photos de l'avancement, et un accès à notre plateforme de suivi en ligne. Vous avez un interlocuteur dédié et des points de validation à chaque étape clé. Des visites de chantier sont organisées régulièrement.</p>
        </div>
      </div>
      <!-- FAQ Item 4 -->
      <div class="faq-item">
        <button class="faq-question">
          Quelles aides financières puis-je obtenir ?
          <span class="faq-icon">▼</span>
        </button>
        <div class="faq-answer">
          <p>Selon votre projet, vous pouvez bénéficier du PTZ (Prêt à Taux Zéro), de MaPrimeRénov', de l'Éco-PTZ, des CEE (Certificats d'Économie d'Énergie), et d'aides locales. Nous vous accompagnons dans toutes les démarches et optimisons votre plan de financement.</p>
        </div>
      </div>
      <!-- FAQ Item 5 -->
      <div class="faq-item">
        <button class="faq-question">
          Travaillez-vous avec des architectes ?
          <span class="faq-icon">▼</span>
        </button>
        <div class="faq-answer">
          <p>Oui, nous collaborons avec un réseau d'architectes partenaires qualifiés pour les projets nécessitant leur intervention (surface > 150m²). Nous pouvons aussi travailler avec votre architecte si vous en avez déjà choisi un. Notre équipe assure la coordination complète du projet.</p>
        </div>
      </div>
      <!-- FAQ Item 6 -->
      <div class="faq-item">
        <button class="faq-question">
          Puis-je modifier le projet en cours de construction ?
          <span class="faq-icon">▼</span>
        </button>
        <div class="faq-answer">
          <p>Des modifications mineures sont possibles selon l'avancement du chantier, mais elles peuvent impacter les délais et le budget. Nous évaluons chaque demande et vous proposons des solutions. C'est pourquoi nous accordons une attention particulière à la phase de conception pour éviter les modifications.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials -->
<!-- Testimonials Section -->
<section class="section testimonials-section">
  <div class="container">
    <div class="section-header text-center">
      <h2>Témoignages Clients</h2>
      <p>Découvrez l'expérience de nos clients avec nos différents services.</p>
    </div>
    <div class="testimonials-grid">
      <!-- Testimonial 1 - Construction -->
      <div class="testimonial-card">
        <div class="client-info">
          <img src="https://images.unsplash.com/photo-1658451313790-8b23c40a029e" alt="Marc Dubois">
          <div>
            <h4>Marc Dubois</h4>
            <p>Construction Neuve • Lyon</p>
          </div>
        </div>
        <div class="rating">
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
        </div>
        <blockquote>« Service exceptionnel pour notre construction neuve. L'équipe a respecté tous les délais et notre budget. La qualité des finitions est remarquable. »</blockquote>
        <div class="testimonial-tag">Villa 280m² • Délai respecté</div>
      </div>
      <!-- Testimonial 2 - Rénovation -->
      <div class="testimonial-card">
        <div class="client-info">
          <img src="https://images.unsplash.com/photo-1634033682496-94b2659f35bd" alt="Sophie Martin">
          <div>
            <h4>Sophie Martin</h4>
            <p>Rénovation • Marseille</p>
          </div>
        </div>
        <div class="rating">
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
        </div>
        <blockquote>« Rénovation complète parfaitement réalisée. L'accompagnement pour les aides MaPrimeRénov' a été précieux. Notre maison est transformée ! »</blockquote>
        <div class="testimonial-tag">Rénovation 180m² • -60% factures</div>
      </div>
      <!-- Testimonial 3 - Extension -->
      <div class="testimonial-card">
        <div class="client-info">
          <img src="https://images.pixabay.com/photo/2016/11/21/12/42/beard-1845166_1280.jpg" alt="Pierre Leroy">
          <div>
            <h4>Pierre Leroy</h4>
            <p>Extension • Toulouse</p>
          </div>
        </div>
        <div class="rating">
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
          <span class="star">★</span>
        </div>
        <blockquote>« Extension parfaitement intégrée à notre maison existante. L'équipe a su préserver le charme ancien tout en apportant la modernité souhaitée. »</blockquote>
        <div class="testimonial-tag">Extension 45m² • Intégration parfaite</div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section cta-section">
  <div class="container text-center">
    <h2>Prêt à Démarrer Votre Projet ?</h2>
    <p>Contactez-nous dès aujourd'hui pour une consultation gratuite et découvrez comment nous pouvons concrétiser vos rêves.</p>
    <div class="cta-buttons">
      <a href="<?= $basePath ?>pages/contact.php" class="btn btn-accent">Consultation Gratuite</a>
      <button class="btn btn-outline" onclick="openPriceCalculator('construction')">Calculer Mon Devis</button>
    </div>
  </div>
</section>
<script src="<?= $basePath ?>assets/js/services.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>