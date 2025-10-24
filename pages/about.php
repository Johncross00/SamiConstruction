<?php
define('APP_INIT', true);
require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="<?= $basePath ?>assets/css/about.css">
<link rel="stylesheet" href="<?= $basePath ?>assets/css/main.css">

<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <div class="hero-content">
      <h1>Notre Histoire, Votre <span class="text-accent">Confiance</span></h1>
      <p>Depuis plus de 15 ans, nous transformons les rêves en réalité, une maison à la fois. Découvrez l'équipe passionnée qui donne vie à vos projets les plus ambitieux.</p>
      <div class="hero-stats">
        <div class="stat-item">
          <div class="stat-number">15+</div>
          <div class="stat-label">Années d'Expérience</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">200+</div>
          <div class="stat-label">Projets Réalisés</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">98%</div>
          <div class="stat-label">Clients Satisfaits</div>
        </div>
        <div class="stat-item">
          <div class="stat-number">50+</div>
          <div class="stat-label">Artisans Partenaires</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Company Story -->
<section class="section company-story">
  <div class="container">
    <div class="story-grid">
      <div class="story-content">
        <h2>L'Histoire de Sami Constructions</h2>
        <p>Tout a commencé en 2009 avec une vision simple mais puissante : construire des maisons qui deviennent de véritables foyers où les familles créent leurs plus précieux souvenirs.</p>
        <p>Fondée par Sami Benali, notre entreprise est née de la conviction que chaque projet de construction est unique et mérite une attention particulière. Contrairement aux constructeurs génériques, nous nous concentrons sur l'histoire humaine derrière chaque construction.</p>
        <p>Au fil des années, nous avons développé une approche qui allie l'artisanat traditionnel français aux innovations contemporaines. Notre équipe comprend que construire une maison, c'est bien plus que assembler des matériaux — c'est créer un espace où la vie se déroule.</p>
        <p>Aujourd'hui, avec plus de 200 projets réalisés et une équipe de 25 professionnels passionnés, nous continuons à honorer cette mission : transformer vos rêves en réalité tangible, pierre par pierre, avec l'excellence comme seul compromis.</p>
      </div>
      <div class="story-image">
        <img src="https://images.unsplash.com/photo-1578571042379-3ba8f1817e21" alt="Équipe sur chantier Sami Constructions" loading="lazy" />
        <div class="creation-year">2009</div>
      </div>
    </div>
  </div>
</section>

<!-- Values -->
<section class="section values-section">
  <div class="container">
    <div class="section-header">
      <h2>Nos Valeurs Fondamentales</h2>
      <p>Ces principes guident chacune de nos décisions et façonnent notre approche unique de la construction résidentielle.</p>
    </div>
    <div class="values-grid">
      <div class="value-card">
        <div class="value-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h3>Excellence</h3>
        <p>Nous nous engageons à dépasser les attentes à chaque étape, des matériaux sélectionnés aux finitions les plus minutieuses.</p>
      </div>
      <div class="value-card">
        <div class="value-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
        </div>
        <h3>Collaboration</h3>
        <p>Votre vision guide notre travail. Nous créons ensemble, dans un dialogue constant et une écoute attentive de vos besoins.</p>
      </div>
      <div class="value-card">
        <div class="value-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
        </div>
        <h3>Transparence</h3>
        <p>Communication claire, délais respectés, budgets maîtrisés. Nous croyons en une relation de confiance totale avec nos clients.</p>
      </div>
      <div class="value-card">
        <div class="value-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
          </svg>
        </div>
        <h3>Passion</h3>
        <p>Chaque projet est une nouvelle aventure qui nous passionne. Cette énergie se ressent dans chaque détail de nos réalisations.</p>
      </div>
      <div class="value-card">
        <div class="value-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9" />
          </svg>
        </div>
        <h3>Durabilité</h3>
        <p>Nous construisons pour l'avenir, en privilégiant des matériaux durables et des techniques respectueuses de l'environnement.</p>
      </div>
      <div class="value-card">
        <div class="value-icon">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
          </svg>
        </div>
        <h3>Innovation</h3>
        <p>Nous intégrons les dernières technologies et techniques de construction pour créer des habitats modernes et performants.</p>
      </div>
    </div>
  </div>
