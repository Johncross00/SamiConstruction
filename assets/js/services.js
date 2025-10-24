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

  // Service navigation
  document.querySelectorAll(".service-nav-btn").forEach((btn) => {
    btn.addEventListener("click", function () {
      document
        .querySelectorAll(".service-nav-btn")
        .forEach((b) => b.classList.remove("active"));
      this.classList.add("active");
      const service = this.dataset.service;
      const section = document.getElementById(service + "-section");
      if (section) {
        section.scrollIntoView({ behavior: "smooth", block: "start" });
      }
    });
  });

  // FAQ interactive
  document.querySelectorAll(".faq-question").forEach((button) => {
    button.addEventListener("click", function () {
      const answer = this.nextElementSibling;
      const icon = this.querySelector(".faq-icon");

      if (answer.classList.contains("show")) {
        answer.classList.remove("show");
        icon.textContent = "▼";
      } else {
        // Fermer les autres
        document.querySelectorAll(".faq-answer").forEach((el) => {
          el.classList.remove("show");
          el.previousElementSibling.querySelector(".faq-icon").textContent =
            "▼";
        });
        // Ouvrir celui-ci
        answer.classList.add("show");
        icon.textContent = "▲";
      }
    });
  });

  // Price calculator modal (placeholder)
  window.openPriceCalculator = function (serviceType) {
    alert("Calculateur de devis — fonctionnalité à implémenter");
  };
});
