<?php
define('APP_INIT', true);
require_once __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="<?= $basePath ?>assets/css/contact.css">
<link rel="stylesheet" href="<?= $basePath ?>assets/css/main.css">

<!-- Hero Section -->
<section class="hero-section contact-hero">
  <div class="container">
    <div class="hero-content text-center">
      <h1>Parlons de Votre <span class="text-accent">Projet</span></h1>
      <p class="lead">Consultation gratuite, devis personnalisé et accompagnement expert pour concrétiser vos rêves de construction</p>
      <div class="hero-cta">
        <a href="tel:+33123456789" class="btn btn-accent">
          <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
          </svg>
          Appeler Maintenant
        </a>
        <button type="button" class="btn btn-outline" onclick="document.getElementById('contact-form').scrollIntoView({behavior:'smooth'})">
          Demander un Devis
        </button>
      </div>
      <div class="trust-indicators">
        <div class="indicator">
          <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <span>Réponse sous 24h</span>
        </div>
        <div class="indicator">
          <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812z" />
          </svg>
          <span>Consultation Gratuite</span>
        </div>
        <div class="indicator">
          <svg class="icon" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
          </svg>
          <span>15+ Ans d'Expérience</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Methods -->
<section class="section contact-methods">
  <div class="container">
    <div class="section-header text-center">
      <h2>Plusieurs Façons de Nous Contacter</h2>
      <p>Choisissez le moyen de communication qui vous convient le mieux. Nous nous adaptons à vos préférences</p>
    </div>
    <div class="methods-grid">
      <div class="method-card">
        <div class="method-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
          </svg>
        </div>
        <h3>Téléphone</h3>
        <p>Appelez-nous directement pour une réponse immédiate</p>
        <a href="tel:+33123456789" class="method-link">+33 1 23 45 67 89</a>
        <p class="method-hours">Lun-Ven: 8h-18h<br>Sam: 9h-16h</p>
      </div>
      <div class="method-card">
        <div class="method-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
          </svg>
        </div>
        <h3>Email</h3>
        <p>Envoyez-nous vos questions détaillées</p>
        <a href="mailto:contact@samiconstructions.fr" class="method-link">contact@samiconstructions.fr</a>
        <p class="method-hours">Réponse sous 24h<br>7j/7</p>
      </div>
      <div class="method-card">
        <div class="method-icon">
          <svg fill="currentColor" viewBox="0 0 24 24">
            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.106" />
          </svg>
        </div>
        <h3>WhatsApp</h3>
        <p>Messagerie instantanée pour vos questions rapides</p>
        <a href="https://wa.me/33123456789" class="method-link">Démarrer une conversation</a>
        <p class="method-hours">Disponible<br>9h-19h</p>
      </div>
      <div class="method-card">
        <div class="method-icon">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
          </svg>
        </div>
        <h3>Visite Bureau</h3>
        <p>Rencontrez notre équipe dans nos locaux</p>
        <p class="method-address">123 Avenue de la Construction<br>69000 Lyon</p>
        <p class="method-hours">Sur rendez-vous<br>uniquement</p>
      </div>
    </div>
  </div>
</section>

<!-- Contact Form -->
<section id="contact-form" class="section contact-form-section">
  <div class="container">
    <div class="form-container">
      <section class="section-header text-center section">
        <div class="container">
          <h2>Contactez-nous</h2>
          <p class="lead">
            Une question, un projet ou une demande d'information ?
            Remplissez le formulaire ci-dessous et notre équipe vous répondra rapidement.
          </p>

          <?php if (!empty($successMessage)): ?>
            <div class="alert success"><?= $successMessage ?></div>
          <?php elseif (!empty($errorMessage)): ?>
            <div class="alert error"><?= $errorMessage ?></div>
          <?php endif; ?>

          <form id="contactForm" class="contact-form" method="POST" action="<?= $basePath ?>mail.php">
            <div class="form-group">
              <label for="name">Nom complet</label>
              <input type="text" id="name" name="name" placeholder="Entrez votre nom" required>
            </div>

            <div class="form-group">
              <label for="email">Adresse e-mail</label>
              <input type="email" id="email" name="email" placeholder="exemple@mail.com" required>
            </div>

            <div class="form-group">
              <label for="phone">Téléphone</label>
              <input type="tel" id="phone" name="phone" placeholder="+33 6 12 34 56 78" required>
            </div>

            <div class="form-group">
              <label for="message">Message</label>
              <textarea id="message" name="message" rows="5" placeholder="Écrivez votre message ici..." required></textarea>
            </div>

            <button type="submit" class="btn-primary">Envoyer le message</button>
          </form>
        </div>
      </section>

    </div>
  </div>
  <script>
    document.getElementById('contactForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      const form = this;
      const formData = new FormData(form);

      try {
        const response = await fetch(form.action, {
          method: 'POST',
          body: formData
        });

        // 🔍 Vérifie si la réponse est bien du JSON
        const text = await response.text();
        let data;
        try {
          data = JSON.parse(text);
        } catch {
          console.error('Réponse non-JSON :', text);
          throw new Error('Réponse du serveur invalide.');
        }

        // ✅ Affiche la notification
        const notif = document.createElement('div');
        notif.className = `notification ${data.status}`;
        notif.textContent = data.message;
        document.body.appendChild(notif);
        setTimeout(() => notif.remove(), 4000);

        if (data.status === 'success') form.reset();

      } catch (err) {
        console.error('Erreur :', err);
        alert('Une erreur est survenue côté client ou serveur. Vérifie la console.');
      }
    });
  </script>