</section>

<!-- Team -->
<section class="section team-section">
  <div class="container">
    <div class="section-header">
      <h2>Notre Équipe d'Experts</h2>
      <p>Rencontrez les professionnels passionnés qui donnent vie à vos projets avec expertise et dévouement.</p>
    </div>
    <div class="team-grid">
      <div class="team-member">
        <div class="member-avatar">
          <img src="https://images.unsplash.com/photo-1536414738753-12daa82a6c6e" alt="Sami Benali, fondateur" loading="lazy" />
          <span class="badge">Fondateur</span>
        </div>
        <h3>Sami Benali</h3>
        <p class="role">Fondateur & Directeur Général</p>
        <p class="bio">Architecte de formation avec 20 ans d'expérience. Visionnaire passionné par l'innovation dans la construction résidentielle.</p>
        <a href="<?= $basePath ?>pages/contact.php" class="btn-link">Contacter Sami →</a>
      </div>

      <div class="team-member">
        <div class="member-avatar">
          <img src="<?= $basePath ?>assets/images/team/Marie.jpg" alt="Marie Dubois, directrice" loading="lazy" />
          <span class="badge">Directrice</span>
        </div>
        <h3>Marie Dubois</h3>
        <p class="role">Directrice des Opérations</p>
        <p class="bio"> Ingénieure en génie civil, elle supervise tous nos chantiers avec une expertise technique remarquable et un souci du détail exceptionnel.</p>
        <a href="<?= $basePath ?>pages/contact.php" class="btn-link">Contacter Marie →</a>
      </div>

      <div class="team-member">
        <div class="member-avatar">
          <img src="<?= $basePath ?>assets/images/team/Pierre.jpg" alt="Jean-Pierre Martin, directeur des opérations" loading="lazy" />
          <span class="badge">Directeur des Opérations</span>
        </div>
        <h3>Jean-Pierre Martin</h3>
        <p class="role">Chef de Projet Senior</p>
        <p class="bio"> Expert en coordination de chantiers avec 15 ans d'expérience. Il assure le respect des délais et la qualité d'exécution de chaque projet.</p>
        <a href="<?= $basePath ?>pages/contact.php" class="btn-link">Contacter Pierre →</a>
      </div>

      <div class="team-member">
        <div class="member-avatar">
          <img src="<?= $basePath ?>assets/images/team/Sophie.jpg" alt="Sophie Leroy, directrice des opérations" loading="lazy" />
          <span class="badge">Directrice des Opérations</span>
        </div>
        <h3>Sophie Leroy</h3>
        <p class="role">Architecte d'Intérieur</p>
        <p class="bio"> Créatrice d'espaces de vie harmonieux, elle transforme vos idées en concepts design fonctionnels et esthétiques.</p>
        <a href="<?= $basePath ?>pages/contact.php" class="btn-link">Contacter Sophie →</a>
      </div>

      <div class="team-member">
        <div class="member-avatar">
          <img src="<?= $basePath ?>assets/images/team/Thomas.jpg" alt="Thomas Rousseau, directeur des opérations" loading="lazy" />
          <span class="badge">Responsable Qualité</span>
        </div>
        <h3>Thomas Rousseau</h3>
        <p class="role">Responsable Qualité</p>
        <p class="bio">Garant de nos standards d'excellence, il veille à ce que chaque détail respecte nos exigences de qualité les plus strictes.</p>
        <a href="<?= $basePath ?>pages/contact.php" class="btn-link">Contacter Thomas →</a>
      </div>

      <div class="team-member">
        <div class="member-avatar">
          <img src="<?= $basePath ?>assets/images/team/Julie.jpg" alt="Sami Benali, fondateur" loading="lazy" />
          <span class="badge">Responsable Relation Client</span>
        </div>
        <h3>Julie Moreau</h3>
        <p class="role">Responsable Relation Client</p>
        <p class="bio">Votre interlocutrice privilégiée, elle vous accompagne tout au long de votre projet avec écoute, conseils et réactivité.</p>
        <a href="<?= $basePath ?>pages/contact.php" class="btn-link">Contacter Julie →</a>
      </div>

    </div>
  </div>
