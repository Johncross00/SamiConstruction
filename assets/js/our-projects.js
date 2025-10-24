document.addEventListener("DOMContentLoaded", function () {
  // Mobile menu
  const mobileBtn = document.getElementById("mobile-menu-btn");
  const mobileMenu = document.getElementById("mobile-menu");
  if (mobileBtn && mobileMenu) {
    mobileBtn.addEventListener("click", () => {
      mobileMenu.classList.toggle("hidden");
    });
  }

  // Header scroll
  const header = document.querySelector(".site-header");
  if (header) {
    window.addEventListener("scroll", () => {
      header.classList.toggle("scrolled", window.scrollY > 100);
    });
  }

  // Filter functionality
  const filterBtns = document.querySelectorAll(".filter-btn");
  const projectCards = document.querySelectorAll(".project-card");

  filterBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      // Update active button
      filterBtns.forEach((b) => b.classList.remove("active"));
      this.classList.add("active");

      const filter = this.dataset.filter;

      // Show/hide cards
      projectCards.forEach((card) => {
        if (filter === "all" || card.dataset.category === filter) {
          card.style.display = "block";
        } else {
          card.style.display = "none";
        }
      });
    });
  });

  // View toggle
  const viewBtns = document.querySelectorAll(".view-btn");
  const projectsGrid = document.getElementById("projects-grid");

  viewBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      viewBtns.forEach((b) => b.classList.remove("active"));
      this.classList.add("active");

      if (this.dataset.view === "list") {
        projectsGrid.classList.remove("grid-cols-2", "lg:grid-cols-3");
        projectsGrid.classList.add("grid-cols-1");
      } else {
        projectsGrid.classList.remove("grid-cols-1");
        projectsGrid.classList.add("grid-cols-2", "lg:grid-cols-3");
      }
    });
  });

  // Lightbox (simplified)
  window.openLightbox = function (index) {
    alert("Visionneuse d’images – fonctionnalité à implémenter");
  };

  // Project modal
  window.openProjectModal = function (projectId) {
    alert("Détail du projet – fonctionnalité à implémenter");
  };

  // Share project
  window.shareProject = function () {
    if (navigator.share) {
      navigator.share({
        title: "Villa Moderne Luxueuse - Sami Constructions",
        text: "Découvrez cette réalisation exceptionnelle",
        url: window.location.href,
      });
    } else {
      navigator.clipboard.writeText(window.location.href).then(() => {
        alert("Lien copié !");
      });
    }
  };

  // Load more
  document
    .getElementById("load-more-btn")
    ?.addEventListener("click", function () {
      alert("Chargement de plus de projets – en développement");
    });
});