</section>

<!-- Office & Map -->
<section class="section office-section">
  <div class="container">
    <div class="section-header text-center">
      <h2>Notre Bureau & Zones d'Intervention</h2>
      <p>Situés à Lyon, nous intervenons dans toute la région Auvergne-Rhône-Alpes</p>
    </div>
    <div class="office-grid">
      <div class="office-info">
        <div class="card">
          <h3>Nos Coordonnées</h3>
          <div class="contact-item">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <div>
              <h4>Adresse</h4>
              <p>123 Avenue de la Construction<br>69000 Lyon, France</p>
            </div>
          </div>
          <div class="contact-item">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
            </svg>
            <div>
              <h4>Téléphone</h4>
              <a href="tel:+33123456789">+33 1 23 45 67 89</a>
            </div>
          </div>
          <div class="contact-item">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
            </svg>
            <div>
              <h4>Email</h4>
              <a href="mailto:contact@samiconstructions.fr">contact@samiconstructions.fr</a>
            </div>
          </div>
          <div class="contact-item">
            <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
              <h4>Horaires d'Ouverture</h4>
              <p>Lundi - Vendredi: 8h00 - 18h00<br>Samedi: 9h00 - 16h00<br>Dimanche: Fermé</p>
              <p class="emergency">Urgences 24h/7j: <a href="tel:+33612345678">+33 6 12 34 56 78</a></p>
            </div>
          </div>
        </div>
        <div class="card service-areas">
          <h3>Zones d'Intervention</h3>
          <div class="areas-grid">
            <div>
              <h4>Rhône (69)</h4>
              <ul>
                <li>Lyon et métropole</li>
                <li>Villefranche-sur-Saône</li>
                <li>Tarare</li>
                <li>L'Arbresle</li>
              </ul>
            </div>
            <div>
              <h4>Ain (01)</h4>
              <ul>
                <li>Bourg-en-Bresse</li>
                <li>Oyonnax</li>
                <li>Bellegarde</li>
                <li>Trévoux</li>
              </ul>
            </div>
            <div>
              <h4>Loire (42)</h4>
              <ul>
                <li>Saint-Étienne</li>
                <li>Roanne</li>
                <li>Montbrison</li>
                <li>Firminy</li>
              </ul>
            </div>
            <div>
              <h4>Isère (38)</h4>
              <ul>
                <li>Grenoble</li>
                <li>Vienne</li>
                <li>Bourgoin-Jallieu</li>
                <li>La Tour-du-Pin</li>
              </ul>
            </div>
          </div>
          <p class="zone-note"><strong>Zone étendue:</strong> Nous étudions également les projets dans un rayon de 100km autour de Lyon selon la taille et la nature du projet.</p>
        </div>
      </div>
      <div class="office-map">
        <div class="card map-card">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2782.6271524621!2d4.8320114156743!3d45.76404997910613!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47f4ea516ae88797%3A0x408ab2ae4bb21f0!2sLyon%2C%20France!5e0!3m2!1sen!2sfr!4v1635789012345!5m2!1sen!2sfr"
            width="100%"
            height="384"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Localisation du bureau Sami Constructions à Lyon">
          </iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="section emergency-banner">
  <div class="container">
    <div class="emergency-content">
      <h2>Urgence Construction</h2>
      <p>Problème urgent sur votre chantier ? Dégât des eaux, effondrement, sécurité compromise ?</p>

      <div class="emergency-bottom">
        <a href="tel:+33612345678" class="btn btn-emergency">Urgence: +33 6 12 34 56 78</a>
      </div>
    </div>
  </div>
</section>
<script src="<?= $basePath ?>assets/js/contact.js"></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>