</section>

<!-- QUALITY COMMITMENT -->
<section class="section quality-section">
  <div class="container">
    <div class="section-header">
      <h2>Notre Engagement Qualité</h2>
      <p>Des matériaux premium aux standards de construction les plus exigeants, découvrez notre approche de l'excellence.</p>
    </div>

    <div class="quality-main">
      <div class="quality-content">
        <h3>Matériaux et Standards d'Excellence</h3>
        <div class="quality-points">
          <div class="quality-point">
            <div class="quality-icon">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <div>
              <h4>Sélection Rigoureuse des Matériaux</h4>
              <p>Nous travaillons exclusivement avec des fournisseurs certifiés et sélectionnons chaque matériau selon des critères stricts de qualité, durabilité et performance énergétique.</p>
            </div>
          </div>
          <div class="quality-point">
            <div class="quality-icon">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <div>
              <h4>Contrôles Qualité Systématiques</h4>
              <p>À chaque étape de construction, nos experts effectuent des contrôles qualité approfondis pour garantir la conformité aux normes les plus exigeantes.</p>
            </div>
          </div>
          <div class="quality-point">
            <div class="quality-icon">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
              </svg>
            </div>
            <div>
              <h4>Garanties Étendues</h4>
              <p>Assurance décennale, garantie de parfait achèvement et suivi post-livraison pour votre tranquillité d'esprit totale.</p>
            </div>
          </div>
        </div>
      </div>
      <div class="quality-image">
        <img src="https://images.unsplash.com/photo-1541888946425-d81bb19240f5?q=80&w=2070&auto=format&fit=crop&ixlib=rb-4.0.3"
          alt="Contrôle qualité sur chantier Sami Constructions"
          loading="lazy" />
      </div>
    </div>

    <div class="quality-steps">
      <div class="step-card">
        <div class="step-number">1</div>
        <h3>Audit Initial</h3>
        <p>Évaluation complète du terrain, analyse des contraintes et définition des standards qualité spécifiques au projet.</p>
      </div>
      <div class="step-card">
        <div class="step-number">2</div>
        <h3>Suivi Continu</h3>
        <p>Contrôles qualité à chaque phase de construction avec documentation photographique et rapports détaillés.</p>
      </div>
      <div class="step-card">
        <div class="step-number">3</div>
        <h3>Validation Finale</h3>
        <p>Inspection finale exhaustive avec le client et remise d'un dossier complet de garanties et maintenance.</p>
      </div>
    </div>
  </div>
</section>

<!-- ✅ CERTIFICATIONS & AWARDS -->
<section class="section certifications-section">
  <div class="container">
    <div class="section-header">
      <h2>Certifications & Reconnaissances</h2>
      <p>Notre expertise reconnue par les organismes professionnels et nos pairs de l'industrie.</p>
    </div>

    <div class="certifications-grid">
      <div class="cert-item">
        <div class="cert-icon">
          <svg viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
          </svg>
        </div>
        <h3>RGE Qualibat</h3>
        <p>Certification officielle</p>
      </div>
      <div class="cert-item">
        <div class="cert-icon">
          <svg viewBox="0 0 20 20" fill="currentColor">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <h3>Assurance Décennale</h3>
        <p>Garantie 10 ans</p>
      </div>
      <div class="cert-item">
        <div class="cert-icon">
          <svg viewBox="0 0 20 20" fill="currentColor">
            <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" />
          </svg>
        </div>
        <h3>Éco-Artisan</h3>
        <p>Construction durable</p>
      </div>
      <div class="cert-item">
        <div class="cert-icon">
          <svg viewBox="0 0 20 20" fill="currentColor">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
          </svg>
        </div>
        <h3>Prix Innovation</h3>
        <p>Région 2021</p>
      </div>
      <div class="cert-item">
        <div class="cert-icon">
          <svg viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
          </svg>
        </div>
        <h3>FFB</h3>
        <p>Membre actif</p>
      </div>
      <div class="cert-item">
        <div class="cert-icon">
          <svg viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd" />
          </svg>
        </div>
        <h3>ISO 9001</h3>
        <p>Qualité certifiée</p>
      </div>
    </div>

    <div class="awards-grid">
      <div class="award-card">
        <div class="award-icon">
          <svg viewBox="0 0 20 20" fill="currentColor">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
          </svg>
        </div>
        <h3>Trophée de l'Excellence</h3>
        <p>Chambre de Commerce 2023</p>
      </div>
      <div class="award-card">
        <div class="award-icon">
          <svg viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
          </svg>
        </div>
        <h3>Label Qualité</h3>
        <p>Artisans de France 2022</p>
      </div>
      <div class="award-card">
        <div class="award-icon">
          <svg viewBox="0 0 20 20" fill="currentColor">
            <path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" />
          </svg>
        </div>
        <h3>Prix Développement Durable</h3>
        <p>Région Auvergne-Rhône-Alpes 2024</p>
      </div>
    </div>
  </div>
</section>

<!--  COMMUNITY INVOLVEMENT -->
<section class="section community-section">
  <div class="container">
    <div class="section-header">
      <h2>Engagement Communautaire</h2>
      <p>Au-delà de nos projets, nous nous impliquons activement dans la vie locale et les initiatives solidaires.</p>
    </div>

    <div class="community-projects">
      <div class="project-card">
        <img src="https://images.pexels.com/photos/1396122/pexels-photo-1396122.jpeg" alt="Construction solidaire">
        <h3>Construction Solidaire</h3>
        <p>Rénovation bénévole du centre d'accueil de l'association "Les Petits Pas" pour améliorer l'accueil des familles en difficulté.</p>
        <div class="project-tag">Projet 2023</div>
      </div>
      <div class="project-card">
        <img src="https://images.unsplash.com/photo-1712711649566-16c7cfcf341c" alt="Formation des jeunes">
        <h3>Formation des Jeunes</h3>
        <p>Partenariat avec le lycée technique local pour accueillir des apprentis et transmettre notre savoir-faire.</p>
        <div class="project-tag">Programme continu</div>
      </div>
      <div class="project-card">
        <img src="https://images.unsplash.com/photo-1609479595214-e57008611ba8" alt="Portes ouvertes">
        <h3>Journées Portes Ouvertes</h3>
        <p>Organisation d'événements publics pour faire découvrir les métiers de la construction et sensibiliser à l'éco-construction.</p>
        <div class="project-tag">Événement annuel</div>
      </div>
    </div>

    <div class="community-stats">
      <div class="stat-box">
        <div class="stat-value">12</div>
        <div class="stat-label">Projets Solidaires</div>
      </div>
      <div class="stat-box">
        <div class="stat-value">45</div>
        <div class="stat-label">Apprentis Formés</div>
      </div>
      <div class="stat-box">
        <div class="stat-value">8</div>
        <div class="stat-label">Partenariats Locaux</div>
      </div>
      <div class="stat-box">
        <div class="stat-value">€50k</div>
        <div class="stat-label">Dons & Contributions</div>
      </div>
    </div>
  </div>
</section>

<!-- CALL TO ACTION -->
<section class="section cta-section">
  <div class="container">
    <h2>Rejoignez l'Aventure Sami Constructions</h2>
    <p>Découvrez comment notre équipe passionnée peut transformer votre vision en réalité. Contactez-nous pour une consultation personnalisée.</p>
    <div class="cta-buttons">
      <a href="<?= $basePath ?>pages/contact.php" class="btn btn-primary">Rencontrer l'Équipe</a>
      <a href="<?= $basePath ?>pages/realisations.php" class="btn btn-outline">Voir Nos Réalisations</a>
    </div>
  </div>
</section>

<script src="<?= $basePath ?>assets/js/about.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>